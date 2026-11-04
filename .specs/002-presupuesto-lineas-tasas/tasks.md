# Tareas: presupuestos inicialmente vacíos

**Entrada**: `spec.md` y `plan.md` de la feature 002.
**Estado**: Implementada.

## Implementación

- [X] T001 Simplificar
  `src/backoffice/Application/UseCase/Presupuesto/CreateDraft/CreateDraftPresupuestoUseCase.php`
  para crear líneas y avisos vacíos, `noches=null` y mantener el guardado
  transaccional.
- [X] T002 Retirar rutas, controlador, caso de uso, vistas y botón de recálculo
  en `src/backoffice/Presentation/Routes/routes.php`,
  `src/backoffice/Presentation/Controller/Presupuesto/`,
  `src/backoffice/Application/UseCase/Presupuesto/` y
  `src/backoffice/Presentation/Views/pages/presupuesto/`.
- [X] T003 Retirar calculador, resultado, puerto/repositorio especializado,
  políticas auxiliares y consulta Oracle huérfana en las capas Application,
  Domain e Infrastructure.
- [X] T004 Limpiar registros de servicios y traducciones exclusivas en
  `src/backoffice/Presentation/Bootstrap/Services/` y
  `src/backoffice/Presentation/Translations/`.
- [X] T005 Conservar y verificar la edición, ajuste y eliminación de líneas
  históricas `TASA`.

## Pruebas

- [X] T006 Actualizar
  `src/tests/Backoffice/Unit/Application/Presupuesto/CreateDraftPresupuestoUseCaseTest.php`
  para creación vacía, transacción, errores, borrador existente y emisión
  bloqueada.
- [X] T007 Actualizar pruebas de rutas, CSRF y edición histórica, y retirar
  pruebas exclusivas de servicios eliminados.
- [X] T008 Añadir pruebas de ausencia del botón y de referencias a servicios
  eliminados en la configuración del contenedor.
- [X] T009 Ejecutar Jest dirigido para la edición dinámica de líneas.
- [X] T015 Corregir el renderizado del campo CSRF completo en los formularios
  de presupuestos e importación de tasas, proteger todas las acciones del ciclo
  de vida y añadir su prueba de regresión.

## Documentación

- [X] T010 Actualizar `spec.md`, `plan.md`, `research.md`, `data-model.md`,
  `contracts/presupuesto-borrador-http.md` y `quickstart.md`.

## Validación y cierre

- [X] T011 Ejecutar PHPUnit dirigido.
- [X] T012 Ejecutar sintaxis PHP, PHPStan y PSR-12.
- [X] T013 Ejecutar búsqueda de referencias huérfanas y `git diff --check`.
- [X] T014 Registrar evidencia, marcar tareas completadas y transicionar la
  feature a `Implementada` solo si no queda trabajo obligatorio pendiente.

## Evidencia de validación

| Fecha | Tarea | Comprobación | Resultado |
|---|---|---|---|
| 2026-07-28 | T001-T008 | PHPUnit dirigido de aplicación, controladores, rutas, contenedor y vista | 16 pruebas y 81 aserciones correctas |
| 2026-07-28 | T009 | Jest `presupuestoDraftLinesTest.js` | 4 pruebas correctas |
| 2026-07-28 | T011 | Casos de creación, edición histórica, CSRF y contratos retirados | Todos los conjuntos dirigidos correctos |
| 2026-07-28 | T012 | `parallel-lint` sobre backoffice y sus pruebas | 412 archivos sin errores de sintaxis |
| 2026-07-28 | T012 | PHPStan nivel 4 sobre archivos productivos modificados | Sin errores |
| 2026-07-28 | T012 | PHPCS PSR-12 dirigido | Sin errores en núcleo y pruebas nuevas; solo avisos de longitud existentes. Las configuraciones legacy mantienen deuda previa de formato y finales de línea, sin reformateo masivo |
| 2026-07-28 | T013 | YAML, búsqueda de referencias y `git diff --check` | Traducciones válidas, sin referencias productivas huérfanas ni errores de whitespace |
| 2026-07-28 | T014 | Revisión de alcance | Sin DDL, migraciones, dependencias ni cambios en el CRUD de tasas |
| 2026-07-28 | T015 | PHPUnit de vistas, controladores CSRF y extensión Twig compartida | Formularios sin HTML anidado; 11 pruebas y 42 aserciones correctas |
