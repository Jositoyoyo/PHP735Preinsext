---
name: 002-presupuesto-lineas-tasas
description: Especifica la gestión completa de líneas de borrador y su creación desde el repositorio de tasas
agent: speckit.specify
---

# Completar líneas y tasas de los presupuestos

Crea la especificación para la iniciativa `002-presupuesto-lineas-tasas`.

## Instrucción principal

Seguir estrictamente:

- `.specify/memory/constitution.md`
- El flujo obligatorio `speckit.specify -> speckit.plan -> speckit.tasks -> speckit.implement`.
- La arquitectura legacy existente basada en `Domain`, `Application`, `Infrastructure` y `Presentation`.
- La compatibilidad con PHP 7.3/7.4 y Symfony 5.4.

Si existe algún conflicto entre estas instrucciones y la constitución, prevalece la constitución.

## Precondiciones obligatorias (bloqueantes)

Antes de generar cualquier archivo de especificación:

1. Verificar que exista `.specify/memory/constitution.md`.
2. Leer la constitución completa.
3. Verificar que exista la funcionalidad de presupuestos del backoffice.
4. Verificar que esté definida la ruta equivalente a:

   `GET /presupuestos/{id}`

5. Localizar la implementación actual de:
   - Creación del borrador.
   - Consulta del presupuesto.
   - Actualización del borrador.
   - Adición y eliminación de líneas.
   - Cálculo y recálculo.
   - Repositorio de tasas.
   - Persistencia de presupuestos y líneas.
6. Revisar los cambios locales existentes en el repositorio para identificar trabajo en curso. No modificar ni revertir esos cambios durante la fase de especificación.

Si no existe `.specify/memory/constitution.md`:

- Detener el proceso por completo.
- No crear `spec.md`, `plan.md` ni `tasks.md`.
- Mostrar exactamente este error al usuario:

`ERROR: No se encontró .specify/memory/constitution.md. No se puede iniciar una iniciativa SDD sin la constitución del proyecto.`

Si no puede localizarse la funcionalidad existente de presupuestos:

- Detener el proceso por completo.
- No crear `spec.md`, `plan.md` ni `tasks.md`.
- Mostrar exactamente este error al usuario:

`ERROR: No se encontró la funcionalidad existente de presupuestos del backoffice. Es necesario identificar su implementación antes de crear la especificación.`

## Objetivo

Definir el comportamiento completo de la gestión de líneas en los presupuestos en estado `BORRADOR` y garantizar que las líneas automáticas iniciales se creen a partir de las tasas persistidas en el repositorio de tasas.

La iniciativa debe resolver dos necesidades:

1. Completar la adición y eliminación de líneas en la pantalla del borrador.
2. Utilizar las tasas persistidas y aplicables para generar las líneas automáticas del presupuesto.

## Tipo de iniciativa

Feature con corrección funcional sobre un módulo legacy existente.

## Contexto funcional

La pantalla afectada es la consulta del presupuesto:

`backoffice.php/presupuestos/{id}`

Actualmente se observan las siguientes carencias:

- Solo se presenta una fila manual vacía para añadir una línea.
- No existe una acción clara para añadir varias líneas antes de guardar.
- La eliminación de líneas se representa mediante un checkbox.
- La gestión conjunta de altas, modificaciones y eliminaciones está incompleta.
- Un borrador puede mostrarse sin las líneas automáticas que deberían proceder de las tasas existentes.
- Las tasas mantenidas desde el backoffice se almacenan en el repositorio de tasas y pueden tener origen `UXXI` o `MANUAL`.
- No deben crearse importes ficticios ni líneas automáticas con precio `0.00`.

La especificación debe describir el comportamiento esperado sin imponer prematuramente una solución técnica concreta.

## Actores

- Administrador de backoffice que crea y edita presupuestos.
- Responsable que mantiene las tasas.
- Sistema de cálculo de presupuestos.
- Revisor que necesita trazabilidad entre la tasa y la línea generada.

## Requisitos funcionales

### RF-001. Restricción por estado

La edición de líneas solo estará disponible cuando el presupuesto se encuentre en estado `BORRADOR`.

Un presupuesto emitido, anulado o en cualquier otro estado no editable no permitirá añadir, modificar ni eliminar líneas.

### RF-002. Adición de líneas manuales

El administrador podrá añadir una o varias líneas manuales antes de guardar el borrador.

Cada línea manual contendrá como mínimo:

- Tipo.
- Descripción.
- Cantidad.
- Precio unitario.
- Origen `MANUAL`.

### RF-003. Adición de varias líneas

El administrador podrá añadir varias líneas durante una misma edición sin tener que guardar el presupuesto después de cada alta.

Cada línea deberá conservar una identificación de formulario inequívoca para que el servidor pueda procesarla correctamente.

### RF-004. Eliminación de líneas nuevas

Una línea manual añadida durante la edición, pero todavía no persistida, podrá eliminarse antes de guardar.

La línea eliminada no deberá enviarse como una línea válida del presupuesto.

### RF-005. Eliminación de líneas persistidas

El administrador podrá marcar para eliminación una línea ya persistida.

La interfaz deberá presentar una acción de eliminación explícita y comprensible, no un checkbox sin contexto.

Al guardar, la línea deberá eliminarse del borrador y no aparecer después de recargar la pantalla.

### RF-006. Operación combinada

Una misma operación de guardado podrá contener:

- Líneas existentes modificadas.
- Líneas existentes eliminadas.
- Nuevas líneas manuales.
- Líneas sin cambios.

El resultado deberá ser atómico y coherente.

### RF-007. Orden de las líneas

Después de guardar, las líneas conservadas deberán quedar ordenadas consecutivamente, sin posiciones duplicadas ni huecos provocados por las eliminaciones.

### RF-008. Validación de líneas

El sistema validará en el servidor:

- Que el tipo de línea esté permitido.
- Que la descripción sea válida.
- Que la cantidad sea válida y positiva.
- Que el precio unitario tenga un formato e importe válidos.
- Que las líneas identificadas pertenezcan al presupuesto editado.
- Que el presupuesto siga siendo editable.
- Que la versión recibida coincida con la versión vigente.

La validación del servidor será obligatoria aunque exista validación en la interfaz.

### RF-009. Protección CSRF

Todas las operaciones de modificación deberán estar protegidas mediante el mecanismo CSRF existente en la aplicación.

El formulario deberá enviar el token requerido por el controlador.

### RF-010. Concurrencia

La actualización mantendrá el control de concurrencia optimista mediante `rowVersion` o el mecanismo equivalente existente.

Ante un conflicto, no se sobrescribirán cambios realizados por otro usuario.

### RF-011. Líneas automáticas desde tasas

Al crear un borrador, las líneas automáticas deberán generarse a partir de las tasas persistidas en el repositorio de tasas de Preinsext.

La fuente de verdad será la tabla o almacenamiento utilizado por el mantenimiento de tasas, actualmente asociado a `PREXT_TASAS`.

No se utilizarán como fuente directa:

- Valores fijos.
- Importes inventados.
- Una línea manual vacía.
- La consulta externa de UXXI.
- Datos de presentación enviados desde Twig.

UXXI podrá ser el origen de una tasa previamente importada, pero la creación del presupuesto deberá utilizar la tasa ya persistida en Preinsext.

### RF-012. Selección de tasas aplicables

La selección de tasas deberá considerar las reglas de presupuesto existentes y, cuando corresponda:

- Año académico.
- Código de curso.
- Tipo de curso.
- Concepto presupuestario.
- Ámbito de aplicación.
- Tipo de alojamiento.
- Número de semanas.
- Días adicionales.
- Prioridad entre una tasa específica de curso, una tasa de tipo de curso y una tasa general.

### RF-013. Trazabilidad de las líneas automáticas

Cada línea automática creada desde una tasa conservará, cuando estén disponibles:

- Identificador interno de la tasa.
- Identificador UXXI.
- Código relacionado.
- Descripción.
- Importe.
- Origen `TASA`.

La descripción y el precio se copiarán como una instantánea para que cambios posteriores en la tasa no alteren silenciosamente presupuestos ya creados.

### RF-014. Ausencia de tasa

Si no existe una tasa aplicable:

- No se inventará una línea con importe `0.00`.
- No se sustituirá automáticamente por una línea manual vacía.
- Se utilizará el mecanismo de avisos de cálculo existente.
- El administrador recibirá información suficiente para resolver la incidencia.

La especificación deberá determinar si la ausencia total de tasas impide crear el borrador o permite crearlo con avisos, basándose en el comportamiento de dominio existente y manteniendo la opción más compatible.

Si esta decisión no puede deducirse del código y las pruebas, deberá quedar marcada como aclaración pendiente.

### RF-015. Ambigüedad de tasas

Cuando varias tasas tengan la misma prioridad y resulten igualmente aplicables:

- El sistema no elegirá una tasa arbitrariamente.
- Se generará el aviso o error de tasa ambigua establecido por el dominio.
- La situación deberá ser verificable mediante una prueba.

### RF-016. Coherencia entre creación y recálculo

La creación y el recálculo de un borrador utilizarán:

- La misma fuente persistida de tasas.
- Las mismas reglas de selección.
- La misma prioridad de ámbitos.
- La misma trazabilidad.

No podrán producir resultados distintos por consultar repositorios o reglas diferentes.

### RF-017. Ajuste manual de líneas automáticas

Cuando se permita modificar una línea automática procedente de una tasa:

- La línea conservará su referencia y origen.
- Quedará identificada como ajustada manualmente.
- Se exigirá un motivo de ajuste válido.
- El cambio quedará disponible para la trazabilidad posterior.

### RF-018. Totales

Después de añadir, editar o eliminar líneas, se recalcularán correctamente:

- Subtotal.
- Descuentos.
- Total.

Las líneas eliminadas no participarán en el cálculo.

## Requisitos de experiencia de usuario

### RX-001. Acción de alta

La pantalla mostrará una acción visible y comprensible para añadir una línea.

### RX-002. Acción de eliminación

Cada línea editable mostrará una acción visible para eliminarla.

La interfaz deberá diferenciar internamente entre una línea nueva y una línea persistida, aunque el comportamiento sea uniforme para el usuario.

### RX-003. Confirmación

La eliminación de una línea persistida solicitará confirmación antes de quedar marcada para eliminar.

### RX-004. Accesibilidad

Las acciones de añadir y eliminar deberán:

- Poder utilizarse mediante teclado.
- Tener un texto, etiqueta o `aria-label` comprensible.
- No depender exclusivamente del color o de un icono sin descripción.

### RX-005. Estado del formulario

El formulario deberá conservar correctamente el resto de los datos cuando se añada o elimine una línea antes de guardar.

## Requisitos no funcionales

- Mantener compatibilidad con PHP 7.3/7.4.
- Mantener compatibilidad con Symfony 5.4.
- Respetar la arquitectura por capas existente.
- No introducir reglas de negocio en controladores, Twig o repositorios Oracle.
- Utilizar parámetros enlazados en consultas Oracle.
- Escapar correctamente los valores presentados por Twig.
- Mantener las operaciones de persistencia dentro de una transacción cuando corresponda.
- No actualizar dependencias ni framework.
- No realizar cambios cosméticos no relacionados.
- No introducir una librería JavaScript adicional para esta iniciativa.
- Incorporar pruebas de regresión proporcionales al cambio.

## Restricciones de arquitectura

- `Domain` no dependerá de Symfony, Oracle ni Twig.
- `Application` coordinará los casos de uso y las reglas de la operación.
- `Infrastructure` implementará el acceso a Oracle.
- `Presentation` gestionará HTTP, CSRF, sesión y renderizado.
- Los controladores no seleccionarán tasas ni calcularán importes.
- Las plantillas no decidirán qué tasas son aplicables.
- Los repositorios no contendrán reglas de negocio de selección.
- No se consultará directamente Oracle desde un controlador o una plantilla.

## Revisión obligatoria de repositorios de tasas

Durante la fase de planificación se deberá revisar la coexistencia de:

- `TasaRepositoryInterface` y su implementación Oracle.
- `TasaPresupuestoRepositoryInterface` y su implementación Oracle.

El plan deberá determinar cuál es el repositorio canónico para la consulta de tasas aplicables.

Si ambas abstracciones consultan la misma fuente persistida:

- Evitar duplicidad innecesaria.
- Preferir una única fuente de verdad cuando pueda hacerse con un cambio localizado y compatible.
- No realizar una refactorización amplia si no es necesaria para cumplir la iniciativa.

La decisión deberá quedar documentada en `plan.md`, junto con su impacto y compatibilidad.

## Fuera de alcance

- Cambiar el proceso de importación de tasas desde UXXI.
- Rediseñar por completo el mantenimiento de tasas.
- Modificar tasas existentes automáticamente.
- Cambiar la estructura de la base de datos salvo necesidad demostrada y aprobada.
- Actualizar PHP, Symfony, PHPUnit o dependencias.
- Rediseñar las pantallas de emisión, envío, revisión o historial.
- Modificar el contenido visual del PDF salvo que sea imprescindible para reflejar correctamente las líneas.
- Implementar cambios durante la fase `speckit.specify`.

## Escenarios de aceptación mínimos

### Escenario 1. Creación con tasas aplicables

Dada una solicitud admitida con curso y año académico válidos, y tasas aplicables persistidas, cuando se crea el borrador, entonces se generan las líneas automáticas correspondientes con origen `TASA`.

### Escenario 2. Trazabilidad de tasa

Dada una línea automática, cuando se consulta el borrador, entonces la línea conserva el identificador de la tasa, su descripción, importe y origen.

### Escenario 3. Tasa procedente de UXXI

Dada una tasa con origen `UXXI` que ya fue importada al repositorio de tasas, cuando se crea el borrador, entonces se utiliza la tasa persistida y no se realiza una consulta directa a UXXI.

### Escenario 4. Ausencia de tasa

Dada una solicitud sin tasa aplicable, cuando se calcula el borrador, entonces no se crea una línea ficticia con importe `0.00` y se informa mediante el mecanismo establecido.

### Escenario 5. Tasa ambigua

Dadas varias tasas igualmente aplicables, cuando se calcula el borrador, entonces no se selecciona una arbitrariamente y se informa de la ambigüedad.

### Escenario 6. Añadir varias líneas

Dado un presupuesto en borrador, cuando el administrador añade varias líneas manuales y guarda, entonces todas las líneas válidas quedan persistidas.

### Escenario 7. Eliminar una línea nueva

Dada una línea todavía no persistida, cuando el administrador la elimina antes de guardar, entonces no se envía ni se almacena.

### Escenario 8. Eliminar una línea persistida

Dada una línea existente, cuando el administrador confirma su eliminación y guarda, entonces la línea deja de formar parte del presupuesto.

### Escenario 9. Operación combinada

Dado un borrador con líneas existentes, cuando el administrador añade una línea, modifica otra y elimina una tercera en el mismo guardado, entonces todos los cambios se aplican de forma atómica.

### Escenario 10. Conflicto de versión

Dado un borrador modificado por otro usuario, cuando se intenta guardar una versión obsoleta, entonces el sistema rechaza la operación sin sobrescribir los cambios vigentes.

### Escenario 11. Ajuste de línea automática

Dada una línea procedente de una tasa, cuando se modifica su descripción, tipo, cantidad o precio, entonces se exige un motivo y queda registrada como ajustada manualmente.

### Escenario 12. Presupuesto no editable

Dado un presupuesto que no está en estado `BORRADOR`, cuando se intenta modificar sus líneas, entonces la operación es rechazada.

### Escenario 13. CSRF inválido

Dada una petición de actualización con un token CSRF ausente o inválido, cuando llega al servidor, entonces se rechaza sin modificar el presupuesto.

### Escenario 14. Totales posteriores

Dado un borrador editado, cuando se guarda, entonces subtotal, descuentos y total reflejan exclusivamente las líneas resultantes.

## Pruebas que deberá contemplar el plan

La especificación deberá permitir planificar pruebas para:

- Creación desde tasas persistidas.
- Selección por curso y año académico.
- Prioridad de ámbitos.
- Ausencia y ambigüedad de tasas.
- Trazabilidad de líneas automáticas.
- Adición de una línea manual.
- Adición de varias líneas en una petición.
- Eliminación de una línea nueva.
- Eliminación de una línea persistida.
- Alta, modificación y eliminación simultáneas.
- Rechazo de identificadores de líneas ajenas.
- Ajuste de línea automática con y sin motivo.
- Conflicto de `rowVersion`.
- Protección CSRF.
- Recálculo desde la misma fuente de tasas.
- Cálculo correcto de totales.
- Restricción por estado del presupuesto.
- Rutas afectadas.
- Sintaxis PHP de los archivos modificados.

El plan deberá incluir las validaciones establecidas por la constitución que sean aplicables:

- PHPUnit.
- `parallel-lint`.
- PHPStan.
- PHP_CodeSniffer.
- Pruebas JavaScript cuando corresponda.

## Criterios de éxito

- `CE-001`: Un borrador nuevo genera sus líneas automáticas desde tasas persistidas aplicables.
- `CE-002`: No se generan líneas automáticas ficticias con precio `0.00`.
- `CE-003`: Las líneas automáticas conservan su trazabilidad y origen `TASA`.
- `CE-004`: Creación y recálculo utilizan la misma fuente y reglas.
- `CE-005`: El usuario puede añadir varias líneas manuales antes de guardar.
- `CE-006`: El usuario puede eliminar líneas nuevas y persistidas.
- `CE-007`: Altas, modificaciones y eliminaciones pueden guardarse conjuntamente.
- `CE-008`: Los totales reflejan correctamente las líneas resultantes.
- `CE-009`: Se mantienen CSRF, control de versión y restricciones por estado.
- `CE-010`: No se rompe la emisión, revisión, generación de PDF, envío ni historial.
- `CE-011`: Las pruebas de regresión definidas en el plan pasan.
- `CE-012`: Todos los archivos modificados durante la implementación están asociados a tareas concretas.

## Resultado esperado de esta ejecución

Generar exclusivamente:

- `specs/002-presupuesto-lineas-tasas/spec.md`

El archivo deberá:

- Estar redactado en español.
- Tener estado inicial `Borrador`.
- Incluir objetivo, alcance, actores, historias de usuario, requisitos funcionales, requisitos no funcionales, escenarios de aceptación, criterios de éxito, riesgos, supuestos y decisiones pendientes.
- Evitar detalles de implementación que correspondan a `plan.md`.
- Registrar la trazabilidad inicial del estado.
- Señalar explícitamente las aclaraciones que no puedan resolverse mediante la inspección del código y las pruebas existentes.

No generar todavía:

- `plan.md`
- `tasks.md`
- Código de aplicación.
- Migraciones.
- Pruebas.
- Cambios de configuración.

## Resultado esperado de la iniciativa completa

En ejecuciones posteriores y respetando la secuencia constitucional:

1. `speckit.plan` generará `specs/002-presupuesto-lineas-tasas/plan.md`.
2. `speckit.tasks` generará `specs/002-presupuesto-lineas-tasas/tasks.md`.
3. Solo después de aprobar los documentos se podrá ejecutar `speckit.implement`.

La implementación posterior deberá dejar la funcionalidad verificada y compatible con el sistema legacy.