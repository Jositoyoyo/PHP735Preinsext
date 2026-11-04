# Plan de implementación

- Reducir `IssuePresupuestoUseCase` a repositorio de presupuestos y gestor de
  transacciones.
- Conservar la numeración, `Presupuesto::issue()`, el guardado y la traducción
  de excepciones a `Result`.
- Actualizar las pruebas unitarias para demostrar que la emisión no depende del
  detalle de solicitud ni crea documentos.
- Mantener sin cambios los casos de uso específicos de PDF y de envío; el envío
  devolverá `document_not_found` si no existe un documento generado por otro
  flujo.
