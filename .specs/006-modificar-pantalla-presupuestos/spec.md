# Especificación: Selección de tasas en presupuestos

**Feature**: `006-modificar-pantalla-presupuestos`  
**Creada**: 2026-07-31  
**Estado**: En implementación

**Entrada**: "Sustituir la introducción manual de líneas de presupuesto por la selección obligatoria de tasas UXXI importadas"

## Trazabilidad de estado

- 2026-07-31 Creación en estado Borrador mediante `speckit.specify`.
- 2026-07-31 Transición de Borrador a Aprobada por autorización expresa del
  usuario tras resolver el análisis de consistencia.
- 2026-07-31 Transición de Aprobada a En implementación al ejecutar
  `speckit.implement`; el comando del pre-hook estaba declarado pero no
  instalado y se aplicó la transición canónica requerida por el flujo.
- 2026-07-31 Revisión posterior a la implementación: el post-hook tampoco está
  instalado; se conserva En implementación porque T027 requiere autorización
  humana específica y no se ejecutó ningún cambio Oracle.

## Objetivo

Evitar diferencias entre el catálogo oficial de tasas y los presupuestos del
Backoffice, sustituyendo la introducción manual del concepto, la descripción y
el precio unitario de cada línea por la selección de una tasa importada desde
UXXI.

## Contexto y alcance

Actualmente, al crear o editar un presupuesto se pueden introducir manualmente
la descripción, la cantidad y el precio unitario de sus líneas. La aplicación
ya dispone de tasas importadas desde UXXI, con concepto presupuestario,
descripción e importe, que pasan a ser la fuente de esos valores.

### Incluido

- Selección de una tasa UXXI disponible al añadir o editar una línea de un
  presupuesto en borrador.
- Cumplimentación automática del concepto presupuestario, la descripción y el
  precio unitario de la línea.
- Conservación de la edición de la cantidad y del cálculo vigente de importes.
- Obligatoriedad de asignar una tasa a todas las líneas antes de guardar,
  incluidas las líneas manuales de borradores existentes que se estén editando.
- Prevención de tasas repetidas y control de tasas que hayan dejado de estar
  disponibles.

### Fuera de alcance

- La importación, clasificación, alta, modificación o administración del
  catálogo de tasas.
- La incorporación de filtros o búsquedas adicionales al selector de tasas.
- La modificación automática de presupuestos que no estén siendo editados.
- Los cambios en el cálculo, guardado, emisión, revisión o generación de PDF de
  presupuestos, salvo las validaciones necesarias para seleccionar tasas.
- La transformación retroactiva de presupuestos ya emitidos o históricos.

## Actores

- **Personal de Backoffice**: crea y modifica presupuestos en borrador y
  selecciona las tasas que justifican sus líneas.
- **Responsable del presupuesto**: recibe un presupuesto cuyos conceptos e
  importes proceden del catálogo oficial de tasas.

## Historias de usuario

### HU1 - Añadir una línea desde una tasa importada (P1)

Como personal de Backoffice, quiero seleccionar una tasa importada al añadir
una línea, para utilizar el concepto, la descripción y el importe oficiales sin
tener que transcribirlos.

**Prueba independiente**: Crear un presupuesto en borrador, añadir una línea,
seleccionar una tasa y comprobar que los valores derivados aparecen
automáticamente y no pueden editarse de forma manual.

**Escenarios de aceptación**:

1. **Dado** un presupuesto en borrador, **cuando** se añade una línea,
   **entonces** se muestra un selector con todas las tasas UXXI disponibles y
   sin filtros adicionales.
2. **Dada** una línea nueva, **cuando** se selecciona una tasa, **entonces** la
   línea recibe su concepto presupuestario, descripción y precio unitario.
3. **Dada** una línea asociada a una tasa, **cuando** el usuario intenta editar
   el concepto, la descripción o el precio unitario, **entonces** esos valores
   permanecen protegidos frente a la edición manual.
4. **Dada** una línea asociada a una tasa, **cuando** se modifica su cantidad,
   **entonces** el importe de línea y los totales se recalculan conforme al
   comportamiento vigente.

### HU2 - Editar y regularizar las líneas de un borrador (P1)

Como personal de Backoffice, quiero seleccionar o cambiar la tasa de una línea
al editar un borrador, para que todas las líneas que vuelva a guardar queden
vinculadas a una tasa válida.

**Prueba independiente**: Abrir un borrador existente con una línea manual,
intentar guardarlo, asignar una tasa a la línea y verificar que solo entonces se
permite guardar.

**Escenarios de aceptación**:

1. **Dado** un borrador existente con una línea manual, **cuando** se intenta
   guardar sin asignarle una tasa, **entonces** el guardado queda bloqueado y se
   identifica la línea que requiere selección.
2. **Dada** una línea manual de un borrador existente, **cuando** se selecciona
   una tasa, **entonces** sus valores derivados se sustituyen por los de la tasa
   elegida y la cantidad conserva su comportamiento editable.
3. **Dada** una línea ya vinculada, **cuando** se selecciona otra tasa,
   **entonces** el concepto, la descripción y el precio unitario se actualizan
   con los valores de la nueva selección.
4. **Dado** un presupuesto que no se abre para edición, **cuando** entra en vigor
   este cambio, **entonces** sus líneas no se asignan, sustituyen ni modifican de
   forma automática.

### HU3 - Impedir asociaciones no válidas (P1)

Como personal de Backoffice, quiero recibir indicaciones claras cuando una tasa
no sea válida para una línea, para corregir el presupuesto antes de guardarlo.

**Prueba independiente**: Intentar guardar un borrador con una tasa repetida y
otro con una tasa que dejó de estar disponible, y comprobar que ambos casos se
bloquean sin alterar las demás líneas.

**Escenarios de aceptación**:

1. **Dada** una tasa ya utilizada en una línea del presupuesto, **cuando** se
   intenta seleccionarla en otra línea, **entonces** se rechaza la duplicidad y
   se informa de que la tasa ya está incluida.
2. **Dada** una línea cuya tasa ha dejado de estar disponible, **cuando** se
   intenta guardar el borrador, **entonces** el guardado queda bloqueado y se
   solicita seleccionar otra tasa disponible.
3. **Dada** una línea con una tasa no disponible, **cuando** se muestra el error,
   **entonces** el sistema no elimina la línea ni selecciona una sustituta de
   forma automática.
4. **Dado** que no existen tasas UXXI disponibles, **cuando** se añade o edita
   una línea, **entonces** se informa de la imposibilidad de completar la
   selección y no se permite guardar la línea sin tasa.

## Flujos alternativos y casos límite

- Un borrador con varias líneas manuales exige asignar una tasa distinta y
  disponible a cada una antes de guardarse.
- Una misma tasa no puede ocupar dos líneas del mismo presupuesto; si se
  necesitan varias unidades se expresa mediante la cantidad de una única línea.
- El cambio de tasa reemplaza todos los valores derivados de la selección
  anterior, pero no decide ni modifica automáticamente la cantidad.
- Eliminar una línea libera su tasa para que pueda elegirse en otra línea del
  mismo presupuesto.
- Cancelar la edición no regulariza ni altera las líneas manuales preexistentes.
- Los errores de validación no escriben parcialmente el presupuesto ni eliminan
  o reemplazan líneas de forma automática; el redirect y los mensajes conservan
  su comportamiento vigente.

## Requisitos

### Requisitos funcionales

- **RF-001**: El sistema DEBE ofrecer un selector de tasa en cada línea editable
  de un presupuesto en borrador.
- **RF-002**: El selector DEBE incluir todas las tasas importadas desde UXXI que
  estén disponibles para su uso y no DEBE exigir filtros previos.
- **RF-003**: Toda línea DEBE tener una tasa seleccionada antes de guardar el
  borrador.
- **RF-004**: Al seleccionar una tasa, el sistema DEBE completar el concepto
  presupuestario, la descripción y el precio unitario con los valores de esa
  tasa.
- **RF-005**: El concepto presupuestario, la descripción y el precio unitario
  derivados de una tasa NO DEBEN ser editables manualmente mientras la línea
  permanezca vinculada a ella.
- **RF-006**: La cantidad DEBE continuar siendo editable y DEBE conservar las
  reglas y validaciones vigentes.
- **RF-007**: El importe de la tasa seleccionada DEBE utilizarse como precio
  unitario; el importe de línea y los totales DEBEN conservar el cálculo vigente
  basado en la cantidad.
- **RF-008**: Cada línea DEBE estar vinculada a una única tasa.
- **RF-009**: Una tasa NO DEBE aparecer en más de una línea del mismo
  presupuesto.
- **RF-010**: Al cambiar la tasa seleccionada, el sistema DEBE sustituir todos
  los valores derivados por los de la nueva tasa.
- **RF-011**: Como aplicación de RF-003 a datos legacy, al guardar un borrador
  existente el sistema DEBE exigir que sus líneas manuales hayan sido asignadas
  a una tasa.
- **RF-012**: Si una tasa seleccionada deja de estar disponible, el sistema DEBE
  bloquear el guardado hasta que el usuario seleccione otra tasa disponible.
- **RF-013**: El sistema NO DEBE eliminar una línea, reemplazar una tasa ni
  escoger una alternativa automáticamente cuando una selección deje de ser
  válida.
- **RF-014**: La eliminación y ordenación de líneas, el guardado del borrador,
  los cálculos y la emisión del presupuesto DEBEN mantener su comportamiento
  vigente cuando las selecciones sean válidas.
- **RF-015**: Los valores ya guardados en una línea NO DEBEN modificarse de forma
  automática por cambios posteriores en el catálogo. Seleccionar una tasa
  distinta o regularizar una línea legacy sin snapshot completo DEBE copiar los
  valores vigentes de la tasa en ese momento; conservar la misma selección DEBE
  mantener el snapshot guardado.
- **RF-016**: La entrada en vigor de esta funcionalidad NO DEBE modificar
  presupuestos que no estén siendo editados ni presupuestos emitidos o
  históricos.
- **RF-017**: La funcionalidad NO DEBE permitir crear, editar, importar ni
  clasificar tasas desde la pantalla de presupuestos.

## Reglas y validaciones

- **RN-001**: Solo son elegibles las tasas cuyo origen sea una importación desde
  UXXI y que estén disponibles para presupuestar.
- **RN-002**: El concepto presupuestario, la descripción y el importe de la tasa
  son los valores autorizados para la línea en el momento de la selección.
- **RN-003**: La cantidad expresa el número de unidades de la tasa y no altera la
  identidad de la tasa asociada.
- **RN-004**: La unicidad de una tasa se aplica dentro de cada presupuesto, no
  entre presupuestos diferentes.
- **RN-005**: Guardar un borrador es una operación conjunta: si alguna línea no
  cumple las reglas de selección, no se guarda parcialmente el presupuesto.
- **RN-006**: La regularización de líneas manuales solo se exige cuando el
  borrador se intenta guardar tras ser editado.
- **VAL-001**: Una línea sin tasa seleccionada impide el guardado y debe quedar
  identificada para su corrección.
- **VAL-002**: Una tasa repetida en el mismo presupuesto impide el guardado y
  debe indicar que ya existe otra línea con esa selección.
- **VAL-003**: Una tasa no disponible impide el guardado y debe solicitar una
  nueva selección sin alterar automáticamente la línea.
- **VAL-004**: Una tasa que carezca de alguno de los valores necesarios para
  completar la línea no puede considerarse disponible para su selección.
- **VAL-005**: Las validaciones vigentes de cantidad y cálculo continúan
  aplicándose junto con las nuevas validaciones de tasa.

## Contratos

- **Entrada**: Para cada línea se recibe una tasa UXXI seleccionada y una
  cantidad válida. La tasa debe estar disponible y no repetirse dentro del
  presupuesto.
- **Salida**: Cada línea válida presenta el concepto presupuestario, la
  descripción y el precio unitario tomados de la tasa, más el importe calculado
  según su cantidad. Los errores identifican la línea y el motivo corregible.
- **Compatibilidad**: Se conservan los contratos funcionales actuales de
  cálculo, guardado completo del borrador, eliminación y orden de líneas,
  emisión, revisión y PDF. Los presupuestos guardados mantienen los valores que
  fueron incorporados a sus líneas.

## Entidades y datos

- **Presupuesto en borrador**: presupuesto editable compuesto por líneas y
  totales, que solo puede guardarse si todas sus líneas son válidas.
- **Línea de presupuesto**: asociación entre una tasa y una cantidad; conserva
  el concepto presupuestario, la descripción y el precio unitario obtenidos al
  seleccionar la tasa, además de su importe calculado.
- **Tasa UXXI**: elemento importado del catálogo oficial que aporta identidad,
  concepto presupuestario, descripción, importe y estado de disponibilidad.
- **Impacto Oracle**: No se solicita modificar el catálogo de tasas ni
  transformar presupuestos históricos. La necesidad de adaptar la asociación de
  las líneas se evaluará durante la planificación técnica sin cambiar estas
  reglas funcionales.

## Criterios de éxito

- **CE-001**: En las pruebas de aceptación, el 100 % de las líneas nuevas se
  guarda con una tasa UXXI seleccionada.
- **CE-002**: En las pruebas de aceptación, seleccionar una tasa completa el
  concepto presupuestario, la descripción y el precio unitario sin entrada
  manual.
- **CE-003**: Ninguna prueba permite modificar manualmente los tres valores
  derivados mientras la línea permanece vinculada a una tasa.
- **CE-004**: El 100 % de los intentos de guardar líneas sin tasa, con tasa
  repetida o con tasa no disponible se bloquea con una indicación corregible.
- **CE-005**: Un borrador con líneas manuales existentes no puede volver a
  guardarse hasta asignar una tasa válida y distinta a cada línea.
- **CE-006**: Los escenarios vigentes de cantidad, cálculo de importes, totales,
  guardado, emisión y PDF producen los mismos resultados cuando todas las tasas
  seleccionadas son válidas.
- **CE-007**: La activación de la funcionalidad no modifica por sí sola ningún
  presupuesto guardado, emitido o histórico.

## Riesgos

- Un catálogo sin tasas disponibles impediría crear líneas; se mitiga mostrando
  el motivo antes del guardado y manteniendo el presupuesto sin cambios.
- La desaparición de una tasa durante una edición podría dejar una selección no
  válida; se mitiga comprobando la disponibilidad al guardar y solicitando una
  nueva selección.
- La regularización de borradores antiguos puede requerir intervención manual;
  se acepta para garantizar que cada nueva versión guardada use el catálogo
  oficial.
- Las descripciones extensas pueden dificultar la elección entre tasas; el
  selector debe mostrar información suficiente para distinguirlas sin añadir
  filtros fuera del alcance acordado.

## Supuestos

- Las tasas importadas desde UXXI disponen de concepto presupuestario,
  descripción e importe antes de considerarse disponibles.
- El importe de la tasa corresponde al precio unitario de la línea.
- La cantidad mantiene las reglas funcionales existentes y permite representar
  varias unidades sin repetir la tasa.
- El personal autorizado para editar presupuestos ya tiene acceso de lectura a
  las tasas disponibles.
- Los valores guardados en las líneas continúan funcionando como una copia de
  los valores elegidos, de forma que el historial no cambia silenciosamente.

## Dependencias

- Funcionalidad existente de creación, edición, cálculo, guardado y emisión de
  presupuestos del Backoffice.
- Catálogo de tasas y alcance presupuestario definido en la feature
  `004-ambito-presupuestario-tasas`.
- Importación y clasificación de tasas UXXI prevista en la feature
  `005-actualizar-importar-tasas`, que debe proporcionar tasas completas y
  disponibles antes de utilizar esta pantalla.

## Decisiones pendientes

- NINGUNA.
