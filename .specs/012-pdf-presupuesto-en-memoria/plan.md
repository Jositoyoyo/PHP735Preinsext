# Plan

- Cambiar `DownloadPresupuestoDocumentUseCase` para resolver presupuesto y
  solicitud, construir `PresupuestoPdfViewData` y generar `GeneratedDocument` en
  memoria.
- Retirar repositorio de documentos y almacenamiento de sus dependencias.
- Mantener la ruta y el controlador GET con respuesta PDF `inline`.
- Cubrir éxito, ausencias, errores de factoría y fallo del generador.
