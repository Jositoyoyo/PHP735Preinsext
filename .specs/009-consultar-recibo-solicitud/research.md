# Investigación: consulta del recibo de una solicitud

## 1. Fuente y criterio de consulta

**Decisión**: consultar `uimpadm.vprext_uxxi_recibos` mediante el adaptador
Oracle existente, usando año académico, código de curso y documento del alumno
obtenidos de la solicitud recuperada por su identificador.

**Justificación**: la vista y esos criterios vienen fijados por la iniciativa;
`SolicitudDetailReadModel` ya expone los tres valores y el patrón
`OracleDatabase` garantiza parámetros enlazados.

**Alternativas consideradas**:

- Consultar desde el navegador: descartado porque expondría la integración y
  las reglas de negocio.
- Enviar año, curso y documento desde el cliente: descartado porque podrían
  manipularse; solo se acepta el identificador de solicitud.
- Crear una copia local de recibos: descartado porque UXXI es la fuente de
  verdad y la spec exige consulta actualizada.

## 2. Identificación de estados consultables

**Decisión**: centralizar una política de elegibilidad basada en los códigos
estables `B` (Borrador), `P` (Pendiente) y `D` (Denegada, estado de rechazo del
catálogo). No se compararán nombres traducidos.

**Justificación**: T003 consultó `uimpadm.vprext_estados_pref` en solo lectura y
verificó el catálogo completo: `A`, `B`, `C`, `D`, `E`, `F` y `P`. Por tanto, el
valor provisional `PEN` no debe utilizarse y el rechazo funcional se representa
con el estado catalogado como Denegada (`D`).

**Alternativas consideradas**:

- Comparar `getEstado()` con textos españoles: descartado por localización y
  cambios de catálogo.
- Ocultar el bloque solo con Twig: descartado porque una ruta manipulada podría
  consultar UXXI en un estado excluido.
- Consultar en todos los estados y ocultar después: descartado por RF-001.

## 3. Validez de un recibo UXXI

**Decisión**: mapear `FLGINV` como señal explícita de invalidación y considerar
válido únicamente `FLGINV = 'N'`. Excluir `FLGINV = 'S'`; cualquier valor nulo o
desconocido produce un fallo estructural controlado. `flgastblq`, el signo del
importe, devoluciones y errores en línea no se usan como sustituto de la validez.

**Justificación**: T003 verificó en `ALL_TAB_COLUMNS` la presencia de `FLGINV` y
`DATINV`. En la lectura agregada, los 22.357 registros con `FLGINV = 'S'` tenían
`DATINV`, mientras los 236.386 registros con `FLGINV = 'N'` constituían la rama
no invalidada. La señal es independiente de `FLGASTBLQ`, como exigía la evidencia
funcional.

**Alternativas consideradas**:

- Usar `flgastblq`: descartado por contradicción con la evidencia visual.
- Considerar inválidos los importes negativos: descartado por RN-009.
- Mostrar todo y marcar anulados en JavaScript: descartado porque la spec exige
  excluirlos y la regla debe proteger también la descarga.

## 4. Modelo de recibo y precisión monetaria

**Decisión**: representar importes como cadenas decimales normalizadas y fechas
como objetos inmutables; derivar `PAGADA` solo con fecha e importe cobrados no
nulos.

**Justificación**: evita errores binarios de `float`, conserva importes negativos
y permite distinguir `null` de `0.00`. La regla de pago queda en el modelo y no
se duplica entre controlador, Twig y JavaScript.

**Alternativas consideradas**:

- Usar `float`: descartado por precisión monetaria.
- Considerar pagado por bandera o medio de pago: descartado por la spec.
- Calcular el estado únicamente en JavaScript: descartado porque no protegería
  la generación de la carta.

## 5. Medio de pago

**Decisión**: normalizar a `TARJETA` únicamente cuando exista
`AUTORIZACION4B` u `OPERACION4B`, señales inequívocas del procesador de tarjeta.
La vista no ofrece una señal inequívoca de transferencia: `TIPCOB`, `TIPPAG` y
`COMBAN` aparecen sin comentarios de catálogo y no se interpretarán. En esos
casos se devolverá `null`, incluida cualquier posible transferencia no
identificable con seguridad.

**Justificación**: la spec permite omitir el medio cuando UXXI no lo identifica.
Las capturas evidencian RedSys y transferencia, pero los nombres de columnas no
deben interpretarse sin verificar su semántica.

**Alternativas consideradas**:

- Inferir tarjeta por recibo pagado: descartado porque el cobro no identifica el
  canal.
- Exponer banderas UXXI al cliente: descartado porque filtraría detalles internos.
- Añadir un estado `OTRO`: descartado porque no fue aprobado funcionalmente.

## 6. Contrato asíncrono

**Decisión**: crear una ruta JSON de solo lectura por solicitud. La respuesta
contendrá únicamente valores de presentación, estado canónico y URL de carta
para recibos pagados; la lista vacía representa Recibo no emitido.

**Justificación**: replica el patrón local de historial, mantiene JavaScript
simple y permite probar carga, vacío, datos, error y reintento de forma aislada.

**Alternativas consideradas**:

- Renderizar HTML en la respuesta: descartado porque mezcla contrato y
  presentación y complica pruebas de estados.
- Incluir recibos en la carga inicial: descartado porque incumple la consulta
  asíncrona.
- Reintento automático: descartado por la aclaración que exige acción manual.

## 7. Generación y descarga de la carta

**Decisión**: generar la carta bajo demanda con renderer Twig y generador Dompdf
específicos, reutilizando `GeneratedDocument`. La descarga reconsultará la
solicitud y el recibo y comprobará validez y pago antes de generar.

**Justificación**: satisface el contenido mínimo sin persistencia innecesaria,
evita acoplarse al modelo de presupuesto y cierra la ventana entre una consulta
antigua y la descarga.

**Alternativas consideradas**:

- Persistir cada carta: descartado porque no lo exige la spec y añadiría
  transacciones, almacenamiento y retención.
- Reutilizar interfaces de presupuesto: descartado por su contrato específico.
- Confiar en el estado enviado por JavaScript: descartado por seguridad e
  integridad funcional.

## 8. Descarga controlada desde la ficha

**Decisión**: descargar el PDF mediante `fetch` y `Blob`, creando temporalmente
un enlace local. Los fallos se mostrarán junto al recibo sin abandonar la ficha.

**Justificación**: una navegación directa no permitiría cumplir de forma fiable
el mensaje funcional de error dentro de la Ficha administrativa.

**Alternativas consideradas**:

- Enlace convencional: descartado porque un error sustituiría la ficha por una
  respuesta de error.
- Generar el PDF en el navegador: descartado por duplicación de reglas y falta
  de plantilla institucional controlada.
- Abrir una ventana nueva: descartado porque no resuelve el error localizado y
  puede ser bloqueada por el navegador.

## 9. Orden e identidad

**Decisión**: ordenar por fecha de emisión descendente y usar referencia
descendente como desempate estable. La referencia identifica el recibo dentro de
los resultados válidos de la solicitud.

**Justificación**: aplica la aclaración aprobada y evita que resultados con igual
fecha cambien de posición entre consultas. La descarga siempre vuelve a acotar
la referencia por la solicitud.

**Alternativas consideradas**:

- Conservar el orden Oracle: descartado porque no está garantizado sin orden
  explícito.
- Usar solo la referencia como orden: descartado porque no prioriza la emisión
  más reciente.
- Usar el índice de la lista en la URL: descartado porque no es una identidad
  estable.

## 10. Estrategia de pruebas y operación

**Decisión**: puerta ordinaria con lint PHP, unitarias y Jest focalizado; smoke
manual con datos UXXI. No se añade integración Oracle real a la ejecución
ordinaria ni se invoca `quality:check` durante implementación normal.

**Justificación**: sigue el prompt de planificación y la constitución. La
semántica ambiental de la vista se verifica con lectura controlada, mientras SQL,
mapeo y reglas se cubren con dobles deterministas.

**Alternativas consideradas**:

- Depender solo de un smoke UXXI: descartado por falta de repetibilidad.
- Ejecutar toda la puerta de promoción en cada tarea: descartado por alcance y
  coste; se reserva para promoción/producción.
- Omitir pruebas JavaScript: descartado porque carga, reintento y descarga son
  comportamientos esenciales.

## Resultado

No quedan aclaraciones funcionales, decisiones de diseño ni verificaciones
ambientales bloqueantes. T003 confirmó por consultas de solo lectura los códigos
`B`, `P` y `D`, la señal explícita `FLGINV` y la identificación conservadora de
tarjeta mediante 4B. La transferencia permanece `null` porque la vista no ofrece
una señal inequívoca documentada; esto respeta la regla funcional de mostrar el
medio únicamente cuando pueda identificarse.
