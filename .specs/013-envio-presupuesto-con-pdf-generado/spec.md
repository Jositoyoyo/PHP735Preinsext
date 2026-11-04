# Envío de presupuesto con PDF generado

Cada intento de envío nuevo debe generar el PDF del presupuesto emitido,
almacenarlo en el almacenamiento privado, registrar sus metadatos y adjuntarlo
al correo del alumno. Una clave de idempotencia ya procesada no vuelve a
generar ni enviar el documento.
