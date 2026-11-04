# Plan de implementación: clasificación presupuestaria al importar tasas

**Feature**: `005-actualizar-importar-tasas` | **Fecha**: 2026-07-31 |
**Spec**: [spec.md](./spec.md)

## Resumen

Ampliar el formulario POST existente de importación UXXI con dos selectores
obligatorios y vacíos por defecto, transportar la pareja elegida hasta el caso
de uso, validarla antes de consultar o escribir y aplicarla a cada tasa dentro
de la transacción única ya existente.

El cambio será incremental: se conservarán rutas, seguridad, búsqueda,
identidad UXXI, repositorios y procedimientos. La entidad hará cumplir la
invariante de pareja y distinguirá una reclasificación real de una operación
idempotente. Oracle no requiere columnas ni firmas nuevas, pero sí alinear la
restricción histórica de ámbitos con los valores actuales sin invalidar datos
legacy.

## Contexto técnico

- **Lenguaje**: PHP 7.3/7.4 y JavaScript ES5 compatible con el módulo.
- **Framework**: componentes Symfony 5.4, Twig y formularios HTML existentes.
- **Persistencia**: Oracle 19c mediante OCI, repositorios y
  `TransactionManagerInterface`.
- **Pruebas**: PHPUnit 8 y Jest con jsdom.
- **Calidad**: parallel-lint, PHPStan nivel 4 y PHP_CodeSniffer.
- **Ejecución**: contenedor `php735` con raíz
  `/datos/apps/html/preinsext`; el runtime Docker estaba pausado durante la
  planificación.

## Comprobación constitucional

- [x] El alcance procede de `spec.md`.
- [x] La lista de archivos prevista se trasladará a tareas explícitas.
- [x] El diseño conserva PHP 7.3/7.4 y Symfony 5.4.
- [x] Presentación adapta HTTP; aplicación coordina; dominio valida la
  invariante; infraestructura conserva la persistencia.
- [x] El ajuste Oracle usa parámetros y procedimientos existentes, añade
  migración fechada, preflight, validación y reversión.
- [x] Las pruebas cubren validación manipulada, atomicidad, seguridad y
  regresión del flujo.
- [x] No se introducen dependencias, rutas ni refactorizaciones ajenas.

**Resultado del gate inicial**: superado. La spec existe y no contiene
aclaraciones. El ajuste de la restricción Oracle deriva directamente de los
catálogos funcionales confirmados y es necesario para que CEFE y CUCE puedan
persistirse.

## Análisis del sistema existente

### Presentación y seguridad

- `GET /tasas/importar` usa
  `TasaImportFromUxxiFormController`, exige superusuario, toma el año de la
  sesión y renderiza la búsqueda.
- `POST /tasas/importar-uxxi` usa
  `TasaImportFromUxxiController`, comprueba superusuario y CSRF
  `authenticate`, construye el comando y aplica el patrón redirect/flash.
- `_table.html.twig` contiene el formulario POST, selección de filas, token,
  contexto de búsqueda y botón inicialmente deshabilitado.
- `importSelection.js` habilita hoy el botón únicamente cuando existe alguna
  fila marcada.
- Los catálogos ES/EN ya contienen etiquetas y nombres de los cuatro conceptos
  y tres ámbitos; falta un placeholder obligatorio y mensajes específicos de
  importación.

### Aplicación y dominio

- `ImportTasasFromUxxiCommand` transporta año, curso y selection IDs.
- El caso de uso valida el filtro y la selección, vuelve a consultar UXXI,
  resuelve todos los candidatos y procesa el lote dentro de una sola llamada a
  `transactional`.
- Una tasa nueva se crea sin clasificación. Una existente sincroniza solo
  descripciones e importe y conserva su clasificación anterior.
- `Tasa::classifyForBudget()` existe, pero siempre actualiza la fecha y no
  informa si la pareja cambió.
- `Tasa::setBudgetClassification()` normaliza, pero no hace cumplir que ambos
  valores estén presentes o ausentes. La prueba
  `TasaBudgetMetadataTest` ya declara esa invariante.
- Los catálogos de dominio aceptan `MATRICULA`, `ALOJAMIENTO`, `DIA_EXTRA`,
  `OTRO` y `CEFE`, `CUCE`, `GENERAL`.

### Persistencia y transacciones

- `PrextTasas` ya lee y enlaza `concepto_presupuesto` y
  `ambito_presupuesto` en alta y actualización.
- `OracleTransactionManager` confirma una vez tras el callback y revierte ante
  cualquier excepción; los procedimientos de tasa no hacen `COMMIT`.
- No se cambiarán repositorios, mappers, consultas ni firmas de paquetes.
- La migración histórica de 24-07-2026 creó
  `ck_tasas_pres_ambito` con `CURSO`, `TIPO_CURSO`, `GENERAL`, mientras el
  código y la spec vigente utilizan `CEFE`, `CUCE`, `GENERAL`.
- La migración 004 simplificó el check de pareja, pero no sustituyó el check de
  catálogo de ámbito.

### Calidad existente

- El caso de uso tiene dobles en memoria para UXXI, repositorio, transacción y
  logger.
- La prueba actual de fallo transaccional lanza antes de ejecutar el callback;
  no prueba rollback después de una primera escritura.
- El controlador tiene cobertura de autorización, CSRF y construcción del
  comando.
- Jest cubre selección individual y total, pero no la clasificación.
- No existe una prueba focalizada de la estructura Twig de importación.

## Diseño propuesto

### 1. Contrato de presentación

- Mantener el formulario HTML manuscrito y las rutas actuales.
- Añadir a `_table.html.twig` dos `<select required>` con nombres
  `concepto_presupuesto` y `ambito_presupuesto`, junto al botón.
- Cada selector comenzará con una opción vacía no válida; no se reutilizará
  «Sin clasificar», porque en esta operación no representa una elección válida.
- Renderizar exactamente los valores de los catálogos confirmados y reutilizar
  las claves de traducción actuales para las opciones. La importación tendrá
  una clave propia para mostrar exactamente «Ámbito de presupuesto» sin cambiar
  la etiqueta «Ámbito de aplicación» utilizada por otros flujos.
- Ampliar `importSelection.js` para habilitar el botón solo cuando haya al menos
  una fila marcada y ambos selectores tengan valor. HTML `required` y la
  validación del servidor seguirán siendo obligatorios sin depender de
  JavaScript.
- Tras éxito o error se mantiene el redirect actual; una nueva pantalla vuelve
  a mostrar los selectores vacíos.

### 2. Entrada y validación de aplicación

- El controlador extraerá ambos parámetros después de autorización y CSRF y
  los añadirá al constructor del comando.
- El comando normalizará espacios y expondrá getters sin decidir reglas de
  negocio.
- El caso de uso validará, en este orden, filtro, selección no vacía, concepto
  requerido/válido y ámbito requerido/válido, antes de consultar UXXI y antes
  de abrir la transacción.
- Se usarán `TasaConceptoPresupuesto::isValid()` y
  `TasaAmbitoPresupuesto::isValid()` como allowlists. La constante
  `SECRETARIA`, que no pertenece a `isValid`, seguirá sin aceptarse.
- Cada rechazo devolverá una clave traducible específica y no iniciará
  escrituras.

### 3. Aplicación de la clasificación

- Pasar la misma pareja validada al callback transaccional y a cada
  `importRow`.
- Para una tasa nueva: crear el candidato, clasificarlo y guardarlo una vez.
- Para una tasa existente: conservar la validación de curso/año, sincronizar
  datos UXXI y aplicar la pareja del lote usando el mismo instante temporal.
- `classifyForBudget()` devolverá si hubo cambio y solo modificará
  `fechaActualizacion` cuando la pareja sea distinta.
- Guardar y contar como actualizada una tasa existente si cambian datos UXXI o
  clasificación; contarla sin cambios solo cuando ambos conjuntos permanecen
  iguales.
- No cambiar qué estados son seleccionables en la búsqueda. El backend
  conservará su validación vigente de selection IDs y hará la operación
  idempotente si recibe una selección válida repetida.

### 4. Invariantes de dominio

- `setBudgetClassification()` rechazará una pareja parcial.
- La validación de pertenencia a los catálogos será obligatoria en el caso de
  uso de importación. No se endurecerá la reconstitución de valores legacy en
  esta iniciativa, evitando impedir la lectura de tasas históricas.
- La sincronización seguirá preservando clasificación cuando se usa fuera de
  la importación.
- Identidad, origen, curso y año permanecerán invariantes.

### 5. Compatibilidad Oracle

- Crear una migración fechada para inspeccionar el check desplegado, datos
  existentes y dependencias.
- Si el preflight de desarrollo confirma que
  `ck_tasas_pres_clasificacion` falta por una aplicación incompleta de la
  migración 004, repararlo de forma idempotente con la definición ya
  versionada y `ENABLE VALIDATE` antes de repetir el preflight.
- Sustituir únicamente `ck_tasas_pres_ambito` por un check compatible que
  permita los valores históricos `CURSO` y `TIPO_CURSO` y los vigentes `CEFE`,
  `CUCE`, `GENERAL`.
- No convertir ni borrar clasificaciones históricas y no exponer los valores
  legacy como opciones nuevas.
- Conservar `ck_tasas_pres_clasificacion`, columnas, índices, procedimientos y
  firmas.
- Incluir un script de reversión que restaure el check anterior únicamente si
  no existen filas CEFE/CUCE; en caso contrario debe abortar sin alterar el
  esquema.
- Incluir validación posterior de constraint, datos y estado del paquete.

### 6. Errores y traducciones

- Añadir mensajes ES/EN diferenciados para concepto requerido/inválido y ámbito
  requerido/inválido.
- Añadir la etiqueta específica de ámbito de importación y el placeholder de
  elección obligatoria para ambos selectores.
- Mantener mensajes de filtro, selección, inconsistencia, fallo técnico,
  autorización y CSRF.
- Conservar escape automático Twig y `e('js')` en la confirmación.

## Estructura afectada

```text
app/backoffice/
├── Domain/Entity/Tasa.php
├── Application/UseCase/Tasa/ImportFromUxxi/
│   ├── ImportTasasFromUxxiCommand.php
│   └── ImportTasasFromUxxiUseCase.php
├── Presentation/
│   ├── Controller/Tasa/TasaImportFromUxxiController.php
│   ├── Translations/messages.es.yaml
│   ├── Translations/messages.en.yaml
│   └── Views/pages/tasa/import/_table.html.twig
└── wwwroot/
    ├── js/pages/tasas/importSelection.js
    └── tests/tests/tasaImportSelectionTest.js

app/tests/Backoffice/
├── Unit/
│   ├── Application/Tasa/ImportTasasFromUxxiUseCaseTest.php
│   ├── Domain/Presupuesto/TasaBudgetMetadataTest.php
│   └── Presentation/Controller/TasaImportFromUxxiControllerTest.php
└── Integration/Presentation/Views/TasaImportViewTest.php

support/database/Migrations/31-07-2026/005-actualizar-importar-tasas/
├── 00-reparar-clasificacion.sql
├── 01-preflight.sql
├── 02-ambito-constraint.sql
├── 03-validar.sql
└── rollback.sql

specs/005-actualizar-importar-tasas/
├── spec.md
├── plan.md
├── research.md
├── data-model.md
├── quickstart.md
└── contracts/http.md

.github/copilot-instructions.md
.dockerignore
.control/changelog/2026-07-31.md
```

Estas rutas son canónicas para una ejecución el 31-07-2026. T001 actualizará
primero este plan, `quickstart.md` y `tasks.md` con rutas concretas basadas en
la fecha real si el primer script o la implementación material se crean otro
día.

Si durante la implementación aparece otro consumidor estrictamente necesario,
se añadirá primero una tarea y se actualizará esta estructura antes de
modificarlo.

## Estrategia de datos

- No se añaden columnas, tablas, secuencias ni parámetros.
- Concepto y ámbito siguen siendo nullable para el CRUD general; la importación
  exige ambos.
- La importación escribe la pareja dentro de la misma transacción que el alta o
  sincronización.
- El check de pareja vigente se conserva.
- El check de ámbito se amplía de forma compatible para no migrar ni perder
  valores históricos y aceptar CEFE/CUCE.
- El preflight debe abortar si falta la tabla, las columnas, el constraint
  esperado o aparece una definición no contemplada.
- La reversión es condicional y no elimina datos: solo restaura el constraint
  anterior cuando todos los valores existentes lo cumplen.

## Estrategia de pruebas

- **Dominio**: pareja completa o ausente, rechazo de pareja parcial,
  reclasificación change-aware, idempotencia y preservación al sincronizar.
- **Aplicación**: normalización del comando; valores ausentes, parciales,
  manipulados y los catálogos válidos; validación antes de consultar/abrir
  transacción; lote mixto nuevo/actualizado con una pareja; repetición
  idempotente.
- **Atomicidad**: doble transaccional con snapshot que ejecute el callback,
  provoque un fallo en la segunda escritura y restaure el estado inicial.
- **Presentación**: autorización y CSRF siguen cortocircuitando; el comando
  recibe ambos campos; Twig conserva token/contexto y renderiza selectores
  required, opción vacía y catálogos exactos.
- **JavaScript**: botón deshabilitado sin filas o con clasificación incompleta;
  habilitado solo con fila, concepto y ámbito; selección total e indeterminate
  permanecen.
- **Oracle autorizada**: preflight, constraint compatible, inserción/actualización
  de CEFE/CUCE/GENERAL, conservación de valores legacy y rollback condicional.
- **Regresión manual**: búsqueda, lote nuevo, sincronización, rechazo por cada
  campo ausente/manipulado, atomicidad y reseteo tras redirect.

## Validación

Validación focalizada PHP dentro del contenedor:

```bash
docker exec -w /datos/apps/html/preinsext php735 vendor/bin/phpunit \
  app/tests/Backoffice/Unit/Application/Tasa/ImportTasasFromUxxiUseCaseTest.php \
  app/tests/Backoffice/Unit/Domain/Presupuesto/TasaBudgetMetadataTest.php \
  app/tests/Backoffice/Unit/Presentation/Controller/TasaImportFromUxxiControllerTest.php \
  app/tests/Backoffice/Integration/Presentation/Views/TasaImportViewTest.php
```

Regresión JavaScript:

```bash
cd app/backoffice/wwwroot/tests
npm test -- --runTestsByPath tests/tasaImportSelectionTest.js
```

Puerta ordinaria de desarrollo:

```bash
composer lint:php
composer test:unit
```

Como esta feature modifica JavaScript, se ejecuta además el Jest focalizado
anterior. PHPStan, PHPCS, suites completas, integración, funcionales,
`composer check` y `quality:check` no forman parte del cierre ordinario; la
puerta completa se conserva para promoción/producción.

La validación Oracle será manual y autorizada siguiendo
[quickstart.md](./quickstart.md). Durante la planificación no se ejecutaron
pruebas porque Docker Desktop estaba pausado.

## Despliegue y reversión

1. Aprobar la spec, generar/completar `tasks.md` y superar las puertas de
   calidad.
2. Confirmar que la ruta fechada coincide con la fecha real de creación,
   ejecutar el preflight Oracle autorizado y conservar su evidencia.
3. Aplicar `02-ambito-constraint.sql` y `03-validar.sql`.
4. Desplegar la misma revisión de aplicación mediante la tarea pública de
   Deployer y ejecutar el smoke test.
5. Si falla la aplicación, usar el rollback autorizado de Deployer.
6. Validar la reversión únicamente en un clon no productivo autorizado:
   conservar la definición inicial, aplicar el constraint final, ejecutar
   `rollback.sql` cuando no existan CEFE/CUCE, verificar el check anterior,
   reaplicar el constraint final y ejecutar `03-validar.sql`.
7. Probar la rama de aborto en ese clon con al menos una fila CEFE o CUCE y
   comprobar que `rollback.sql` no altera el constraint ni los datos.

No se ejecutarán migraciones, despliegues ni rollback sin autorización humana
explícita.

## Riesgos y mitigaciones

| Riesgo | Impacto | Mitigación |
|---|---|---|
| Confiar solo en HTML/JS | Valores manipulados o incompletos | Allowlist en aplicación antes de UXXI y transacción |
| Aplicar una pareja distinta por fila | Clasificación incoherente del lote | Una pareja inmutable en el comando y callback |
| Reclasificar siempre | Pérdida de idempotencia y fechas artificiales | `classifyForBudget()` change-aware |
| Falla tras la primera escritura | Lote parcialmente modificado | Una transacción y prueba con fallo en segunda escritura |
| Constraint Oracle histórico | CEFE/CUCE rechazados al guardar | Migración compatible con preflight y validación |
| Datos legacy de ámbito | Lectura o despliegue bloqueado | Conservar CURSO/TIPO_CURSO en el check sin exponerlos |
| Deriva entre Twig y dominio | Opción mostrada pero rechazada | Test de catálogo exacto y uso de `isValid()` en servidor |
| Botón habilitado prematuramente | Confirmación antes de completar campos | Gating JS más `required` |
| Reescritura de YAML/Twig legacy | Daño de codificación o cambios masivos | Parches focalizados y UTF-8 |
| Runtime Docker pausado | Validaciones no ejecutables | Registrar bloqueo y repetir comandos al implementar |
| Fecha real distinta de la planificada | Ruta de migración o registro `.control/changelog` no canónico | Resolver fechas en T001 y concretar rutas antes de crear archivos |

## Comprobación constitucional posterior al diseño

- [x] Todos los cambios previstos responden a RF/RN/VAL de la spec.
- [x] No se introducen clases de infraestructura ni dependencias nuevas.
- [x] Oracle conserva SQL explícito, migración fechada, preflight, validación y
  rollback condicional.
- [x] Seguridad, CSRF, autorización y atomicidad quedan cubiertos.
- [x] La estructura sigue las capas existentes y mantiene el controlador
  ligero.
- [x] La validación usa las tareas canónicas de calidad.
- [x] La spec fue aprobada explícitamente antes de iniciar implementación.

**Resultado del gate posterior**: superado.

## Excepciones constitucionales

Ninguna.
