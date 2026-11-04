# Especificación: consulta del recibo de una solicitud

**Feature**: `009-consultar-recibo-solicitud`  
**Creada**: 2026-08-31  
**Estado**: En implementación
**Entrada**: "Añadir una funcionalidad para consultar en la Ficha administrativa el recibo de matrícula asociado a una solicitud y descargar su carta de confirmación cuando esté pagado."

## Trazabilidad de estado

- 2026-08-31 Creación en estado Borrador mediante `speckit.specify` después
  del descubrimiento funcional interactivo.
- 2026-08-31 Borrador -> Aprobada - Aprobación humana explícita solicitada por
  el usuario.
- 2026-08-31 Aprobada -> En implementación - Transición automática previa a
  `/speckit.implement`.

## Objetivo

Permitir que el personal administrativo consulte desde la Ficha administrativa
el estado actualizado de los recibos de matrícula de una solicitud, distinga
claramente si no se han emitido, están pendientes o constan como pagados y
descargue una carta de confirmación por cada recibo pagado.

## Contexto y alcance

Después de que el alumno acepta el presupuesto, UXXI puede emitir el recibo para
el pago de las tasas de matrícula mediante tarjeta o transferencia bancaria.
UXXI es la fuente inicial de la información del recibo y de su cobro, pero la
Ficha administrativa no presenta actualmente esa información ni permite
obtener directamente la carta de confirmación de matrícula.

### Incluido

- Incorporar en la Ficha administrativa un bloque con la información de pago.
- Decidir si procede la consulta según el estado de la solicitud.
- Recuperar la información de UXXI de forma asíncrona, sin recargar la ficha.
- Distinguir entre recibo no emitido, pendiente de pago y pagado.
- Mostrar independientemente todos los recibos aplicables cuando exista más de
  uno.
- Mostrar los datos funcionales disponibles de cada recibo y de su cobro.
- Generar y descargar una carta PDF por cada recibo pagado.
- Informar de forma controlada los errores de consulta y de generación de la
  carta.

### Fuera de alcance

- Cambiar la creación, aceptación o rechazo de presupuestos.
- Emitir, modificar, cobrar, anular o devolver recibos en UXXI.
- Modificar los estados o el ciclo de vida de solicitudes y matrículas.
- Alterar los importes o medios de pago registrados por UXXI.
- Rediseñar otras pantallas o documentos.
- Definir clases, servicios, controladores, consultas, estructuras de datos,
  componentes internos o decisiones arquitectónicas.

## Clarifications

### Session 2026-08-31

- Q: ¿Qué debe mostrarse para solicitudes en Borrador, Pendiente o Rechazada?
  → A: No se consulta UXXI y el bloque de pago se oculta completamente.
- Q: ¿Qué debe hacerse cuando UXXI devuelve varios recibos aplicables? → A: Se
  muestran todos, cada uno con su propio estado y sus datos.
- Q: ¿Cómo se presentan los estados mixtos y la descarga? → A: No existe un
  estado global; cada recibo conserva su estado y cada recibo pagado ofrece su
  propio botón de descarga.
- Q: ¿Qué datos se muestran para un recibo pendiente? → A: Referencia, fecha de
  emisión, importe y medio de pago cuando pueda identificarse.
- Q: ¿Qué contenido mínimo tiene la carta? → A: Identificación del alumno, la
  solicitud y el curso; declaración de matrícula confirmada; referencia,
  importe e importe cobrado del recibo seleccionado; fecha y medio de pago
  cuando esté disponible; y fecha de emisión de la carta.
- Q: ¿Deben aparecer los recibos anulados, invalidados o no válidos? → A: No;
  únicamente se muestran los recibos que UXXI considere válidos.
- Q: ¿En qué orden deben mostrarse varios recibos válidos? → A: Por fecha de
  emisión descendente, mostrando primero el recibo más reciente.
- Q: ¿Cómo puede el usuario repetir una consulta fallida? → A: Mediante un
  botón `Reintentar` en el bloque, sin recargar la página.

## Actores

- **Personal administrativo**: consulta el estado de los recibos desde la Ficha
  administrativa y descarga las cartas disponibles.
- **Alumno**: titular de la solicitud, la matrícula y los recibos consultados.
- **UXXI**: sistema de origen de la información de emisión y cobro.
- **Preinsext**: determina cuándo consultar, presenta los resultados y genera la
  carta asociada al recibo pagado seleccionado.

## Historias de usuario

### HU1 - Conocer el estado de pago de la matrícula (P1)

Como personal administrativo, quiero consultar el estado de los recibos de una
solicitud desde su ficha, para conocer si aún no se han emitido, están pendientes
o constan como pagados.

**Prueba independiente**: abrir fichas consultables cuyos resultados en UXXI
representen ausencia de recibos, cobro incompleto y cobro completo, y comprobar
que cada caso presenta el estado y mensaje correspondientes sin recargar la
página.

**Escenarios de aceptación**:

1. **Dada** una solicitud en estado Borrador, Pendiente o Rechazada, **cuando**
   el usuario abre la Ficha administrativa, **entonces** el bloque de pago
   permanece oculto y no se solicita información de recibos a UXXI.
2. **Dada** una solicitud cuyo estado permite consultar los recibos, **cuando**
   el usuario abre la ficha, **entonces** aparece un indicador de carga mientras
   se obtiene la información sin recargar la página.
3. **Dada** una consulta válida sin recibos aplicables, **cuando** finaliza la
   consulta, **entonces** se muestra `Recibo no emitido` y el mensaje `No se ha
   emitido ningún recibo de matrícula para esta solicitud.`.
4. **Dado** un recibo sin fecha de cobro, sin importe cobrado o sin ambos,
   **cuando** se presenta el resultado, **entonces** se muestra `Pendiente de
   pago` y el mensaje `El recibo de matrícula está pendiente de pago.`.
5. **Dado** un recibo con fecha e importe cobrados informados, **cuando** se
   presenta el resultado, **entonces** se muestra `Pagada` y el mensaje `La
   matrícula está pagada.`.

### HU2 - Revisar todos los recibos y sus datos (P1)

Como personal administrativo, quiero ver separadamente todos los recibos
aplicables y sus datos disponibles, para interpretar el historial sin que el
sistema oculte resultados ni atribuya un único estado al conjunto.

**Prueba independiente**: consultar una solicitud con varios recibos en estados
distintos y comprobar que todos aparecen una sola vez, con su estado individual
y los datos exigidos para cada estado.

**Escenarios de aceptación**:

1. **Dada** una consulta que devuelve varios recibos aplicables, **cuando** se
   presentan los resultados, **entonces** todos aparecen separadamente y cada
   uno conserva su estado y sus datos.
2. **Dados** varios recibos con estados diferentes, **cuando** se presenta el
   bloque, **entonces** no se calcula ni muestra un estado global.
3. **Dado** un recibo pendiente, **cuando** se presenta, **entonces** muestra su
   referencia, fecha de emisión, importe y medio de pago cuando este pueda
   identificarse.
4. **Dado** un recibo pagado, **cuando** se presenta, **entonces** muestra como
   mínimo referencia, fecha de emisión, importe, importe cobrado, fecha de
   cobro y medio de pago cuando este pueda identificarse.
5. **Dado** un recibo cuyo medio de pago no puede identificarse, **cuando** se
   presenta, **entonces** los demás datos y su estado siguen visibles sin
   atribuirle un medio de pago no confirmado.
6. **Dada** una consulta que solo devuelve recibos anulados, invalidados o no
   válidos, **cuando** finaliza, **entonces** ninguno de ellos se muestra y el
   resultado es `Recibo no emitido` al no existir recibos aplicables.
7. **Dados** varios recibos válidos con distintas fechas de emisión, **cuando**
   se presentan, **entonces** aparecen ordenados desde el más reciente hasta el
   más antiguo.

### HU3 - Descargar la carta de confirmación (P1)

Como personal administrativo, quiero descargar desde un recibo pagado su carta
de confirmación de matrícula, para disponer del documento correspondiente al
alumno, solicitud, curso y pago seleccionados.

**Prueba independiente**: seleccionar la descarga junto a un recibo pagado y
comprobar que se entrega un PDF que identifica el recibo seleccionado y contiene
todos los datos funcionales definidos.

**Escenarios de aceptación**:

1. **Dado** un recibo pagado, **cuando** se muestra en la ficha, **entonces**
   aparece junto a él el botón `Descargar carta de confirmación de matrícula`.
2. **Dado** un recibo pendiente, **cuando** se muestra en la ficha, **entonces**
   no ofrece el botón de descarga aunque otro recibo del mismo bloque sí esté
   pagado.
3. **Dado** un recibo pagado, **cuando** el usuario solicita la carta, **entonces**
   se descarga un PDF vinculado a ese recibo y con el contenido mínimo definido.
4. **Dado** un fallo al generar la carta, **cuando** el usuario solicita la
   descarga, **entonces** se muestra `No ha sido posible generar la carta de
   confirmación de matrícula.` y la ficha permanece disponible.

### HU4 - Mantener utilizable la ficha ante un fallo de UXXI (P1)

Como personal administrativo, quiero que un fallo al consultar los recibos no
impida revisar los demás datos de la solicitud, para poder continuar el trabajo
administrativo disponible.

**Prueba independiente**: provocar un fallo controlado de la consulta y
comprobar que se muestra el mensaje funcional de error mientras el resto de la
Ficha administrativa continúa visible y utilizable.

**Escenarios de aceptación**:

1. **Dada** una solicitud consultable, **cuando** no puede recuperarse la
   información de UXXI, **entonces** el bloque muestra `No ha sido posible
   consultar la información de pago en este momento. Inténtelo de nuevo más
   tarde.`.
2. **Dado** un error de consulta, **cuando** se informa al usuario, **entonces**
   el resto de los datos y acciones independientes de la Ficha administrativa
   permanecen disponibles.
3. **Dado** un error de consulta, **cuando** el usuario pulsa `Reintentar`,
   **entonces** el bloque vuelve a mostrar el indicador de carga y repite la
   consulta sin recargar la página.
4. **Dado** un reintento finalizado, **cuando** UXXI responde o vuelve a fallar,
   **entonces** el bloque sustituye la carga por los recibos aplicables o por el
   mismo estado de error con una nueva posibilidad de reintento.

## Flujos alternativos y casos límite

- Una consulta sin resultados muestra Recibo no emitido y nunca Pendiente de
  pago.
- Un recibo con solo la fecha de cobro informada permanece Pendiente de pago.
- Un recibo con solo el importe cobrado informado permanece Pendiente de pago.
- Varios recibos con el mismo estado se muestran individualmente y sin un estado
  agregado.
- Varios recibos con estados distintos conservan sus acciones independientes.
- Los importes positivos o negativos devueltos por UXXI se muestran sin ocultar
  el recibo; la condición de pago sigue dependiendo de que consten fecha e
  importe cobrados.
- La imposibilidad de identificar el medio de pago no cambia el estado del
  recibo ni oculta los demás datos.
- Un error de UXXI sustituye el resultado del bloque por el mensaje funcional,
  ofrece la acción `Reintentar` y no bloquea el resto de la ficha.
- Un error al generar una carta no modifica el estado del recibo ni impide
  consultar o descargar las cartas de otros recibos.
- Los recibos que UXXI considere anulados, invalidados o no válidos no se
  muestran ni se utilizan para determinar el estado de pago.
- Varios recibos válidos se muestran por fecha de emisión descendente.

## Requisitos

### Requisitos funcionales

- **RF-001**: El sistema DEBE ocultar completamente el bloque de pago y omitir
  la consulta de recibos para solicitudes en estado Borrador, Pendiente o
  Rechazada.
- **RF-002**: Para una solicitud en un estado consultable, el sistema DEBE
  mostrar el bloque de pago con un indicador de carga mientras recupera la
  información.
- **RF-003**: La recuperación DEBE realizarse sin recargar la página ni impedir
  la consulta del resto de la Ficha administrativa.
- **RF-004**: Si no existe ningún recibo aplicable, el sistema DEBE mostrar
  `Recibo no emitido` y su mensaje funcional.
- **RF-005**: Si existe un recibo pero falta su fecha de cobro, su importe
  cobrado o ambos, el sistema DEBE clasificarlo como `Pendiente de pago`.
- **RF-006**: El sistema DEBE clasificar un recibo como `Pagada` únicamente
  cuando estén informados simultáneamente la fecha y el importe cobrados.
- **RF-007**: Si existen varios recibos aplicables, el sistema DEBE mostrarlos
  todos, cada uno exactamente una vez y con estado independiente.
- **RF-008**: El sistema NO DEBE calcular ni mostrar un estado global para un
  conjunto de varios recibos.
- **RF-009**: Un recibo pendiente DEBE mostrar referencia, fecha de emisión,
  importe y medio de pago cuando pueda identificarse.
- **RF-010**: Un recibo pagado DEBE mostrar referencia, fecha de emisión,
  importe, importe cobrado, fecha de cobro y medio de pago cuando pueda
  identificarse.
- **RF-011**: Cuando sea identificable, el medio de pago DEBE distinguir entre
  tarjeta y transferencia bancaria.
- **RF-012**: Cada recibo pagado DEBE mostrar junto a él un botón para descargar
  su carta de confirmación de matrícula.
- **RF-013**: Un recibo no pagado NO DEBE ofrecer la descarga de la carta,
  independientemente del estado de los demás recibos.
- **RF-014**: La carta DEBE generarse y entregarse como un archivo PDF vinculado
  al recibo pagado seleccionado.
- **RF-015**: La carta DEBE incluir la identificación del alumno, la solicitud y
  el curso; una declaración de matrícula confirmada; la referencia, el importe
  y el importe cobrado del recibo; la fecha y el medio de pago cuando esté
  disponible; y la fecha de emisión de la carta.
- **RF-016**: Si la consulta a UXXI falla, el sistema DEBE mostrar el mensaje
  funcional definido sin impedir el uso del resto de la ficha.
- **RF-017**: Si la carta no puede generarse, el sistema DEBE mostrar el mensaje
  funcional definido sin cambiar el estado del recibo ni afectar a los demás
  resultados.
- **RF-018**: El sistema DEBE excluir de los resultados los recibos que UXXI
  considere anulados, invalidados o no válidos.
- **RF-019**: Cuando existan varios recibos válidos, el sistema DEBE mostrarlos
  por fecha de emisión descendente.
- **RF-020**: Tras un error de consulta, el bloque DEBE ofrecer un botón
  `Reintentar` que repita la consulta de forma asíncrona, muestre de nuevo el
  indicador de carga y presente el nuevo resultado sin recargar la página.

### Requisitos no funcionales

- **RNF-001**: Los cambios de carga, resultado y error del bloque DEBEN ser
  observables sin una recarga completa de la página.
- **RNF-002**: El PDF descargado DEBE abrirse como un documento legible y mostrar
  íntegramente el contenido funcional exigido, sin textos ni datos cortados.

## Reglas y validaciones

- **RN-001**: UXXI es la fuente de verdad para la emisión del recibo y su cobro.
- **RN-002**: La mera existencia de un recibo no acredita que esté pagado.
- **RN-003**: El medio de pago tampoco acredita por sí solo el cobro.
- **RN-004**: Fecha de cobro e importe cobrado son condiciones conjuntas e
  indispensables para el estado Pagada.
- **RN-005**: Cada recibo se evalúa de forma independiente.
- **RN-006**: La ausencia de recibos representa Recibo no emitido, no una deuda
  pendiente.
- **RN-007**: La descarga de una carta queda vinculada exclusivamente al recibo
  pagado desde el que se solicita.
- **RN-008**: La falta de un medio de pago identificable no impide determinar el
  estado a partir de los datos de cobro.
- **RN-009**: Los resultados devueltos como aplicables no se descartan en función
  del signo de su importe.
- **RN-010**: Un recibo solo es aplicable cuando UXXI lo considera válido; si
  todos los resultados están anulados, invalidados o no son válidos, el estado
  funcional es Recibo no emitido.
- **RN-011**: La fecha de emisión determina el orden de presentación, desde la
  más reciente hasta la más antigua.
- **VAL-001**: Si falta la fecha de cobro, el recibo debe permanecer Pendiente de
  pago aunque exista importe cobrado.
- **VAL-002**: Si falta el importe cobrado, el recibo debe permanecer Pendiente
  de pago aunque exista fecha de cobro.
- **VAL-003**: Una solicitud en Borrador, Pendiente o Rechazada nunca inicia la
  consulta ni presenta el bloque de pago.

## Contratos

- **Entrada**: solicitud visible en la Ficha administrativa, su alumno y curso
  académico, junto con los recibos que UXXI considere aplicables.
- **Salida**: bloque oculto para estados excluidos o bloque con carga, recibos,
  estados, datos, acciones y mensajes correspondientes; cuando se solicita
  correctamente, carta de confirmación en PDF.
- **Errores observables**: mensaje de imposibilidad temporal de consulta o
  mensaje de imposibilidad de generación de la carta, sin inutilizar el resto
  de la ficha.
- **Compatibilidad**: la iniciativa no cambia los estados ni los flujos vigentes
  de solicitudes, presupuestos, recibos o matrículas.

## Entidades y datos

- **Solicitud**: preinscripción cuya ficha determina el alumno, curso académico
  y estado que habilita o excluye la consulta.
- **Recibo de matrícula**: resultado aplicable identificado por su referencia,
  fecha de emisión, importe y medio de pago cuando esté disponible.
- **Cobro**: información compuesta por fecha e importe cobrado que determina si
  el recibo está pagado.
- **Carta de confirmación de matrícula**: PDF asociado a un recibo pagado que
  identifica alumno, solicitud, curso y pago y declara confirmada la matrícula.
- **Impacto Oracle**: no se modifica la información de UXXI; esta iniciativa
  únicamente consulta los datos existentes.

## Criterios de éxito

- **CE-001**: En el 100 % de los casos de aceptación, las solicitudes en
  Borrador, Pendiente o Rechazada no muestran el bloque ni inician la consulta.
- **CE-002**: Los tres estados funcionales se asignan correctamente en todos los
  casos de ausencia, cobro parcial y cobro completo definidos.
- **CE-003**: El 100 % de los recibos aplicables se muestra exactamente una vez y
  conserva su estado individual, incluso cuando existen varios resultados.
- **CE-004**: Ningún recibo se presenta como Pagada si falta la fecha o el
  importe cobrado.
- **CE-005**: El botón de descarga aparece en todos los recibos pagados y en
  ninguno de los recibos pendientes.
- **CE-006**: Cada PDF generado identifica el recibo seleccionado y contiene el
  100 % de los datos funcionales obligatorios disponibles.
- **CE-007**: En los escenarios de error, el mensaje correspondiente resulta
  visible y el resto de la Ficha administrativa continúa utilizable.
- **CE-008**: Después de cada error de consulta, el usuario puede iniciar un
  nuevo intento desde el bloque sin recargar la Ficha administrativa.

## Riesgos

- UXXI puede devolver varios recibos, importes negativos o movimientos con
  información parcial; todos deben conservarse y evaluarse conforme a las
  mismas reglas confirmadas.
- La falta de un modelo visual de la carta limita esta iniciativa a exigir su
  contenido funcional mínimo y legibilidad, sin fijar una composición gráfica.
- Una indisponibilidad temporal de UXXI puede impedir conocer el estado actual;
  debe distinguirse de la ausencia real de recibos.

## Supuestos

- Los estados Borrador, Pendiente y Rechazada son los únicos estados excluidos
  de la consulta dentro del alcance de esta iniciativa.
- UXXI permite recuperar los recibos aplicables a partir de la información de la
  solicitud, el alumno y el curso académico.
- Los valores concretos observados en las capturas son ejemplos y no datos fijos
  de la funcionalidad.
- El medio de pago se muestra únicamente cuando puede identificarse con la
  información recibida.

## Dependencias

- Disponibilidad de UXXI y de su información de recibos y cobros.
- Estados vigentes de la solicitud en Preinsext.
- Datos funcionales del alumno, solicitud y curso necesarios para componer la
  carta.
- Referencias visuales incluidas en
  `support/prompts/009-consultar-recibo-solicitud/` como evidencia funcional de
  los datos disponibles.

## Decisiones pendientes

- NINGUNA.
