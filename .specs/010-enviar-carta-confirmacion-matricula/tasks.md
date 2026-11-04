# Tareas: envío de carta de confirmación de matrícula

- [X] T001 Definir especificación, plan y criterios de aceptación.
- [X] T002 Crear puertos y adaptadores para almacenamiento, renderizado y envío.
- [X] T003 Implementar el caso de uso que valida, genera, almacena y envía.
- [X] T004 Configurar el almacenamiento privado y los servicios.
- [X] T005 Añadir POST protegido por CSRF y actualizar el formulario.
- [X] T006 Añadir textos bilingües y plantilla de correo.
- [X] T007 Añadir pruebas unitarias focalizadas.
- [X] T008 Ejecutar validaciones focalizadas y registrar sus resultados.

## Evidencia de validación

- `vendor/bin/parallel-lint` sobre 11 archivos PHP nuevos o modificados: PASS
  con PHP 7.4.33.
- PHPUnit focalizado: PASS, 10 pruebas y 34 aserciones para caso de uso,
  almacenamiento, renderer, controlador y ruta.
- Regresión adicional: `GenerateCartaConfirmacionMatriculaUseCaseTest` mantiene
  un fallo preexistente en su fixture; el valor `Santander` no cumple el filtro
  vigente de centro, que busca el código `2`. No se ha modificado ese flujo.
