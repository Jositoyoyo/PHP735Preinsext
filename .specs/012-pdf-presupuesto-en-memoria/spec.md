# PDF de presupuesto en memoria

El PDF de un presupuesto emitido se genera bajo demanda para su visualización
en el navegador. La operación no lee ni escribe archivos ni crea registros de
documentos persistidos.

Debe existir el presupuesto y el detalle de su solicitud; los errores de
composición se propagan y los fallos del generador se traducen a un resultado
controlado.
