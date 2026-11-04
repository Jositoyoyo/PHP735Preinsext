# Emisión de presupuestos sin generar PDF

## Objetivo

La emisión de un presupuesto debe cambiar únicamente su estado y persistir el
agregado. La creación del documento PDF queda fuera de este caso de uso.

## Requisitos

- Mantener bloqueo, numeración, validaciones del agregado y control de versión.
- Guardar el presupuesto dentro de la transacción existente.
- No consultar el detalle de solicitud ni invocar generador, almacenamiento o
  repositorio de documentos.
- Los flujos que necesiten un PDF deberán generarlo mediante otro caso de uso.
