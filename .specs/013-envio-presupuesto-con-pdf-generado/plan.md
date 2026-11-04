# Plan

- Resolver el detalle de solicitud y construir los datos PDF antes del envío.
- Generar y almacenar el documento, registrar su referencia y usarla como
  adjunto del mailer.
- Conservar el documento ante fallos de transporte y traducir los fallos de
  generación/almacenamiento a resultados controlados.
- Mantener los estados e idempotencia existentes.
