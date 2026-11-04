# Especificación: clasificación presupuestaria al importar tasas

**Feature**: `005-actualizar-importar-tasas`  
**Creada**: 2026-07-31  
**Estado**: En implementación
**Entrada**: `support/prompts/005-actualizar-importar-tasas/005-actualizar-importar-tasas.prompt.md`

## Trazabilidad de estado

- 2026-07-31: creación en estado Borrador mediante descubrimiento funcional
  interactivo de `speckit.specify`.
- 2026-07-31: la planificación confirma que no se requieren nuevos datos
  funcionales; la clasificación utiliza concepto y ámbito ya existentes.
- 2026-07-31: transición `Borrador -> Aprobada` autorizada por el usuario tras
  revisar el análisis de consistencia y aprobar sus correcciones.
- 2026-07-31: transición `Aprobada -> En implementación` automática previa a
  `/speckit.implement`, tras verificar spec, plan, tareas pendientes,
  constitución y ausencia de aclaraciones.

## Objetivo

Permitir que el administrador clasifique presupuestariamente las tasas
seleccionadas durante su importación desde UXXI, eligiendo de forma explícita
un concepto y un ámbito que se aplicarán conjuntamente a todas las tasas de la
misma operación.

La operación no podrá completarse si falta alguno de los dos valores o si la
clasificación proporcionada no es válida.

## Contexto y alcance

El Backoffice permite buscar tasas procedentes de UXXI, consultar sus datos,
seleccionar una o varias filas y ejecutar la acción «Importar seleccionadas».
Los candidatos pueden representar tasas nuevas o tasas ya importadas que deben
sincronizarse conforme a las reglas vigentes.

Las tasas conservan concepto y ámbito como pareja de clasificación
presupuestaria. La operación de importación actual no permite que el
administrador elija expresamente esa clasificación para el lote seleccionado.

### Incluido

- Mostrar «Concepto de presupuesto» y «Ámbito de presupuesto» junto a la acción
  «Importar seleccionadas».
- Presentar inicialmente ambos selectores sin valor seleccionado.
- Exigir que el administrador elija un concepto y un ámbito válidos.
- Aplicar la misma pareja a todas las tasas incluidas en la operación.
- Aplicar la clasificación tanto a tasas nuevas como a tasas reconocidas para
  sincronización dentro del lote.
- Rechazar la operación completa cuando la selección o la clasificación no
  sean válidas.
- Mantener las opciones vigentes de concepto y ámbito.
- Conservar las reglas actuales de búsqueda, identidad, validación,
  sincronización y atomicidad de tasas UXXI.

### Fuera de alcance

- Crear, modificar, ordenar o eliminar opciones de concepto o ámbito.
- Cambiar el significado de las clasificaciones presupuestarias existentes.
- Permitir una clasificación diferente para cada tasa de un mismo lote.
- Modificar el alta, consulta, edición o eliminación manual de tasas.
- Alterar la búsqueda, identidad, deduplicación o resolución de ambigüedades de
  candidatos UXXI.
- Rediseñar otros flujos o módulos presupuestarios.
- Incorporar valores predeterminados o recordar selecciones de operaciones
  anteriores.
- Realizar cambios visuales no necesarios para incorporar los dos selectores y
  sus validaciones.

## Actores

- **Administrador importador**: busca candidatos UXXI, selecciona las tasas,
  decide su clasificación presupuestaria e inicia la importación.
- **Sistema UXXI**: proporciona los candidatos que se validan antes de importar
  o sincronizar.
- **Sistema presupuestario**: consume la clasificación de concepto y ámbito
  asociada a las tasas.

## Historias de usuario

### HU1 - Clasificar un lote al importarlo (P1)

Como administrador importador, quiero seleccionar un concepto y un ámbito al
importar tasas desde UXXI, para que todas las tasas del lote queden asociadas a
la clasificación presupuestaria decidida.

**Prueba independiente**: buscar candidatos UXXI, seleccionar varias tasas,
elegir un concepto y un ámbito, importar el lote y comprobar que todas las
tasas procesadas conservan la misma pareja seleccionada.

**Escenarios de aceptación**:

1. **Dadas** varias tasas nuevas seleccionadas y una pareja válida de concepto
   y ámbito, **cuando** el administrador pulsa «Importar seleccionadas»,
   **entonces** todas las tasas se importan con esa misma clasificación.
2. **Dada** una tasa ya importada que cumple las condiciones vigentes de
   sincronización, **cuando** forma parte de un lote con una clasificación
   válida, **entonces** se sincroniza y queda asociada a la pareja seleccionada.
3. **Dadas** tasas nuevas y sincronizables en una misma selección válida,
   **cuando** se completa la importación, **entonces** todas reciben la misma
   pareja de concepto y ámbito.
4. **Dada** una nueva consulta de candidatos, **cuando** se muestran los
   resultados, **entonces** concepto y ámbito aparecen sin valor seleccionado.

### HU2 - Impedir importaciones sin clasificación válida (P1)

Como administrador importador, quiero que la operación exija una clasificación
completa y válida, para evitar tasas importadas sin la decisión presupuestaria
requerida.

**Prueba independiente**: intentar importar una selección válida omitiendo o
manipulando los valores de clasificación y comprobar que no se procesa ninguna
tasa.

**Escenarios de aceptación**:

1. **Dadas** tasas seleccionadas y ambos selectores vacíos, **cuando** el
   administrador intenta importar, **entonces** la operación se rechaza y no
   se procesa ninguna tasa.
2. **Dado** únicamente un concepto válido, **cuando** se intenta importar,
   **entonces** la operación se rechaza porque falta el ámbito.
3. **Dado** únicamente un ámbito válido, **cuando** se intenta importar,
   **entonces** la operación se rechaza porque falta el concepto.
4. **Dado** un concepto o un ámbito que no pertenece a las opciones vigentes,
   **cuando** se intenta importar, **entonces** la operación se rechaza y se
   informa de que la clasificación no es válida.
5. **Dada** una clasificación válida pero ninguna tasa seleccionada, **cuando**
   se intenta importar, **entonces** se conserva el rechazo vigente por
   selección vacía.
6. **Dado** un lote con un candidato inválido, ambiguo, inconsistente o
   caducado, **cuando** se intenta importar, **entonces** se rechaza el lote
   completo sin cambios parciales.

## Flujos alternativos y casos límite

- Si falta el concepto, el ámbito o ambos, la operación no procesa ninguna
  tasa y comunica qué selección obligatoria falta.
- Si un valor recibido no pertenece a las opciones vigentes, se rechaza aunque
  la interfaz no permitiera seleccionarlo directamente.
- Una selección vacía continúa rechazándose aunque la clasificación esté
  completa.
- Un candidato desconocido, caducado, manipulado, ambiguo o inconsistente
  continúa sujeto a las validaciones vigentes.
- Si una tasa ya importada no puede sincronizarse conforme a las reglas
  vigentes, la clasificación elegida no evita ni sustituye ese rechazo.
- Si falla cualquier elemento de un lote, ninguna tasa del lote queda importada,
  sincronizada o reclasificada parcialmente.
- Los identificadores UXXI distintos de un mismo curso y año continúan siendo
  candidatos independientes aunque reciban la misma clasificación.

## Requisitos

### Requisitos funcionales

- **RF-001**: la operación DEBE mostrar un selector denominado «Concepto de
  presupuesto» junto a «Importar seleccionadas».
- **RF-002**: la operación DEBE mostrar un selector denominado «Ámbito de
  presupuesto» junto al selector de concepto.
- **RF-003**: ambos selectores DEBEN aparecer inicialmente sin valor
  seleccionado.
- **RF-004**: el administrador DEBE elegir expresamente un concepto y un ámbito
  antes de poder completar la importación.
- **RF-005**: el selector de concepto DEBE ofrecer Matrícula, Alojamiento, Día
  extra y Otro.
- **RF-006**: el selector de ámbito DEBE ofrecer CEFE, CUCE y General.
- **RF-007**: el sistema DEBE aplicar la misma pareja seleccionada a todas las
  tasas del lote.
- **RF-008**: una tasa nueva importada DEBE conservar el concepto y el ámbito
  seleccionados.
- **RF-009**: una tasa sincronizada dentro de la operación DEBE conservar el
  concepto y el ámbito seleccionados.
- **RF-010**: el sistema NO DEBE procesar ninguna tasa cuando la clasificación
  esté incompleta o no sea válida.
- **RF-011**: los errores de clasificación DEBEN comunicarse de forma que el
  administrador pueda identificar el valor ausente o inválido.
- **RF-012**: la incorporación de la clasificación NO DEBE sustituir ni relajar
  las validaciones vigentes de la selección UXXI.

### Requisitos no funcionales

- **RNF-001**: la importación o sincronización por lotes DEBE seguir siendo
  atómica, incluida la aplicación de concepto y ámbito.
- **RNF-002**: el cambio DEBE preservar el comportamiento no afectado de la
  búsqueda, selección, importación y sincronización UXXI.
- **RNF-003**: las validaciones DEBEN impedir que valores manipulados eludan las
  opciones funcionales disponibles.

## Reglas y validaciones

- **RN-001**: concepto y ámbito forman una pareja; ambos están informados o
  ambos están ausentes.
- **RN-002**: una operación de importación utiliza una única pareja de concepto
  y ámbito.
- **RN-003**: la pareja elegida se aplica a todas las tasas nuevas y
  sincronizadas incluidas en el lote.
- **RN-004**: la clasificación elegida no cambia la identidad de una tasa ni
  interviene en la resolución de candidatos UXXI duplicados o ambiguos.
- **RN-005**: la clasificación no permite importar un candidato que resulte
  inválido según las reglas UXXI vigentes.
- **VAL-001**: el concepto es obligatorio y debe pertenecer a Matrícula,
  Alojamiento, Día extra u Otro.
- **VAL-002**: el ámbito es obligatorio y debe pertenecer a CEFE, CUCE o
  General.
- **VAL-003**: informar solo uno de los dos valores constituye una
  clasificación incompleta.
- **VAL-004**: la selección debe contener al menos una tasa.
- **VAL-005**: cada tasa seleccionada debe existir en el resultado vigente y
  superar las validaciones actuales de importación o sincronización.
- **VAL-006**: cualquier error de clasificación o de candidato rechaza el lote
  completo.
- **VAL-007**: tras un rechazo, no debe persistir ningún cambio de datos ni de
  clasificación correspondiente a esa operación.

## Contratos

- **Entrada**: una o varias tasas seleccionadas, un concepto presupuestario y un
  ámbito presupuestario; los tres elementos son obligatorios para la operación.
- **Salida satisfactoria**: las tasas del lote quedan importadas o sincronizadas
  con la misma pareja de clasificación.
- **Salida de error**: la operación informa de selección vacía, concepto
  ausente o inválido, ámbito ausente o inválido, o del error funcional vigente
  del candidato UXXI, sin cambios parciales.
- **Compatibilidad**: se preservan el contrato funcional de candidatos UXXI y
  las reglas de identidad, ambigüedad, inconsistencia, sincronización y
  atomicidad definidas para el módulo de tasas.

## Entidades y datos

- **Lote de importación**: conjunto no vacío de tasas seleccionadas y una única
  pareja obligatoria de concepto y ámbito.
- **Clasificación presupuestaria**: concepto y ámbito que deben estar
  informados conjuntamente.
- **Tasa**: conserva su identidad y datos vigentes, incorporando la
  clasificación elegida al ser importada o sincronizada.
- **Impacto Oracle**: no se requieren nuevos datos funcionales; la iniciativa
  utiliza la clasificación ya disponible en las tasas.

## Criterios de éxito

- **CE-001**: concepto y ámbito se muestran junto a la acción de importación y
  aparecen inicialmente vacíos.
- **CE-002**: una selección válida con una clasificación válida importa o
  sincroniza todas sus tasas con la misma pareja.
- **CE-003**: ninguna importación se completa si falta el concepto, el ámbito o
  ambos.
- **CE-004**: ningún valor ajeno a las opciones vigentes puede aplicarse a una
  tasa mediante la importación.
- **CE-005**: las pruebas o la validación funcional cubren las cuatro opciones
  de concepto y los tres ámbitos disponibles.
- **CE-006**: una selección vacía continúa rechazándose aunque concepto y
  ámbito sean válidos.
- **CE-007**: un candidato UXXI inválido continúa rechazándose aunque la
  clasificación sea válida.
- **CE-008**: ante cualquier fallo del lote no queda ninguna tasa importada,
  sincronizada o reclasificada parcialmente.
- **CE-009**: las operaciones UXXI no relacionadas con la clasificación
  conservan su comportamiento vigente.

## Riesgos

- Una selección inicial predeterminada podría clasificar tasas sin una decisión
  consciente; se evita mostrando ambos selectores vacíos.
- Validar únicamente en la interfaz permitiría enviar valores manipulados; el
  contrato funcional exige comprobar que ambos pertenecen a las opciones
  vigentes.
- Aplicar la clasificación antes de validar todo el lote podría dejar cambios
  parciales; la atomicidad vigente se extiende expresamente a concepto y
  ámbito.
- La nueva clasificación podría alterar accidentalmente la identidad o las
  reglas UXXI; se exige preservar esos comportamientos.

## Supuestos

- Los conceptos vigentes son Matrícula, Alojamiento, Día extra y Otro.
- Los ámbitos vigentes son CEFE, CUCE y General.
- La misma clasificación es válida para todas las tasas que el administrador
  agrupa en una operación.
- Las tasas ya disponen de concepto y ámbito como clasificación
  presupuestaria.
- Las reglas de la feature `004-actualizar-modulo-tasas` continúan vigentes.

## Dependencias

- Disponibilidad de UXXI para buscar y validar los candidatos.
- Disponibilidad de las opciones vigentes de concepto y ámbito.
- Comportamiento funcional aprobado para búsqueda, selección, importación y
  sincronización en `specs/004-actualizar-modulo-tasas/spec.md`.

## Decisiones pendientes

- Ninguna.
