# Especificación: presentación del PDF de presupuestos

**Feature**: `007-modificar-pdf-presupuestos`  
**Creada**: 2026-08-06  
**Estado**: En implementación
**Entrada**: "Actualizar la presentación visible del PDF de presupuestos conforme a la referencia `support/prompts/007-modificar-pdf-presupuestos/007-01.png`."

## Trazabilidad de estado

- 2026-08-06 Creación en estado Borrador mediante `speckit.specify`.
- 2026-08-06 Borrador -> Aprobada - Aprobación humana explícita después de
  resolver las incidencias de análisis y validar los artefactos de la feature.
- 2026-08-06 Aprobada -> En implementación - Transición automática previa a
  `/speckit.implement`.

## Objetivo

Actualizar la presentación del documento generado al validar un presupuesto
para que reproduzca la composición, jerarquía visual y contenidos de la
referencia aprobada, mantenga completo el desglose económico y resulte legible
tanto en presupuestos de una página como en documentos más extensos.

## Contexto y alcance

Cuando un presupuesto se da por válido, el Backoffice genera un PDF con sus
detalles para enviarlo al solicitante. La presentación visible de ese documento
debe sustituirse por la mostrada en la referencia de esta iniciativa.

### Incluido

- Actualizar la composición visible del PDF de presupuestos validados.
- Presentar el encabezado institucional, destinatario, identificación del
  documento, fecha, introducción, desglose económico, forma de pago y despedida
  conforme a la referencia.
- Agrupar las líneas en secciones diferenciadas por concepto presupuestario.
- Mostrar los subtotales de las secciones y el total general.
- Adaptar la composición a varias páginas cuando el contenido lo requiera.

### Fuera de alcance

- Modificar la creación, edición, cálculo, validación, emisión, revisión, envío
  o historial de los presupuestos, salvo los fallos controlados de emisión
  cuando no estén disponibles los datos de la solicitud necesarios para
  componer el documento o una línea contenga un código de concepto no nulo
  desconocido.
- Cambiar los datos, importes o clasificaciones presupuestarias existentes.
- Modificar el catálogo, importación o mantenimiento de tasas.
- Rediseñar documentos distintos del PDF de presupuestos.
- Definir decisiones internas de implementación, que corresponden a la fase de
  planificación.

## Clarifications

### Session 2026-08-06

- Q: ¿Qué columnas deben mostrar las secciones «Día extra» y «Otro»? → A: Día
  extra muestra «Concepto», «Fechas» e «Importe»; Otro muestra «Concepto» e
  «Importe».
- Q: ¿Qué debe ocurrir si no puede recuperarse la solicitud asociada necesaria
  para obtener datos como los postales? → A: Los datos se obtienen de la
  solicitud asociada y, si no está disponible, la emisión falla de forma
  controlada sin almacenar el PDF ni dejar cambios parciales.
- Q: ¿Cómo se presenta una línea histórica cuyo concepto presupuestario es
  nulo? → A: Se muestra una sola vez en la sección Otro únicamente como
  adaptación visual, sin persistir ni inferir una clasificación nueva.
- Q: ¿Qué debe ocurrir si una línea contiene un código de concepto no nulo pero
  no reconocido? → A: La emisión falla de forma controlada sin almacenar el
  PDF, reclasificar la línea ni dejar cambios parciales.
- Q: ¿Qué fechas debe mostrar la sección Día extra y de dónde proceden? → A:
  Muestra las fechas de alojamiento conservadas en el presupuesto y, si esa
  instantánea es nula, utiliza las fechas de alojamiento de la solicitud
  asociada.

## Actores

- **Personal de Backoffice**: valida el presupuesto y obtiene el documento que
  se enviará al solicitante.
- **Solicitante**: recibe un documento institucional legible con el desglose
  completo de su presupuesto.
- **Sistema**: genera el PDF a partir del presupuesto validado y de la
  información funcional asociada.

## Historias de usuario

### HU1 - Recibir el presupuesto con la presentación institucional (P1)

Como solicitante, quiero recibir el presupuesto con la composición de la
referencia aprobada, para identificar con claridad la reserva, sus importes y
la forma de pago.

**Prueba independiente**: generar el PDF de un presupuesto válido con líneas de
Matrícula y Alojamiento y comprobar visualmente que contiene, en el mismo orden
y jerarquía que la referencia, el encabezado, destinatario, identificación,
fecha, introducción, tablas, total, pago y despedida.

**Escenarios de aceptación**:

1. **Dado** un presupuesto válido con líneas de Matrícula y Alojamiento,
   **cuando** se genera su PDF, **entonces** el documento presenta todos los
   bloques visibles de la referencia en su orden y con sus datos
   correspondientes.
2. **Dado** el PDF generado, **cuando** el solicitante revisa el desglose,
   **entonces** puede distinguir las secciones, las líneas, sus importes, los
   subtotales y el total general mediante la jerarquía visual aprobada.
3. **Dado** un presupuesto cuya solicitud asociada no puede recuperarse,
   **cuando** se intenta generar su PDF, **entonces** la emisión termina de
   forma controlada sin almacenar el documento ni dejar cambios parciales.

### HU2 - Consultar todas las categorías presentes (P1)

Como solicitante, quiero que las líneas aparezcan agrupadas por su concepto
presupuestario, para comprender qué parte del total corresponde a cada
categoría.

**Prueba independiente**: generar un presupuesto que contenga Matrícula,
Alojamiento, Día extra y Otro y comprobar que aparecen cuatro secciones
independientes, sin secciones adicionales vacías, y que cada línea figura una
sola vez en su categoría.

**Escenarios de aceptación**:

1. **Dado** un presupuesto con líneas de los cuatro conceptos, **cuando** se
   genera el PDF, **entonces** aparecen secciones independientes de Matrícula,
   Alojamiento, Día extra y Otro.
2. **Dado** un presupuesto que no contiene líneas de un concepto, **cuando** se
   genera el PDF, **entonces** la sección correspondiente no aparece.
3. **Dado** un presupuesto con líneas de varios conceptos, **cuando** se revisan
   las secciones, **entonces** cada línea aparece únicamente bajo su concepto y
   cada sección muestra su subtotal.
4. **Dado** un presupuesto con líneas de Día extra y Otro, **cuando** se genera
   el PDF, **entonces** Día extra muestra las columnas Concepto, Fechas e
   Importe, mientras que Otro muestra Concepto e Importe.
5. **Dado** un presupuesto con una línea histórica cuyo concepto es nulo,
   **cuando** se genera el PDF, **entonces** la línea aparece una sola vez en la
   sección Otro y su clasificación persistida permanece sin cambios.
6. **Dado** un presupuesto con una línea cuyo código de concepto no nulo no es
   reconocido, **cuando** se intenta generar el PDF, **entonces** la emisión
   termina de forma controlada sin almacenar el documento, omitir o reclasificar
   la línea ni dejar cambios parciales.
7. **Dado** un presupuesto con líneas de Día extra, **cuando** se genera el PDF,
   **entonces** sus fechas proceden de la instantánea de alojamiento del
   presupuesto o, si es nula, de la solicitud asociada.

### HU3 - Leer presupuestos de varias páginas (P1)

Como solicitante, quiero que un presupuesto extenso continúe en las páginas
necesarias sin perder legibilidad ni información, para poder revisar el
documento completo.

**Prueba independiente**: generar un presupuesto cuyo contenido no quepa en una
sola página y comprobar que todas las líneas están presentes, que ninguna línea
se divide, que los encabezados de las tablas continuadas se repiten y que los
bloques finales aparecen después de la última sección.

**Escenarios de aceptación**:

1. **Dado** un presupuesto cuyo contenido excede una página, **cuando** se
   genera el PDF, **entonces** el contenido continúa en páginas adicionales sin
   omitir ni truncar líneas.
2. **Dada** una tabla que continúa en otra página, **cuando** comienza la nueva
   página, **entonces** se repiten sus encabezados antes de las líneas
   continuadas.
3. **Dada** una línea situada junto al final de una página, **cuando** no cabe
   completa, **entonces** se traslada íntegramente a la página siguiente.
4. **Dado** un documento de varias páginas, **cuando** finaliza la última
   sección económica, **entonces** se muestran después el total general, la
   forma de pago y la despedida, una sola vez.

## Flujos alternativos y casos límite

- Un presupuesto con un único concepto muestra solo esa sección y conserva el
  resto de los bloques del documento.
- Un concepto sin líneas no produce un título, una tabla ni un subtotal vacío.
- Un presupuesto con los cuatro conceptos presenta cuatro secciones
  independientes.
- Una sección con numerosas líneas continúa en otra página y repite los
  encabezados de su tabla.
- Una línea o descripción extensa permanece completa y legible, sin invadir
  otras celdas ni quedar cortada.
- Un salto de página entre dos secciones conserva la separación visual entre
  ambas.
- El crecimiento del desglose no desplaza los bloques de total, pago o
  despedida por delante de líneas pendientes.
- Si no puede recuperarse la solicitud asociada, no se genera un PDF incompleto
  ni se conservan cambios parciales de la emisión.
- Una línea histórica sin concepto se conserva íntegra y aparece una sola vez
  en Otro sin modificar los datos almacenados.
- Un código de concepto no nulo desconocido no se convierte en Otro ni permite
  generar un documento que omita la línea.

## Requisitos

### Requisitos funcionales

- **RF-001**: El PDF DEBE reproducir el encabezado institucional visible en la
  referencia, incluidos la identificación gráfica de la institución y el bloque
  de identidad del documento.
- **RF-002**: El PDF DEBE mostrar el destinatario y su información postal en un
  bloque diferenciado conforme a la referencia.
- **RF-003**: El PDF DEBE mostrar el título de confirmación, la identificación
  del curso o reserva y la fecha correspondiente.
- **RF-004**: El PDF DEBE mostrar el saludo y el texto introductorio antes del
  desglose económico.
- **RF-005**: El desglose DEBE organizar las líneas en secciones independientes
  para Matrícula, Alojamiento, Día extra y Otro cuando existan líneas de esos
  conceptos.
- **RF-006**: El PDF NO DEBE mostrar una sección correspondiente a un concepto
  que no contenga líneas.
- **RF-007**: Cada sección DEBE mostrar todas sus líneas en una tabla con títulos,
  encabezados, datos e importes legibles, siguiendo el tratamiento visual de
  las tablas de la referencia.
- **RF-007A**: La sección Día extra DEBE mostrar las columnas Concepto, Fechas e
  Importe; sus fechas DEBEN proceder de la instantánea de alojamiento del
  presupuesto o, si es nula, de la solicitud asociada. La sección Otro DEBE
  mostrar las columnas Concepto e Importe.
- **RF-008**: Cada línea DEBE aparecer exactamente una vez y dentro de la
  sección correspondiente a su concepto presupuestario.
- **RF-009**: Cada sección DEBE mostrar un subtotal calculado conforme a los
  importes vigentes del presupuesto.
- **RF-010**: El PDF DEBE mostrar un total general después de la última sección
  y distinguirlo visualmente de las líneas y subtotales.
- **RF-011**: Después del total general, el PDF DEBE mostrar la forma de pago y
  los datos bancarios previstos en la referencia.
- **RF-012**: El documento DEBE finalizar con las indicaciones posteriores al
  pago y la despedida institucional mostradas en la referencia.
- **RF-013**: Cuando el contenido no quepa legiblemente en una página, el PDF
  DEBE continuar en tantas páginas como sean necesarias sin omitir información.
- **RF-014**: Una línea NO DEBE dividirse entre páginas y los encabezados de una
  tabla DEBEN repetirse cuando la tabla continúe en una página nueva.
- **RF-015**: El total general, la forma de pago y la despedida DEBEN aparecer
  después de todas las secciones y una sola vez en el documento.
- **RF-016**: La composición DEBE conservar la jerarquía, orden, alineación,
  bordes, espaciado y tratamiento cromático institucional observables en la
  referencia.
- **RF-017**: El PDF DEBE obtener de la solicitud asociada los datos funcionales
  necesarios que no conserva el presupuesto, incluida la información postal;
  si la solicitud no está disponible, la emisión DEBE fallar de forma
  controlada sin almacenar el documento ni dejar cambios parciales.
- **RF-018**: Una línea histórica cuyo concepto sea nulo DEBE aparecer una sola
  vez en la sección Otro como adaptación visual, sin modificar ni inferir su
  clasificación persistida.
- **RF-019**: Si una línea contiene un código de concepto no nulo desconocido,
  la emisión DEBE fallar de forma controlada sin almacenar el PDF, omitir o
  reclasificar la línea ni dejar cambios parciales.

### Requisitos no funcionales

- **RNF-001**: Todo texto, cifra, logotipo, borde y fondo DEBE renderizarse sin
  recortes, solapamientos, glifos ilegibles ni pérdida de contraste.
- **RNF-002**: La presentación DEBE poder verificarse mediante comparación
  visual con la referencia y revisión de casos de una y varias páginas.

### Lista de comprobación visual

La revisión visual DEBE verificar objetivamente:

- la presencia y el orden de todos los bloques definidos en esta
  especificación;
- la posición relativa de los dos elementos de la identidad gráfica
  institucional;
- la diferenciación jerárquica de títulos, cabeceras de tabla, líneas,
  subtotales y total general;
- la alineación consistente de textos, fechas e importes;
- la conservación de márgenes y separación visual entre bloques;
- la presencia reconocible de los colores institucionales de la referencia;
- la ausencia de recortes, solapamientos, pérdida de contraste o contenido
  ilegible;
- la continuidad, repetición de cabeceras y saltos correctos en todas las
  páginas del documento.

## Reglas y validaciones

- **RN-001**: El concepto presupuestario de cada línea determina la sección en
  la que se presenta.
- **RN-002**: Cuando existan varias categorías, sus secciones se muestran en el
  orden Matrícula, Alojamiento, Día extra y Otro.
- **RN-003**: El subtotal de una sección representa exclusivamente las líneas
  incluidas en esa sección.
- **RN-004**: El total general representa el total vigente del presupuesto y no
  introduce ningún cálculo nuevo.
- **RN-005**: El uso de páginas adicionales nunca autoriza a resumir, truncar u
  omitir líneas.
- **RN-006**: Los encabezados repetidos en páginas adicionales sirven únicamente
  para mantener el contexto de lectura y no duplican líneas ni importes.
- **RN-007**: Esta iniciativa no añade validaciones al presupuesto ni altera las
  condiciones vigentes para generar su PDF, salvo la disponibilidad de los
  datos de solicitud exigida por RF-017 y el rechazo de códigos de concepto no
  nulos desconocidos exigido por RF-019.
- **RN-008**: La ausencia de la solicitud asociada impide generar el PDF y no
  puede dejar persistencia, documento almacenado ni archivo parcial.
- **RN-009**: La asignación visual de una línea histórica sin concepto a Otro
  solo afecta a la proyección del PDF y no modifica el presupuesto.
- **RN-010**: Un código de concepto no nulo desconocido constituye un error y
  nunca se convierte implícitamente en Otro.
- **RN-011**: La solicitud asociada solo actúa como respaldo para las fechas de
  Día extra cuando el presupuesto no conserva la instantánea de alojamiento.

## Contratos

- **Entrada**: Presupuesto válido y la información funcional ya asociada que se
  utiliza para identificar al destinatario, la reserva, las líneas, los
  importes y la forma de pago.
- **Salida**: PDF completo con la presentación de la referencia, las secciones
  no vacías, todos los importes vigentes y continuidad legible cuando ocupe
  varias páginas.
- **Compatibilidad**: Se conservan sin cambios el momento de generación, los
  datos económicos, los cálculos y el posterior envío del documento. Si faltan
  los datos necesarios de la solicitud, no se produce un documento incompleto.

## Entidades y datos

- **Presupuesto validado**: documento económico que aporta sus líneas,
  subtotales y total vigente.
- **Línea de presupuesto**: elemento que se presenta una vez dentro de la
  sección determinada por su concepto presupuestario.
- **Concepto presupuestario**: clasificación visible con los valores Matrícula,
  Alojamiento, Día extra y Otro.
- **Solicitud y reserva**: aportan los datos funcionales del destinatario, curso
  o reserva y fechas que ya formen parte del documento.
- **Información institucional**: aporta la identidad visual, forma de pago y
  despedida mostradas en la referencia.

## Criterios de éxito

- **CE-001**: En la revisión visual, el PDF generado contiene el 100 % de los
  bloques presentes en la referencia y respeta su orden y jerarquía.
- **CE-002**: En los casos de aceptación, el 100 % de las líneas aparece una sola
  vez y dentro de su concepto presupuestario.
- **CE-003**: Ninguna sección vacía aparece en los casos con uno, varios o los
  cuatro conceptos.
- **CE-004**: Los subtotales y el total general mostrados coinciden con los
  importes vigentes del presupuesto en todos los casos de aceptación.
- **CE-005**: En un documento de varias páginas, ninguna línea queda omitida,
  truncada o dividida y todas las tablas continuadas repiten sus encabezados.
- **CE-006**: El total general, la forma de pago y la despedida aparecen una sola
  vez y después de la última sección en todos los casos de una y varias páginas.
- **CE-007**: La revisión visual no detecta textos, cifras, logotipos, tablas o
  bordes recortados, solapados o ilegibles.

## Riesgos

- Las descripciones o datos extensos pueden aumentar la altura de las líneas;
  la presentación debe conservar cada línea completa y legible.
- La combinación de varias secciones puede extender el documento a más de una
  página; la continuidad debe conservar encabezados y orden de lectura.
- Una reproducción visual incompleta podría mantener todos los datos pero no
  satisfacer la referencia; la validación debe incluir comparación visual.

## Supuestos

- La imagen `support/prompts/007-modificar-pdf-presupuestos/007-01.png` es la
  referencia visual aprobada.
- Los valores concretos de la imagen son ilustrativos y se sustituyen por los
  correspondientes al presupuesto y solicitud que generan cada documento.
- Las especificaciones vigentes de presupuestos y tasas siguen siendo la fuente
  de verdad para líneas, conceptos e importes.
- Las condiciones actuales de validación y generación del presupuesto no
  cambian.

## Dependencias

- Flujo vigente de validación y generación del PDF de presupuestos.
- Datos funcionales existentes del presupuesto, sus líneas y su solicitud.
- Clasificación presupuestaria aprobada en las features de tasas: Matrícula,
  Alojamiento, Día extra y Otro.
- Referencia visual incluida en el prompt de la iniciativa.

## Decisiones pendientes

- NINGUNA.
