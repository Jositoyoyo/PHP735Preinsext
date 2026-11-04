# Plan de implementación: actualización del módulo de tasas

**Feature**: `004-actualizar-modulo-tasas` | **Fecha**: 2026-07-30 |
**Spec**: [spec.md](./spec.md)

## Resumen

Se reducirá el agregado `Tasa` a los datos vigentes, se añadirá la descripción
inglesa opcional y se reconstruirá la integración UXXI alrededor de `codnum`
como identidad estable. El cambio será incremental por capas: dominio y
contratos de aplicación, mapeo y persistencia Oracle, presentación y pruebas.

La base de datos se adaptará en una ventana coordinada. Antes de eliminar
columnas se consolidarán las tasas UXXI duplicadas por `uxxi_id`, conservando la
más reciente y reasignando a ella las referencias de líneas presupuestarias.
No se ejecutará DDL, despliegue ni rollback durante la implementación sin
autorización humana explícita.

## Contexto técnico

- **Lenguaje**: PHP 7.3.10 como plataforma Composer; compatibilidad máxima
  PHP 7.4, sin sintaxis posterior.
- **Framework**: componentes Symfony 5.4, Symfony Form/Validator/Security CSRF y
  Twig.
- **Persistencia**: Oracle 19c mediante OCI, `OracleDatabase`, consultas
  enlazadas y procedimientos de `uimpadm.pkg_preinsext`.
- **Fuente UXXI**: vista `uimpadm.vprext_uxxi_tasas`, consultada por
  `pla_codalf + any_anyaca`.
- **Pruebas**: PHPUnit 8.2 y Jest existente bajo
  `app/backoffice/wwwroot/tests`.
- **Calidad**: parallel-lint, PHPStan nivel 4, PHP_CodeSniffer y
  `quality:check` de Deployer.
- **Ejecución**: entorno legacy local o contenedor con OCI; las validaciones
  Oracle requieren un entorno autorizado.
- **Estado de la spec**: Borrador. El plan no autoriza implementación; antes de
  `speckit.implement` debe existir aprobación y `tasks.md`.

## Comprobación constitucional

### Antes del diseño

- [x] El alcance procede exclusivamente de [spec.md](./spec.md).
- [x] No hay aclaraciones materiales pendientes.
- [x] El diseño mantiene PHP 7.3/7.4 y Symfony 5.4.
- [x] Dominio, aplicación, infraestructura y presentación conservan sus límites.
- [x] El acceso UXXI y Oracle queda en infraestructura y usa parámetros
  enlazados.
- [x] La futura migración se ubicará en
  `support/database/Migrations/30-07-2026/004-actualizar-modulo-tasas/`.
- [x] Se preservan los campos homónimos de cursos, solicitudes, alojamientos y
  presupuestos.
- [x] Las referencias de estilo se tomarán de código mantenido de solicitudes,
  cursos y administración; tasas y presupuestos no se usarán como precedente de
  formato.
- [x] No se ejecutará ninguna operación destructiva sin autorización humana.

### Después del diseño

- [x] Cada ruta prevista está enumerada para su posterior trazabilidad en
  `tasks.md`.
- [x] La migración define preflight, consolidación, cambio de esquema, paquete,
  validación y una reversión basada en copia recuperable.
- [x] El lote UXXI se diseña atómico mediante
  `TransactionManagerInterface::transactional`.
- [x] Los límites HTTP afectados mantienen autorización y añaden validación
  CSRF real a la importación.
- [x] Las pruebas cubren CRUD, mapeo, identidad, selección, ambigüedad,
  inconsistencia, consolidación y no regresión.
- [x] La puerta de calidad se alinea con las rutas canónicas `app/`.

**Resultado del gate**: superado para planificación. La implementación continúa
bloqueada mientras la spec permanezca en Borrador o no exista `tasks.md`.

## Análisis del sistema existente

### Dominio y aplicación

- `Tasa` todavía contiene los seis datos retirados y exige tres de ellos para
  cualquier tasa UXXI. Su identidad de integración también incluye esos datos.
- Los comandos de alta y modificación exponen cinco campos de clasificación o
  tipo que deben desaparecer. Su construcción desde arrays ya selecciona
  explícitamente claves conocidas, por lo que puede seguir ignorando campos
  legacy sin habilitar entrada arbitraria.
- `descripcionIngles` no existe en entidad, comandos, read models ni
  sincronización.
- `UxxiTasaRow` usa hoy `cim_codnum` como identificador y contiene
  `tma_codnum`, aunque la consulta confirmada identifica la tasa con `codnum` y
  no devuelve `tma_codnum`.
- El agrupador genera la clave con datos retirados. La detección de ambigüedad
  solo compara descripción principal e importe.
- La búsqueda y la importación localizan una tasa por una clave compuesta de
  seis valores. No detectan el caso en que un `uxxiId` existente aparece con
  otro curso o año.
- `ImportTasasFromUxxiUseCase` recibe un gestor transaccional, pero actualmente
  guarda cada fila fuera de `transactional`, por lo que no garantiza atomicidad
  del lote.

### Infraestructura Oracle

- `PrextUxxiTasas` usa `SELECT tas.*`, ordena por campos que dejan de pertenecer
  al contrato y el mapper confunde `cim_codnum` con `uxxiId`.
- `PrextTasas`, los mappers y los repositorios seleccionan y enlazan todas las
  columnas retiradas.
- La tabla histórica tiene una restricción única compuesta por `uxxi_id` y los
  datos que se eliminan; pueden existir varias filas con el mismo `uxxi_id`.
- `prext_presupuesto_lineas.tasa_codnum` referencia a `prext_tasas.codnum`. Esas
  referencias deben trasladarse al ganador antes de borrar duplicados.
- El adaptador PHP invoca `uimpadm.pkg_preinsext.crear_tasa` y
  `actualizar_tasa`; los scripts nuevos deben mantener ese contrato real y no
  reescribir migraciones fechadas ya existentes.

### Presentación y contratos

- Formularios, detalle, filtros e importación muestran los campos retirados.
- La importación renderiza un campo CSRF, pero el controlador no llama a
  `handleCsrfToken`; el POST afectado carece de validación efectiva.
- Listados y detalles no exponen la futura descripción inglesa.
- Los catálogos de traducción contienen etiquetas y errores de los campos
  retirados y necesitan las etiquetas española e inglesa para la nueva
  descripción.

### Calidad y operación

- `composer.json`, `phpunit.xml.dist`, `phpcs.xml` y
  `support/deploy/quality.php` todavía contienen rutas `src/`; así,
  `quality:check` no representa la puerta constitucional sobre `app/`.
- El JavaScript de selección usa clases e identificadores estables y no
  necesita lógica nueva. Se ejecutará su regresión porque cambia la tabla de
  importación.

## Diseño propuesto

### 1. Agregado `Tasa`

- Mantener: id interno, `uxxiId`, curso, año, descripción principal, importe,
  origen, fechas, concepto y ámbito.
- Añadir `?string $descripcionIngles`, normalizada a `null` si está vacía y con
  longitud máxima de 75 caracteres cuando exista.
- Eliminar propiedades, argumentos, invariantes y getters de los seis datos
  retirados.
- Las factorías manual e importada, la reconstitución y los métodos de
  actualización recibirán la descripción inglesa.
- La sincronización comparará y actualizará descripción principal,
  `descripcionIngles` e importe. Curso y año no serán sincronizables.
- La clasificación presupuestaria validará solo el par concepto/ámbito: ambos
  informados o ambos ausentes.

### 2. Identidad, selección y ambigüedad UXXI

- `UxxiTasaRow` representará explícitamente los nueve campos confirmados de la
  vista. `codnum` será `uxxiId`; `cim_codnum` seguirá disponible únicamente como
  dato auxiliar.
- El ancho técnico de `uxxiId` no se fijará por herencia del campo anterior:
  antes de diseñar el esquema se comprobarán tipo, longitud, precisión y valores
  reales de `vprext_uxxi_tasas.codnum`.
- `desid3` se normalizará a `null` y será la fuente de
  `descripcionIngles`.
- La selección y agrupación usarán un hash determinista de
  `uxxiId + cursoCodigo + anyoAcademico`.
- Dentro de un grupo, la firma de ambigüedad comparará curso, año, importe
  normalizado, `desid1` normalizado y `desid3` normalizado. Las diferencias en
  `ace_codnum`, `cim_tipcim` o `cim_codnum` se ignorarán.
- La búsqueda persistida se hará únicamente por `uxxiId`. Si existe, curso y
  año deben coincidir; una discrepancia producirá estado no seleccionable y un
  mensaje funcional de inconsistencia.
- La importación volverá a consultar UXXI con el curso y año enviados,
  reconstruirá los grupos y validará todos los identificadores seleccionados
  antes de escribir.

### 3. Importación atómica

- Resolver y validar el lote completo antes de abrir la escritura.
- Ejecutar todas las altas y sincronizaciones dentro de una única llamada a
  `TransactionManagerInterface::transactional`.
- Ante selección desconocida, ambigua, inválida o inconsistente, devolver fallo
  funcional sin iniciar escrituras.
- Ante excepción técnica durante el lote, propagarla al gestor para rollback,
  registrar el error sin datos sensibles y devolver el mensaje técnico
  existente.
- Una segunda ejecución del mismo `uxxiId` será `UNCHANGED` si las dos
  descripciones y el importe coinciden.

### 4. CRUD y presentación

- Los comandos y formularios gestionarán `descripcionIngles` como campo de
  texto opcional. Los arrays de entrada seguirán siendo una whitelist, por lo
  que los campos antiguos se ignorarán.
- Los read models, mappers, detalle, listado y tabla UXXI incluirán ambas
  descripciones.
- Se retirará el filtro de tipo de tasa y cualquier etiqueta, columna o dato
  retirado del módulo.
- Los campos concepto y ámbito se conservarán sin cambiar sus valores
  funcionales.
- El POST de importación validará el `_token` generado con el identificador
  vigente `authenticate` antes de construir el comando.

### 5. Persistencia

- Las consultas de lectura seleccionarán columnas explícitas y
  `descripcion_ingles`.
- El repositorio expondrá `findByUxxiId(string $uxxiId): ?Tasa`; no conservará
  una firma de clave compuesta incompatible con el dominio.
- Los procedimientos de alta y actualización recibirán
  `p_descripcion_ingles` y dejarán de recibir parámetros retirados.
- La consulta UXXI sustituirá `SELECT *` por los nueve campos confirmados,
  conservará el esquema explícito y enlazará `:pla_codalf` y `:any_anyaca`.

### 6. Migración Oracle

La migración se dividirá en scripts secuenciales:

1. Preflight de objetos, restricciones, duplicados por `uxxi_id`, referencias y
   longitudes. Incluirá metadatos y valores reales de
   `vprext_uxxi_tasas.codnum`, además del inventario completo de la declaración
   y cuerpo desplegados de `pkg_preinsext`; debe abortar la ventana ante una
   condición no contemplada.
2. Consolidación determinista con `ROW_NUMBER() OVER (PARTITION BY uxxi_id
   ORDER BY fecha_actualizacion DESC NULLS LAST, codnum DESC)`. Se reasignan las
   líneas presupuestarias al ganador y después se eliminan los perdedores.
3. Cambio de esquema: añadir `descripcion_ingles VARCHAR2(75)`, sustituir
   restricciones dependientes, crear unicidad por `uxxi_id`, retirar índices
   obsoletos y eliminar las seis columnas.
4. Reemplazo coordinado de declaración y cuerpo completos de
   `uimpadm.pkg_preinsext`, preservando todos los procedimientos ajenos a tasas
   obtenidos del paquete desplegado. No se construirá una especificación parcial
   del paquete.
5. Verificación posterior de estructura, duplicados, referencias huérfanas,
   restricciones y compilación de objetos.

La eliminación de columnas y filas duplicadas pierde información histórica, por
lo que no habrá un rollback SQL automático que finja reversibilidad. Antes del
paso 2, el responsable Oracle debe crear una copia recuperable de
`prext_tasas`, de las referencias `tasa_codnum` y de los objetos de paquete. La
reversión será restaurar esa copia y la versión anterior de aplicación dentro
de la misma ventana.

## Estructura afectada

```text
app/backoffice/
├── Domain/
│   ├── Entity/Tasa.php
│   └── Repository/TasaRepositoryInterface.php
├── Application/UseCase/Tasa/
│   ├── Create/{CreateTasaCommand.php,CreateTasaUseCase.php}
│   ├── Update/{UpdateTasaCommand.php,UpdateTasaUseCase.php}
│   ├── Get/TasaDetail.php
│   ├── Listing/{TasaListCriteria.php,TasaListItem.php}
│   └── ImportFromUxxi/
│       ├── UxxiTasaRow.php
│       ├── UxxiTasaRowGrouper.php
│       ├── SearchTasaFromUxxiItem.php
│       ├── SearchTasasFromUxxiUseCase.php
│       └── ImportTasasFromUxxiUseCase.php
├── Infrastructure/Persistence/
│   ├── Mapper/Tasa/{TasaMapper.php,TasaDetailMapper.php,
│   │   TasaListItemMapper.php,UxxiTasaRowMapper.php}
│   └── Oracle/
│       ├── Database/{PrextTasas.php,PrextUxxiTasas.php}
│       └── Repository/Tasa/OracleTasaRepository.php
└── Presentation/
    ├── Controller/Tasa/{TasaEditFormController.php,
    │   TasaImportFromUxxiController.php}
    ├── Form/Tasa/TasaFormFactory.php
    ├── Translations/{messages.es.yaml,messages.en.yaml}
    └── Views/pages/tasa/
        ├── detail/index.html.twig
        ├── list/{_filters.html.twig,_header.html.twig,_row.html.twig}
        └── import/_table.html.twig

app/tests/Backoffice/
├── Unit/Domain/Entity/TasaTest.php
├── Unit/Application/Tasa/
│   ├── ImportTasasFromUxxiUseCaseTest.php
│   ├── SearchTasasFromUxxiUseCaseTest.php
│   ├── TasaListCriteriaTest.php
│   └── UxxiTasaRowGrouperTest.php
├── Unit/Infrastructure/Persistence/Mapper/
│   ├── BackofficeMappersTest.php
│   └── TasaMapperTest.php
├── Unit/Presentation/
│   ├── Controller/TasaImportFromUxxiControllerTest.php
│   └── Form/TasaFormFactoryTest.php
└── Integration/Presentation/Routes/TasaRoutesTest.php

app/backoffice/wwwroot/tests/tests/tasaImportSelectionTest.js

support/database/Migrations/30-07-2026/004-actualizar-modulo-tasas/
├── 01-preflight.sql
├── 02-consolidar-uxxi.sql
├── 03-esquema.sql
├── 04-pkg-preinsext-declare.sql
├── 05-pkg-preinsext-body.sql
└── 06-validar.sql

composer.json
phpunit.xml.dist
phpcs.xml
support/deploy/quality.php
.control/changelog/2026-07-30.md
```

`TasaMapperTest.php` se creará como prueba focalizada para no ampliar el archivo
genérico de mappers. La lista definitiva se convertirá en tareas explícitas;
si la implementación descubre otro consumidor activo dentro del alcance, se
añadirá primero a `tasks.md`.

## Estrategia de datos

- `descripcion_ingles` será nullable; los registros históricos comienzan en
  `null`.
- `uxxi_id` seguirá nullable para tasas manuales y será único cuando esté
  informado, aprovechando la semántica Oracle de valores nulos en restricciones
  únicas.
- La consolidación solo particiona por `uxxi_id IS NOT NULL`; las tasas manuales
  no se mezclan.
- El ganador se determina por `fecha_actualizacion` más reciente y, ante empate,
  `codnum` mayor.
- Antes de borrar perdedores se actualiza
  `prext_presupuesto_lineas.tasa_codnum`; después se valida que no queden
  referencias huérfanas.
- Se reemplazan `ck_prext_tasas_origen` y
  `ck_tasas_pres_clasificacion` para eliminar dependencias de columnas
  retiradas y conservar las reglas vigentes de origen y concepto/ámbito.
- Se eliminan la restricción única compuesta y el índice de tipo; se crea una
  restricción única por `uxxi_id`.
- Los scripts históricos fechados no se modificarán.

## Estrategia de pruebas

- **Unitarias de dominio**: creación manual/importada, descripción inglesa
  presente/ausente, normalización a `null`, longitud inválida, sincronización de
  ambas descripciones, identidad estable y clasificación solo por
  concepto/ámbito.
- **Unitarias de aplicación**: búsqueda por curso/año, mapeo de `codnum`,
  selection ID por terna, agrupación, firma de ambigüedad, auxiliares ignorados,
  estados nuevo/cambiado/sin cambios/inconsistente, selección manipulada,
  idempotencia y rollback de lote.
- **Unitarias de infraestructura**: mapeo de las nueve columnas UXXI,
  `descripcion_ingles` nullable y ausencia de campos retirados.
- **Presentación**: formulario con descripción inglesa opcional, whitelist que
  ignora campos legacy, vistas sin campos retirados y POST de importación con
  CSRF válido/inválido.
- **Integración Oracle autorizada**: preflight, ganador de duplicados,
  reasignación de líneas, unicidad por `uxxi_id`, columnas finales y paquete
  válido.
- **JavaScript**: crear una regresión específica y ejecutar la suite para
  comprobar que la nueva estructura de tabla conserva selección total e
  individual.
- **Regresión manual**: CRUD manual, búsqueda UXXI, importación nueva,
  sincronización, repetición idempotente, ambigüedad, inconsistencia y
  clasificación concepto/ámbito.

## Validación

```bash
composer install
composer lint:php
composer analyse
composer cs
composer test
composer check
composer exec -- dep quality:check

cd app/backoffice/wwwroot/tests
npm test -- --runInBand
```

Para una comprobación focalizada antes de la suite completa:

```bash
composer exec -- phpunit app/tests/Backoffice/Unit/Domain/Entity/TasaTest.php
composer exec -- phpunit app/tests/Backoffice/Unit/Application/Tasa
composer exec -- phpunit app/tests/Backoffice/Unit/Infrastructure/Persistence/Mapper
composer exec -- phpunit app/tests/Backoffice/Unit/Presentation/Form/TasaFormFactoryTest.php
composer exec -- phpunit app/tests/Backoffice/Integration/Presentation/Routes/TasaRoutesTest.php
```

La validación Oracle se ejecutará solo por una persona autorizada, con
credenciales fuera del repositorio y siguiendo [quickstart.md](./quickstart.md).

## Despliegue y reversión

1. Aprobar la spec, completar `tasks.md`, ejecutar `quality:check` y verificar
   que el repositorio esté limpio.
2. Abrir una ventana de mantenimiento porque el esquema anterior y el contrato
   PHP final no son compatibles simultáneamente.
3. Crear y verificar una copia recuperable Oracle de tasas, referencias y
   paquete.
4. Ejecutar manualmente los scripts `01` a `06` en orden y revisar cada salida.
5. Desplegar la misma revisión de aplicación mediante la tarea pública
   autorizada de Deployer.
6. Ejecutar smoke tests de CRUD, listado e importación UXXI y revisar logs.
7. Si falla el esquema o el smoke test, detener tráfico, restaurar la copia
   Oracle y desplegar la revisión anterior mediante el rollback autorizado.

No se duplicará este flujo en scripts alternativos ni se almacenarán
credenciales. La implementación solo prepara artefactos; ninguna acción de
producción forma parte de ella.

## Riesgos y mitigaciones

| Riesgo | Impacto | Mitigación |
|---|---|---|
| Usar `cim_codnum` como identidad | Duplicados o actualización de otra tasa | Mapper explícito y pruebas `codnum -> uxxiId` |
| Duplicados históricos por `uxxi_id` | Falla la nueva unicidad | Preflight, ranking determinista y consolidación antes del constraint |
| Borrar una tasa referenciada | Líneas presupuestarias huérfanas | Reasignar FK al ganador antes de borrar y validar después |
| Cambio de curso/año para un `uxxiId` | Reasignación silenciosa | Lookup por id y comparación explícita antes de guardar |
| Diferencias descriptivas entre filas | Selección arbitraria | Firma de ambigüedad con `desid1` y `desid3` normalizados |
| Fallo en mitad de un lote | Importación parcial | Validación previa y una única transacción |
| DDL Oracle no transaccional | Reversión incompleta | Ventana, copia recuperable, pasos secuenciales y restore probado |
| Reemplazo parcial de `pkg_preinsext` | Pérdida de procedimientos de otros módulos | Inventariar/exportar el paquete desplegado y preservar íntegra su superficie ajena a tasas |
| Longitud real de `codnum` desconocida | Truncamiento o rechazo de identidades UXXI | Inspeccionar metadatos y valores reales antes de fijar el ancho de `uxxi_id` |
| Rutas de calidad obsoletas | Falsos positivos | Alinear Composer, PHPUnit, PHPCS y Deployer con `app/` |
| Copiar estilo degradado del módulo | Más deuda técnica | Usar módulos mantenidos ajenos a tasas/presupuestos como referencia |
| Spec aún en Borrador | Implementación sin aprobación | Gate explícito antes de generar/ejecutar implementación |

## Excepciones constitucionales

Ninguna. La ausencia de rollback SQL automático no es una excepción: se
documenta porque la eliminación de columnas y la consolidación pierden datos, y
se exige una copia recuperable y restauración humana antes de ejecutar.
