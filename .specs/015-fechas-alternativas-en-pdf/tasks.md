# Tareas: fechas alternativas en el PDF

## Proyección de datos

- [X] Seleccionar las fechas alternativas de matrícula y crear el perfil
  `matricula_alternativa` en
  `app/backoffice/Application/Service/Presupuesto/PresupuestoPdfViewDataFactory.php`.
- [X] Mantener vacía la fecha alternativa ausente y ocultar horas/semanas para
  solicitudes alternativas mediante el perfil de sección.

## Vista PDF

- [X] Verificar el renderizado de `FECHAS`, horas, semanas e importe en
  `app/backoffice/Presentation/Views/pages/presupuesto/pdf/_lines.html.twig`.
- [X] Añadir regresión de columnas y subtotal en
  `app/tests/Backoffice/Integration/Presentation/Views/PresupuestoPdfViewTest.php`.

## Pruebas y documentación

- [X] Añadir pruebas de fechas alternativas completas e incompletas en
  `app/tests/Backoffice/Unit/Application/Presupuesto/PresupuestoPdfViewDataFactoryTest.php`.
- [X] Registrar la feature y sus validaciones en
  `.control/changelog/2026-09-18.md`.
