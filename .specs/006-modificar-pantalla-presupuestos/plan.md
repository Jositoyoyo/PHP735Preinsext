# Plan de implementación: selección de tasas en presupuestos

**Feature**: `006-modificar-pantalla-presupuestos` | **Fecha**: 2026-07-31 |
**Spec**: [spec.md](./spec.md)

## Resumen

Sustituir la edición manual de líneas en borradores por un selector que muestre
todas las tasas UXXI clasificadas para presupuesto. El navegador completará la
vista de concepto, descripción y precio, pero el servidor volverá a resolver la
tasa y construirá la línea con datos autorizados antes de guardar.

El cambio será incremental sobre el flujo existente: se ampliará la línea con
la instantánea del concepto presupuestario, se añadirá una consulta específica
de tasas seleccionables, se endurecerá `UpdateDraftPresupuestoUseCase`, y se
adaptarán Twig, traducciones y el JavaScript focalizado. Oracle recibirá una
columna nullable y una unicidad condicionada para líneas nuevas, preservando
sin transformación los presupuestos históricos y los borradores no editados.

## Contexto técnico

- **Lenguaje**: PHP 7.3/7.4 y JavaScript ES5 compatible con el módulo.
- **Framework**: componentes Symfony 5.4, Twig y formularios HTML existentes.
- **Persistencia**: Oracle 19c mediante OCI, `OracleDatabase`, repositorios y
  procedimientos de `uimpadm.pkg_preinsext`.
- **Pruebas**: PHPUnit 8 para unitarias y Jest con jsdom para el comportamiento
  focalizado de las líneas.
- **Calidad de desarrollo**: `composer lint:php`, `composer test:unit` y Jest
  focalizado porque cambia JavaScript.
- **Ejecución**: contenedor `php735` con raíz
  `/datos/apps/html/preinsext`; cualquier DDL/DML o despliegue requerirá
  autorización humana explícita.
- **Estado de la spec**: Aprobada el 2026-07-31 tras resolver el análisis de
  consistencia; puede pasar a En implementación mediante el hook previsto.
- **Limitación conocida**: `composer test:unit` ya selecciona conjuntamente las
  suites `Backoffice Unit` y `Preinsext Unit`. La ejecución alcanza PHPUnit y
  actualmente se detiene por la firma legacy de `TipoCursoRepositoryInMemory`
  en `SolicitudRegistrationFlowTest.php`, que aún devuelve `TipoCursoItem`
  frente al `TipoCursoReadModel` exigido por la interfaz. Este fallo se registra
  sin sustituir la puerta por suites más pesadas.

## Comprobación constitucional

### Antes del diseño

- [x] El alcance procede exclusivamente de [spec.md](./spec.md).
- [x] No existen aclaraciones funcionales materiales pendientes.
- [x] Se conserva PHP 7.3/7.4 y Symfony 5.4.
- [x] Dominio, aplicación, infraestructura y presentación mantienen sus
  límites.
- [x] Los valores de la tasa se validan en servidor y Oracle usa parámetros
  enlazados.
- [x] La migración se ubicará en
  `support/database/Migrations/31-07-2026/006-modificar-pantalla-presupuestos/`.
- [x] El diseño preserva presupuestos no editados, emitidos e históricos.
- [x] La validación ordinaria se limita a lint, unitarias y Jest focalizado.
- [x] No se ejecutará DDL, DML, despliegue ni rollback sin autorización humana.

### Después del diseño

- [x] Cada ruta prevista está enumerada para trasladarla a `tasks.md`.
- [x] Los datos derivados se resuelven de nuevo en aplicación y no se confía en
  campos manipulables del navegador.
- [x] La línea conserva una instantánea y no cambia por sincronizaciones
  posteriores de la tasa.
- [x] La compatibilidad Oracle es aditiva y no exige transformar históricos.
- [x] La obligatoriedad y la unicidad se aplican al guardar un borrador.
- [x] CSRF, autorización, concurrencia y transacción existentes se conservan.
- [x] Las pruebas previstas son proporcionales y no incorporan suites completas.

**Resultado del gate**: superado. La spec está Aprobada y `tasks.md` existe; la
implementación puede comenzar mediante la transición prevista a En implementación.

## Análisis del sistema existente

### Dominio y aplicación

- `PresupuestoLinea` ya contiene `tasaId` nullable, descripción, cantidad,
  precio e importe, pero no conserva el concepto presupuestario.
- `Presupuesto::replaceDraft()` reemplaza todas las líneas y recalcula totales;
  no comprueba que las tasas estén informadas ni que sean distintas.
- `UpdateDraftPresupuestoUseCase` acepta descripción y precio enviados por el
  formulario. Para líneas nuevas asigna `tasaId = null` y para las persistidas
  conserva el identificador antiguo sin validarlo contra el catálogo.
- La verificación de identificadores de línea, borrado, versión optimista y
  guardado transaccional ya existe y debe conservarse.
- `CreateRevisionPresupuestoUseCase` copia las instantáneas existentes a un
  nuevo borrador; una revisión procedente de líneas manuales debe poder abrirse
  y exigir tasa únicamente cuando vuelva a guardarse.

### Tasas y disponibilidad

- `Tasa` distingue origen `UXXI` y conserva concepto y ámbito como pareja
  opcional. La feature 005 hace obligatoria esa clasificación al importar.
- No existe un estado activo/inactivo. En el modelo actual una tasa está
  disponible para presupuesto si es UXXI, existe y tiene concepto y ámbito
  informados.
- `TasaRepositoryInterface::findById()` permite resolver una tasa, pero no hay
  un contrato específico para listar sin paginación todas las tasas elegibles.
- El listado administrativo no es adecuado: incluye tasas manuales, filtros,
  paginación y campos ajenos al contrato del selector.

### Persistencia Oracle

- `PREXT_PRESUPUESTO_LINEAS.TASA_CODNUM` ya referencia
  `PREXT_TASAS.CODNUM`, es nullable y no es única dentro de un presupuesto.
- La tabla conserva descripción y precio como instantáneas, pero no el concepto
  presupuestario.
- `PrextPresupuestos::replaceLines()` elimina y reinserta las líneas dentro de
  la transacción del caso de uso mediante `pkg_preinsext.insertar_linea`.
- Hacer `TASA_CODNUM` globalmente `NOT NULL` o único rompería líneas manuales
  históricas. La compatibilidad requiere que las restricciones nuevas solo
  alcancen las líneas normalizadas por esta feature.
- El paquete Oracle es compartido por varios módulos; no se debe sustituir una
  declaración o cuerpo incompletos ni cambiar la firma pública existente.

### Presentación

- `_draft_lines.html.twig` muestra descripción y precio como entradas editables
  y no muestra concepto ni selector de tasa.
- `draftLines.js` añade, numera y elimina filas con índices monotónicos. No
  completa datos desde catálogo ni controla duplicados.
- `PresupuestoDetailController` solo obtiene el detalle del presupuesto; deberá
  coordinar además la consulta de opciones cuando el presupuesto sea borrador.
- El POST existente mantiene CSRF, redirect y flash; no hace falta una ruta ni
  un endpoint nuevos.
- Las traducciones ES/EN carecen de etiquetas y mensajes específicos para tasa
  requerida, repetida o no disponible.

## Diseño propuesto

### 1. Contrato de tasas seleccionables

- Crear un read model de aplicación `SelectablePresupuestoTasa` con id,
  concepto, descripción e importe.
- Crear `SelectablePresupuestoTasaRepositoryInterface` con una lectura completa
  ordenada y una resolución por identificadores para validar el POST sin N+1.
- Implementar el contrato en Oracle con una consulta explícita sobre
  `PREXT_TASAS` que exija `ORIGEN = 'UXXI'`, concepto no nulo y ámbito no nulo.
  Descripción e importe ya son obligatorios por el esquema de tasas.
- Ordenar de forma estable por concepto, descripción e id. No introducir
  filtros, paginación ni reutilizar el listado administrativo.
- `ListSelectablePresupuestoTasasUseCase` devolverá las opciones al controlador
  de detalle. Un fallo de lectura mostrará el borrador sin opciones y un mensaje
  controlado, sin convertir tasas manuales en alternativa.

### 2. Entrada autoritativa y validación

- El formulario enviará por línea persistida `id`, `_delete`, `tasaId` y
  `cantidad`; las nuevas enviarán `tasaId` y `cantidad`.
- El servidor ignorará cualquier descripción, concepto o precio derivado que
  pudiera añadirse o manipularse en el POST.
- `UpdateDraftPresupuestoUseCase` conservará primero la validación de ids de
  línea y borrados. Después exigirá un `tasaId` entero positivo por cada línea
  activa, rechazará duplicados y resolverá el conjunto completo mediante el
  repositorio de tasas seleccionables antes de abrir la escritura.
- Un id inexistente, manual, desclasificado o eliminado tendrá el mismo resultado
  funcional: tasa no disponible, guardado bloqueado y ninguna escritura.
- La validación de cantidad seguirá utilizando la regla positiva actual. El
  precio autorizado será siempre el importe de la tasa cuando la selección sea
  nueva o deba regularizarse.
- `Presupuesto::replaceDraft()` hará cumplir que las líneas de la nueva versión
  tengan tasa y concepto informados y que no haya `tasaId` duplicados, evitando
  que otro consumidor de aplicación eluda la regla.

### 3. Instantáneas y borradores existentes

- Añadir `conceptoPresupuesto` nullable a `PresupuestoLinea` para poder
  reconstituir históricos sin tasa o creados antes de esta feature.
- Las líneas creadas o normalizadas desde una tasa exigirán tasa, concepto,
  descripción e importe y guardarán esos valores como instantánea.
- Si una línea persistida conserva el mismo `tasaId` y ya tiene una instantánea
  completa, modificar solo la cantidad mantendrá concepto, descripción y precio
  guardados, aunque el catálogo haya cambiado.
- Si cambia el `tasaId`, la línea era manual, o le falta el concepto por ser
  anterior a la feature, se copiarán los valores actuales de la tasa elegida.
- Una tasa debe seguir disponible al guardar incluso cuando se conserva la
  instantánea. Si dejó de estarlo, se bloquea y se exige otra selección.
- No se hará backfill masivo. Los borradores antiguos se regularizan solo al
  guardarlos; presupuestos emitidos, históricos o no abiertos permanecen
  intactos.
- Crear una revisión seguirá copiando las instantáneas. Si proceden de una línea
  manual, el nuevo borrador se abre, pero no podrá guardarse sin seleccionar
  una tasa.

### 4. Interfaz de borrador

- Añadir una columna de tasa y una columna de concepto. El selector mostrará
  todas las opciones elegibles y conservará una opción vacía obligatoria.
- Descripción, concepto y precio se renderizarán como valores de solo lectura;
  cantidad seguirá editable y eliminación conservará el flujo existente.
- Cada opción incluirá atributos de datos escapados con concepto, descripción e
  importe para actualizar inmediatamente la fila al seleccionar.
- Para una línea antigua sin concepto, la vista podrá mostrar el valor actual de
  su tasa como ayuda, pero el servidor la normalizará al guardar. Para una tasa
  ya no disponible se mostrará una opción inválida identificable y se exigirá
  reemplazarla.
- Si no existen tasas elegibles, se mostrará el mensaje correspondiente, el
  selector permanecerá sin alternativas y el borrador no podrá guardarse con
  líneas activas sin tasa.
- No se modifican la tabla de líneas emitidas, el PDF, el historial ni los
  correos; todos siguen usando las instantáneas de línea.

### 5. Comportamiento JavaScript

- Mantener la generación de índices monotónicos, numeración y borrado actual.
- Al añadir una fila, asignar nombres solo a `tasaId` y `cantidad` y dejar la
  selección vacía.
- Al cambiar un selector, copiar sus datos a los campos de solo lectura y
  limpiar los valores si vuelve a vacío.
- Detectar otra fila activa con el mismo `tasaId`, marcar la selección como no
  válida y mostrar el mensaje traducido; al eliminar una fila, liberar su tasa.
- Actualizar la disponibilidad visual de opciones sin utilizarla como única
  defensa. El backend repetirá todas las validaciones.
- Conservar salida segura cuando el script se carga fuera de una página de
  borrador.

### 6. Compatibilidad Oracle

- Añadir `CONCEPTO_PRESUPUESTO VARCHAR2(20)` nullable a
  `PREXT_PRESUPUESTO_LINEAS`; no modificar datos existentes.
- Crear un índice único funcional que solo indexe líneas cuyo concepto nuevo no
  sea nulo. Así, las líneas normalizadas no pueden repetir la pareja
  presupuesto/tasa, mientras las líneas históricas permanecen legibles.
- Añadir el procedimiento autónomo `UIMPADM.INSERTAR_LINEA_TASA`, que reciba el
  concepto y escriba la instantánea. Mantener sin cambios
  `UIMPADM.PKG_PREINSEXT.INSERTAR_LINEA` para compatibilidad con una reversión
  de aplicación y otros posibles consumidores.
- `PrextPresupuestos` usará el procedimiento nuevo para las líneas guardadas por
  la aplicación actualizada.
- La migración incluirá preflight, cambio aditivo, procedimiento autónomo,
  validación posterior y rollback condicionado. No reemplazará el paquete
  compartido.
- El rollback de aplicación es compatible con el esquema ampliado. El rollback
  de esquema solo retirará índice y columna si no existen instantáneas nuevas;
  si existen, abortará para no perder datos. La alternativa segura será mantener
  el esquema aditivo o restaurar una copia autorizada.

### 7. Errores, seguridad y concurrencia

- Añadir mensajes ES/EN para selección requerida, duplicada, no disponible y
  catálogo vacío, más etiquetas de tasa y concepto presupuestario.
- Mantener autorización del Backoffice, CSRF `authenticate`, escape automático
  Twig, redirect/flash y versión optimista.
- Resolver y validar todas las tasas antes de la llamada transaccional. El
  reemplazo de líneas y cabecera seguirá siendo atómico.
- Una violación de unicidad Oracle se tratará como error funcional de tasa
  duplicada cuando sea identificable; los demás fallos conservarán el mensaje
  técnico genérico sin exponer SQL ni datos sensibles.

## Estructura afectada

```text
app/backoffice/
├── Domain/Entity/
│   ├── Presupuesto.php
│   └── PresupuestoLinea.php
├── Application/UseCase/Presupuesto/
│   ├── SelectableTasa/
│   │   ├── ListSelectablePresupuestoTasasUseCase.php
│   │   ├── SelectablePresupuestoTasa.php
│   │   └── SelectablePresupuestoTasaRepositoryInterface.php
│   └── UpdateDraft/UpdateDraftPresupuestoUseCase.php
├── Infrastructure/Persistence/Oracle/
│   ├── Database/
│   │   ├── PrextPresupuestos.php
│   │   └── PrextTasas.php
│   └── Repository/Presupuesto/OracleSelectablePresupuestoTasaRepository.php
├── Presentation/
│   ├── Bootstrap/Services/
│   │   ├── oracle.php
│   │   └── services.php
│   ├── Controller/Presupuesto/PresupuestoDetailController.php
│   ├── Translations/
│   │   ├── messages.es.yaml
│   │   └── messages.en.yaml
│   └── Views/pages/presupuesto/detail/
│       ├── index.html.twig
│       ├── _draft_form.html.twig
│       └── _draft_lines.html.twig
└── wwwroot/
    ├── js/pages/presupuestos/detail/draftLines.js
    └── tests/tests/presupuestoDraftLinesTest.js

app/tests/Backoffice/Unit/
├── Application/Presupuesto/
│   ├── ListSelectablePresupuestoTasasUseCaseTest.php
│   ├── InMemorySelectablePresupuestoTasaRepository.php
│   └── UpdateDraftPresupuestoUseCaseTest.php
├── Domain/Presupuesto/PresupuestoTest.php
├── Infrastructure/Persistence/Oracle/Database/
│   ├── PrextPresupuestosTest.php
│   └── PrextTasasTest.php
└── Presentation/Controller/PresupuestoDetailControllerTest.php

support/database/Migrations/31-07-2026/006-modificar-pantalla-presupuestos/
├── 00-preflight.sql
├── 01-linea-concepto.sql
├── 02-insertar-linea-tasa.sql
├── 03-validar.sql
└── rollback.sql

specs/006-modificar-pantalla-presupuestos/
├── spec.md
├── plan.md
├── research.md
├── data-model.md
├── quickstart.md
└── contracts/http.md

.github/copilot-instructions.md
.control/changelog/2026-07-31.md
```

Si aparece otro consumidor estrictamente necesario, se añadirá primero una
tarea y se actualizará esta estructura antes de modificarlo.

## Estrategia de datos

- `CONCEPTO_PRESUPUESTO` será nullable por compatibilidad; la aplicación exige
  valor para cualquier versión de borrador que vuelva a guardar.
- `TASA_CODNUM` conserva su FK y nulabilidad para leer históricos, pero las
  líneas activas guardadas por el nuevo flujo siempre tendrán valor.
- No se actualizan líneas existentes durante la migración.
- La unicidad funcional se aplica únicamente cuando
  `CONCEPTO_PRESUPUESTO IS NOT NULL`, mediante expresiones que devuelven null
  para registros legacy.
- La instantánea se escribe junto con descripción, cantidad, precio e importe
  en la misma transacción que reemplaza el borrador.
- El preflight verificará tabla, columnas, FK, secuencia, el contrato
  `PKG_PREINSEXT.INSERTAR_LINEA` y la ausencia de objetos homónimos
  incompatibles.
- El inventario de solo lectura del 2026-07-31 confirmó paquete y cuerpo
  `VALID`, la firma vigente de siete argumentos de entrada y la ausencia del
  procedimiento autónomo nuevo.
- La validación posterior comprobará columna, índice, procedimientos válidos,
  lectura de históricos y posibilidad de insertar una línea normalizada en un
  entorno autorizado y recuperable.
- No se ejecuta ninguna migración como parte de la planificación.

## Estrategia de pruebas

- **Dominio**: instantánea completa, compatibilidad de reconstitución legacy,
  obligatoriedad al reemplazar, duplicados, cantidad y preservación al crear
  revisiones.
- **Aplicación**: ids de línea, borrados, tasa requerida, id manipulado/manual/
  desclasificado/inexistente, duplicados, catálogo vacío, resolución por lote,
  copia de nueva selección, conservación de instantánea con la misma tasa,
  normalización de línea antigua y ausencia de escritura ante cualquier error.
- **Infraestructura unitaria**: SQL de elegibilidad y orden, parámetros
  enlazados, mapeo del read model y llamada al procedimiento aditivo con concepto.
- **Presentación unitaria**: el detalle entrega opciones al Twig solo para el
  borrador y conserva el manejo de fallo; CSRF del POST permanece cubierto por
  su prueba existente.
- **JavaScript focalizado**: alta con nombres nuevos, autocompletado, limpieza,
  duplicado, liberación al borrar, catálogo vacío e índices monotónicos.
- **Guía manual opcional**: `quickstart.md` conserva recorridos de selección,
  legacy, emisión y PDF como ayuda diagnóstica no bloqueante y sin tarea de
  cierre obligatoria.
- **Oracle autorizada**: preflight, migración aditiva, unicidad condicionada,
  compatibilidad del procedimiento anterior, procedimiento nuevo y rollback
  guardado. No forma parte de la puerta ordinaria ni se ejecuta sin permiso.

## Validación

Puerta ordinaria de desarrollo:

```bash
composer lint:php
composer test:unit
```

Como se modifica JavaScript, se añade únicamente el Jest focalizado:

```bash
cd app/backoffice/wwwroot/tests
npm test -- --runTestsByPath tests/presupuestoDraftLinesTest.js
```

No se incluyen PHPStan, PHPCS, suites PHPUnit completas, integración,
funcionales, `composer check` ni `quality:check`. La puerta completa permanece
obligatoria en `deploy:promocionar` antes de producción.

La comprobación Oracle descrita en [quickstart.md](./quickstart.md) será una
actividad separada, manual y autorizada por tratarse de una integración de
esquema. Durante la planificación no se ejecutan pruebas ni migraciones.

## Despliegue y reversión

1. Aprobar la spec, generar `tasks.md` y completar la implementación.
2. En un entorno Oracle recuperable y autorizado, inventariar el contrato
   vigente de `PKG_PREINSEXT.INSERTAR_LINEA` y ejecutar `00-preflight.sql`.
3. Aplicar la columna y el índice con `01-linea-concepto.sql`, y después el
   procedimiento autónomo con `02-insertar-linea-tasa.sql`.
4. Ejecutar `03-validar.sql` y el smoke de inserción dentro de una transacción
   que se revierta en el entorno de validación.
5. Desplegar la misma revisión de aplicación mediante la tarea pública de
   Deployer y validar el flujo manual mínimo.
6. Ante fallo de aplicación, usar el rollback autorizado de Deployer; el esquema
   aditivo puede permanecer porque conserva el procedimiento anterior.
7. Probar `rollback.sql` en un clon: debe retirar el procedimiento autónomo,
   índice y columna solo si no existen instantáneas; con datos nuevos debe
   abortar sin alterarlos.

No se ejecutarán migraciones, despliegues ni rollback sin autorización humana
explícita.

## Riesgos y mitigaciones

| Riesgo | Impacto | Mitigación |
|---|---|---|
| Confiar en concepto, descripción o precio del POST | Manipulación del presupuesto | Resolver por ids en servidor y construir instantáneas autorizadas |
| Tasa desclasificada entre carga y guardado | Línea asociada a tasa no disponible | Revalidar el conjunto inmediatamente antes de la transacción |
| Repetir una tasa | Doble cobro o líneas ambiguas | Validación en aplicación, agregado e índice único condicionado |
| Actualizar instantáneas sin cambiar selección | Cambios silenciosos en borradores | Conservar snapshot si tasa e instantánea siguen completas |
| Endurecer columnas globalmente | Históricos ilegibles o migración fallida | Columnas nullable y regla obligatoria solo al guardar borradores |
| Sustituir la firma de `insertar_linea` | Ruptura de consumidores o rollback | Añadir `insertar_linea_tasa` y preservar el procedimiento anterior |
| Reemplazar el paquete compartido | Riesgo sobre procedimientos ajenos | Usar un procedimiento autónomo y verificar que el paquete queda intacto |
| Rollback después de guardar conceptos | Pérdida de datos de instantánea | Rollback guardado; mantener esquema aditivo o restaurar backup |
| Catálogo muy grande sin filtros | Selector pesado | Consulta mínima y una sola carga; medir en validación sin introducir filtros no aprobados |
| JavaScript deshabilitado | Valores incompletos o duplicados | HTML required y validación autoritativa de aplicación |
| Firma legacy en `SolicitudRegistrationFlowTest.php` | `composer test:unit` se detiene antes de ejecutar casos aunque el selector de suites sea correcto | Corregir el doble en su alcance autorizado y repetir la puerta canónica |

## Excepciones constitucionales

Ninguna. El rollback de esquema guardado no constituye una excepción: evita
pérdida de datos y mantiene una reversión de aplicación compatible gracias al
carácter aditivo de la migración.
