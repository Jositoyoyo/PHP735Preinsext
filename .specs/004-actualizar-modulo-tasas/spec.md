# Especificación: actualización del módulo de tasas

**Feature**: `004-actualizar-modulo-tasas`
**Creada**: 2026-07-29
**Estado**: Implementada
**Reiniciada**: 2026-07-30

## Trazabilidad de estado

- 2026-07-29: creación inicial en estado Borrador.
- 2026-07-30: Borrador -> Aprobada - Aprobación humana previa a
  `/speckit.implement`.
- 2026-07-30: Aprobada -> En implementación - Transición automática previa a
  `/speckit.implement`.
- 2026-07-30: En implementación -> Implementada - Transición solicitada
  expresamente por el usuario; las validaciones y limitaciones conocidas
  permanecen registradas en `tasks.md`.
- 2026-07-30: reinicio de la iniciativa después de retirar sus artefactos de
  planificación; la especificación permanece en Borrador.
- 2026-07-30: se confirma que la búsqueda UXXI usa curso y año académico.
- 2026-07-30: se confirma que una selección para importar se valida mediante
  identificador UXXI, curso y año académico, aunque el identificador UXXI basta
  para localizar inequívocamente el candidato.
- 2026-07-30: se confirma que `codnum` de la fuente es el identificador UXXI.
- 2026-07-30: se amplía la eliminación a `tipoCursoCodigo`.
- 2026-07-30: se confirma que `desid3` es la versión inglesa de la descripción
  y se persiste en `Tasa` como `descripcionIngles`.
- 2026-07-30: se establece que un `uxxiId` ya importado no puede reasignarse a
  otro curso o año académico mediante sincronización.
- 2026-07-30: se establece inicialmente la comparación de filas repetidas por
  curso, año académico e importe.
- 2026-07-30: se refina la decisión anterior: diferencias en `desid1` o
  `desid3` también bloquean el candidato; los datos auxiliares no intervienen.
- 2026-07-30: se establece que `descripcionIngles` es opcional para todas las
  tasas y que los valores vacíos se normalizan a `null`.

## Objetivo

Simplificar el mantenimiento de tasas eliminando de su definición
`aceCodigo`, `tipoTasaCodigo`, `tipoImporteCodigo`, `tipoCursoCodigo`,
`alojamientoTipo` y `numSemanas`, sin alterar las operaciones vigentes de
consulta, alta, modificación, eliminación, búsqueda, importación y
sincronización.

La actualización debe impedir que esos seis datos se soliciten, se muestren,
condicionen el comportamiento de una tasa o permanezcan almacenados como parte
de ella.

## Contexto

Las tasas manuales e importadas contienen actualmente seis datos que dejan de
pertenecer al concepto de tasa. Algunos tienen nombres equivalentes en cursos,
solicitudes, alojamientos o presupuestos; esos datos externos conservan su
significado y quedan fuera de esta eliminación.

La fuente UXXI devuelve candidatos mediante una consulta por curso y año
académico. El resultado contiene un identificador propio y datos descriptivos,
económicos y auxiliares. Los datos auxiliares de la fuente pueden formar parte
del candidato UXXI sin convertirse en propiedades de la tasa persistida.

## Clarifications

### Session 2026-07-30

- **Pregunta**: ¿Qué papel debe tener `desid3` al importar o sincronizar una
  tasa, considerando que `Tasa` mantiene una única descripción?
  **Respuesta**: añadir a `Tasa` una segunda descripción persistente,
  `descripcionIngles`, cuyo valor procede de `desid3` y representa la versión
  en inglés.
- **Pregunta**: ¿Qué debe ocurrir si una búsqueda devuelve un `uxxiId` ya
  importado, pero asociado a un curso o año académico diferente del almacenado?
  **Respuesta**: rechazar la importación o sincronización por inconsistencia,
  sin reasignar la tasa ni persistir cambios.
- **Pregunta**: si UXXI devuelve varias filas con el mismo `uxxiId`, ¿qué campos
  deben compararse para decidir si son incompatibles?
  **Respuesta**: inicialmente, curso, año académico e importe.
- **Pregunta**: si las filas coinciden en esos tres valores, pero difieren en
  `desid1` o `desid3`, ¿qué valores deben persistirse?
  **Respuesta**: rechazar el candidato cuando difieran las descripciones. Esta
  decisión refina la respuesta anterior: se comparan curso, año, importe,
  `desid1` y `desid3`; los datos auxiliares quedan excluidos.
- **Pregunta**: ¿`descripcionIngles` debe ser obligatoria o puede quedar vacía?
  **Respuesta**: es opcional para todas las tasas y un valor vacío se normaliza
  a `null`.
- **Pregunta**: ¿Qué límite funcional aplica a `descripcionIngles` cuando está
  informada?
  **Respuesta**: admite como máximo 75 caracteres, igual que la descripción
  principal.

## Alcance

### Incluido

- Eliminar de `Tasa` los seis datos retirados.
- Eliminar esos datos de altas, ediciones, detalles, listados, filtros,
  importaciones, persistencia y mensajes exclusivos del módulo.
- Mantener el CRUD de tasas manuales con los datos vigentes.
- Mantener la búsqueda UXXI por curso y año académico.
- Mantener la selección, importación y sincronización de candidatos UXXI.
- Validar una selección UXXI mediante identificador UXXI, curso y año
  académico.
- Persistir `desid3` como `descripcionIngles` en las tasas importadas y
  sincronizarla junto con la descripción principal.
- Permitir gestionar `descripcionIngles` de forma opcional en tasas manuales.
- Mantener concepto y ámbito como clasificación presupuestaria restante.
- Adaptar las pruebas de regresión afectadas.

### Fuera de alcance

- Eliminar datos homónimos de cursos, solicitudes, alojamientos o presupuestos.
- Rediseñar esos módulos.
- Eliminar o sustituir la integración con UXXI.
- Añadir nuevas reglas de cálculo o clasificación.
- Cambiar el significado de concepto o ámbito presupuestario.
- Realizar cambios cosméticos o refactorizaciones no relacionados.

## Actores

- **Administrador de tasas**: consulta y mantiene tasas manuales.
- **Administrador importador**: busca, selecciona, importa y sincroniza tasas
  procedentes de UXXI.
- **Sistema UXXI**: proporciona candidatos de tasa.
- **Sistema presupuestario**: utiliza concepto y ámbito de las tasas.

## Historias de usuario

### HU1 - Mantener tasas sin datos retirados (P1)

Como administrador de tasas, quiero gestionar las tasas únicamente con sus
datos vigentes, para no introducir ni consultar información que ha dejado de
formar parte de ellas.

**Prueba independiente**: crear, consultar, modificar y eliminar una tasa manual
y comprobar que ninguno de los seis datos retirados aparece, se solicita o se
devuelve.

**Escenarios de aceptación**:

1. **Dada** una nueva tasa manual, **cuando** el administrador la registra,
   **entonces** completa la operación sin proporcionar datos retirados.
2. **Dada** una tasa existente, **cuando** se consulta o edita, **entonces**
   ningún dato retirado aparece en la interfaz o los filtros.
3. **Dada** una petición antigua que incluye datos retirados, **cuando** los
   demás datos son válidos, **entonces** se ignoran los campos retirados y se
   completa la operación.
4. **Dada** una tasa inexistente, **cuando** se consulta, modifica o elimina,
   **entonces** se conserva el resultado funcional de recurso no encontrado.
5. **Dada** una tasa manual, **cuando** se crea o modifica sin descripción
   inglesa, **entonces** la operación puede completarse y el dato se conserva
   como `null`.

### HU2 - Buscar e importar tasas desde UXXI (P1)

Como administrador importador, quiero buscar candidatos UXXI por curso y año
académico e importar una selección validada, para mantener las tasas sin
depender de los datos retirados.

**Prueba independiente**: buscar por curso y año, seleccionar un candidato,
importarlo y repetir la operación para comprobar que el identificador UXXI
reconoce la tasa existente y evita duplicados.

**Escenarios de aceptación**:

1. **Dado** un curso y año académico válidos, **cuando** se realiza la búsqueda,
   **entonces** UXXI devuelve los candidatos que cumplen ambos criterios.
2. **Dado** un candidato nuevo, **cuando** se importa, **entonces** se valida su
   identificador UXXI junto con el curso y año buscados antes de persistirlo.
3. **Dado** un identificador UXXI ya importado con alguna descripción o el
   importe modificados, **cuando** se sincroniza, **entonces** se actualiza la
   misma tasa y no se crea un duplicado.
4. **Dada** una selección manipulada cuyo identificador, curso o año no
   corresponde al resultado vigente, **cuando** se intenta importar,
   **entonces** se rechaza sin cambios parciales.
5. **Dadas** varias filas con el mismo identificador UXXI que difieren en curso,
   año, importe o alguna descripción, **cuando** se muestran los resultados,
   **entonces** se identifican como ambiguas y no se pueden seleccionar.
6. **Dadas** varias tasas distintas del mismo curso y año con identificadores
   UXXI diferentes, **cuando** se muestran, **entonces** siguen siendo
   candidatos independientes.
7. **Dado** un candidato con `desid3`, **cuando** se importa o sincroniza,
   **entonces** su versión inglesa se persiste en `descripcionIngles` de la
   misma tasa.
8. **Dado** un `uxxiId` ya importado, **cuando** aparece asociado a un curso o
   año distinto del almacenado, **entonces** la operación se rechaza por
   inconsistencia sin modificar la tasa.

### HU3 - Conservar la clasificación presupuestaria restante (P2)

Como responsable del mantenimiento, quiero conservar concepto y ámbito en las
tasas, para mantener la clasificación presupuestaria no retirada.

**Prueba independiente**: crear o modificar una tasa clasificada y comprobar
que conserva concepto y ámbito sin solicitar tipo de curso, alojamiento o
semanas.

**Escenarios de aceptación**:

1. **Dada** una tasa clasificada, **cuando** se consulta, **entonces** conserva
   su concepto y ámbito.
2. **Dada** una tasa con clasificación histórica adicional, **cuando** finaliza
   la actualización, **entonces** deja de diferenciarse por tipo de curso,
   alojamiento o semanas.

## Contrato funcional UXXI

### Búsqueda

- Criterios obligatorios: curso y año académico.
- Ambos criterios deben validarse antes de consultar.
- Una búsqueda sin resultados devuelve una colección vacía y no crea tasas.

### Candidato

La fuente proporciona:

- `codnum`: identificador UXXI estable del candidato.
- `pla_codalf`: curso.
- `any_anyaca`: año académico.
- `desid1`: descripción principal de la tasa.
- `desid3`: versión en inglés de la descripción, que se persiste en
  `descripcionIngles`.
- `impeco`: importe.
- `ace_codnum`, `cim_tipcim` y `cim_codnum`: datos auxiliares de la fuente.

Los datos auxiliares pueden representarse en el candidato UXXI para reflejar
fielmente la fuente, pero NO forman parte de `Tasa` ni se persisten como las
propiedades retiradas. `desid3` no es un dato auxiliar: es la fuente de la
segunda descripción persistente.

### Validación e identidad

- El identificador UXXI basta para localizar un candidato y reconocer una tasa
  ya importada.
- Antes de importar se valida conjuntamente que identificador UXXI, curso y año
  académico coinciden con un resultado vigente de la búsqueda.
- Curso y año son contexto de validación y criterios de búsqueda; no sustituyen
  al identificador UXXI como identidad estable.
- Un `uxxiId` ya importado con un curso o año diferente del candidato vigente
  representa una inconsistencia y no puede sincronizarse ni reasignarse.
- La descripción principal, la descripción inglesa y el importe son datos
  sincronizables y no forman parte de la identidad.
- Varias filas del mismo `uxxiId` son ambiguas si difieren en curso, año,
  importe, `desid1` o `desid3`. Las diferencias en datos auxiliares no producen
  ambigüedad por sí solas.

## Flujos alternativos y casos límite

- Una búsqueda con curso o año inválido se rechaza antes de consultar UXXI.
- Una búsqueda válida sin candidatos devuelve un resultado vacío.
- Una selección vacía, desconocida, caducada, manipulada o ambigua se rechaza
  sin persistir cambios.
- Un candidato cuyo `uxxiId` ya está almacenado con otro curso o año se rechaza
  como inconsistente sin modificar la tasa existente.
- Dos importaciones del mismo identificador UXXI no crean duplicados.
- Un fallo durante un lote de importación o sincronización no deja cambios
  parciales.
- Si existen varias tasas almacenadas con el mismo identificador UXXI, se
  conserva la actualizada más recientemente y, si las fechas coinciden, la de
  identificador interno más alto.
- Los identificadores UXXI diferentes de un mismo curso y año no se consolidan
  entre sí.
- Los datos homónimos de otros módulos no se eliminan ni cambian de significado.

## Requisitos

### Requisitos funcionales

- **RF-001**: una tasa NO DEBE contener ni exponer `aceCodigo`,
  `tipoTasaCodigo`, `tipoImporteCodigo`, `tipoCursoCodigo`, `alojamientoTipo` o
  `numSemanas`.
- **RF-002**: alta y modificación NO DEBEN solicitar ni incorporar los seis
  datos retirados; si una petición antigua los incluye, DEBEN ignorarse cuando
  el resto sea válido.
- **RF-003**: detalles, listados, filtros y resultados de tasas NO DEBEN mostrar
  ni utilizar los datos retirados.
- **RF-004**: ninguna tasa conservada por el sistema DEBE mantener valores de
  los seis datos retirados.
- **RF-005**: el administrador DEBE poder crear, consultar, modificar y eliminar
  tasas manuales con el contrato vigente.
- **RF-006**: la búsqueda UXXI DEBE exigir curso y año académico como criterios.
- **RF-007**: `codnum` de la fuente DEBE mapearse como identificador UXXI; NO
  DEBE usarse `cim_codnum` con ese significado.
- **RF-008**: el candidato UXXI DEBE representar curso, año, las dos
  descripciones, importe y datos auxiliares proporcionados por la fuente;
  `desid3` DEBE mapearse a `descripcionIngles`.
- **RF-009**: antes de importar, el sistema DEBE validar identificador UXXI,
  curso y año contra un resultado vigente.
- **RF-010**: el identificador UXXI DEBE bastar para reconocer y localizar una
  tasa ya importada.
- **RF-011**: una sincronización repetida del mismo identificador UXXI NO DEBE
  crear duplicados.
- **RF-012**: filas incompatibles con el mismo identificador UXXI DEBEN
  mostrarse como ambiguas y NO DEBEN poder importarse arbitrariamente; la
  incompatibilidad se determina comparando curso, año académico, importe,
  `desid1` y `desid3`.
- **RF-013**: identificadores UXXI diferentes del mismo curso y año DEBEN
  conservarse como candidatos y tasas independientes.
- **RF-014**: las tasas DEBEN conservar clasificación por concepto y ámbito.
- **RF-015**: la aplicabilidad de una tasa NO DEBE depender de tipo de curso,
  alojamiento o semanas.
- **RF-016**: los datos homónimos de otros módulos DEBEN permanecer intactos.
- **RF-017**: los mensajes de validación, ausencia y fallo de importación DEBEN
  continuar siendo comprensibles.
- **RF-018**: si existen tasas almacenadas duplicadas por identificador UXXI,
  DEBE conservarse la de actualización más reciente y, ante empate, la de
  identificador interno más alto.
- **RF-019**: `Tasa` DEBE contener una segunda descripción persistente
  `descripcionIngles`, alimentada por `desid3` al importar y sincronizar.
- **RF-020**: si un `uxxiId` ya importado aparece asociado a un curso o año
  académico diferente, el sistema DEBE rechazar la operación y NO DEBE
  reasignar ni duplicar la tasa.
- **RF-021**: `descripcionIngles` DEBE ser opcional para tasas manuales e
  importadas; un valor vacío DEBE normalizarse y persistirse como `null`.

### Requisitos no funcionales

- **RNF-001**: debe preservarse el comportamiento no afectado del módulo.
- **RNF-002**: importación y sincronización por lotes deben ser atómicas.
- **RNF-003**: ningún dato UXXI debe persistirse sin validación funcional.
- **RNF-004**: deben existir pruebas de regresión proporcionales para CRUD,
  búsqueda, mapeo UXXI, validación de selección, idempotencia, ambigüedad y
  clasificación.

## Reglas y validaciones

- **RN-001**: `uxxiId` corresponde a `codnum` de UXXI.
- **RN-002**: la búsqueda usa curso y año académico.
- **RN-003**: la selección se valida mediante `uxxiId + cursoCodigo +
  anyoAcademico`.
- **RN-004**: `uxxiId` es la identidad estable y suficiente para reconocer una
  tasa importada.
- **RN-005**: las descripciones principal e inglesa y el importe pueden cambiar
  sin crear una identidad nueva.
- **RN-006**: concepto y ámbito están ambos informados o ambos ausentes.
- **RN-007**: ningún dato retirado del concepto de tasa puede reaparecer por
  proceder del candidato UXXI.
- **RN-008**: el curso y año almacenados de una tasa importada son invariantes
  respecto de su `uxxiId`; una discrepancia se trata como inconsistencia.
- **RN-009**: diferencias en `desid1` o `desid3` entre filas del mismo `uxxiId`
  constituyen ambigüedad; las diferencias limitadas a datos auxiliares no.
- **VAL-001**: curso mantiene su formato vigente.
- **VAL-002**: año académico mantiene el formato `YYYY-YY`.
- **VAL-003**: descripción principal e importe deben ser válidos antes de
  persistir o sincronizar.
- **VAL-004**: la selección debe existir en el resultado actualizado para el
  curso y año indicados.
- **VAL-005**: una petición antigua no es inválida únicamente por incluir
  campos retirados.
- **VAL-006**: `descripcionIngles` es opcional; cuando esté informada debe
  contener como máximo 75 caracteres antes de persistir o sincronizar.
- **VAL-007**: antes de sincronizar una tasa existente, curso y año del
  candidato deben coincidir con los valores almacenados.
- **VAL-008**: las filas repetidas de un `uxxiId` deben compararse por curso,
  año, importe normalizado, `desid1` y `desid3` normalizados para determinar si
  el candidato es ambiguo.
- **VAL-009**: un `desid3` vacío debe normalizarse a `null` antes de validar,
  comparar o persistir.

## Entidades y datos

- **Tasa**: identificador interno, identificador UXXI opcional, curso, año
  académico, descripción principal, `descripcionIngles` opcional, importe,
  origen, fechas, concepto y ámbito.
- **Candidato UXXI**: identificador `codnum`, curso, año, descripción principal,
  descripción inglesa, importe y datos auxiliares de la fuente.
- **Resultado de importación**: candidato nuevo, modificado, sin cambios,
  inválido, ambiguo o inconsistente.

## Criterios de éxito

- **CE-001**: ninguna pantalla, formulario, filtro o salida de tasas contiene
  los seis datos retirados.
- **CE-002**: al consultar cualquier tasa conservada no se recupera ninguno de
  los seis datos retirados.
- **CE-003**: las pruebas verifican CRUD manual sin datos retirados.
- **CE-004**: las pruebas verifican búsqueda UXXI por curso y año.
- **CE-005**: las pruebas verifican que `codnum` se usa como `uxxiId`.
- **CE-006**: una selección se importa solo si identificador, curso y año
  coinciden con el resultado vigente.
- **CE-007**: una importación repetida por `uxxiId` no crea duplicados.
- **CE-008**: filas incompatibles con el mismo `uxxiId` aparecen ambiguas y no
  producen cambios; la incompatibilidad comprende diferencias de curso, año,
  importe, `desid1` o `desid3`, pero no diferencias solo auxiliares.
- **CE-009**: candidatos con distinto `uxxiId` del mismo curso/año siguen siendo
  independientes.
- **CE-010**: concepto y ámbito continúan disponibles en tasas.
- **CE-011**: tipo de curso, alojamiento y semanas dejan de clasificar tasas.
- **CE-012**: una búsqueda acotada al módulo no encuentra consumidores activos
  de los seis datos retirados.
- **CE-013**: las pruebas confirman que los datos homónimos externos permanecen.
- **CE-014**: un lote fallido no deja importaciones parciales.
- **CE-015**: la consolidación histórica por `uxxiId` conserva el registro
  correcto y no mezcla identificadores diferentes.
- **CE-016**: las pruebas verifican que `desid3` se persiste y sincroniza como
  `descripcionIngles` sin alterar la identidad de la tasa.
- **CE-017**: las pruebas verifican que un `uxxiId` asociado a otro curso o año
  se rechaza sin reasignación, duplicados ni cambios parciales.
- **CE-018**: las pruebas verifican que tasas manuales e importadas admiten
  `descripcionIngles = null` y que un valor vacío se normaliza a `null`.

## Riesgos

- Confundir `cim_codnum` con el identificador UXXI produciría asociaciones
  incorrectas; se mitiga con mapeo y pruebas explícitas de `codnum`.
- Tratar curso y año como identidad podría fusionar tasas UXXI distintas; se
  mitiga usando `uxxiId` como identidad y ambos campos solo como búsqueda y
  validación contextual.
- Una discrepancia de curso o año para un `uxxiId` existente podría reasignar
  una tasa silenciosamente; se mitiga rechazando la operación.
- Los datos auxiliares de UXXI podrían reintroducir propiedades retiradas; se
  mitiga separando candidato y entidad.
- Una eliminación amplia podría afectar datos homónimos externos; se mitiga con
  pruebas de no regresión.

## Supuestos

- `codnum` identifica inequívocamente un candidato UXXI.
- `desid1` continúa siendo la descripción principal de la tasa.
- `desid3` es la versión en inglés de la descripción y se persiste como
  `descripcionIngles`.
- `descripcionIngles` es opcional tanto para tasas manuales como importadas.
- UXXI continúa proporcionando los campos enumerados en el contrato funcional.
- Concepto y ámbito siguen siendo la clasificación presupuestaria aprobada.

## Dependencias

- Disponibilidad de la vista UXXI durante búsqueda, validación e importación.
- Conservación de curso, año, ambas descripciones e importe en la fuente.

## Decisiones pendientes

- Ninguna.
