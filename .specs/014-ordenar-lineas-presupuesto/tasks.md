# Tareas: ordenar líneas de presupuesto

## Presentación

- [X] Añadir el asa accesible a las filas persistidas y nuevas en
  `app/backoffice/Presentation/Views/pages/presupuesto/detail/draft/_draft_lines.html.twig`.
- [X] Añadir las traducciones del control en
  `app/backoffice/Presentation/Translations/messages.es.yaml` y
  `app/backoffice/Presentation/Translations/messages.en.yaml`.
- [X] Añadir estilos del asa, arrastre y destino en
  `app/backoffice/wwwroot/css/app.css`.

## Interacción

- [X] Implementar reordenación con Pointer Events, flechas de teclado,
  renumeración, foco y exclusión de filas ocultas en
  `app/backoffice/wwwroot/js/pages/presupuestos/detail/draftLines.js`.
- [X] Añadir regresiones de interacción en
  `app/backoffice/wwwroot/tests/tests/presupuestoDraftLinesTest.js`.

## Persistencia y vistas

- [X] Añadir regresión del orden recibido y la renumeración en
  `app/tests/Backoffice/Unit/Application/Presupuesto/UpdateDraftPresupuestoUseCaseTest.php`.
- [X] Verificar el asa accesible y la sintaxis Twig en
  `app/tests/Backoffice/Integration/Presentation/Views/PresupuestoLifecycleViewsTest.php`.

## Registro y validación

- [X] Ejecutar las pruebas específicas JavaScript y PHP afectadas.
- [X] Registrar el cambio y las limitaciones de la suite completa en
  `.control/changelog/2026-09-18.md`.
