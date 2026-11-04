---
name: 006-modificar-pantalla-presupuestos
description: Actualizar de funcionalidad borrador de presupuestos
agent: agent
---

Sigue íntegramente el proceso, las reglas y el flujo interactivo definidos en:

`.github/prompts/speckit-specify-prompt-interactive.prompt.md`

Utiliza ese prompt como procedimiento principal para realizar el descubrimiento funcional y generar posteriormente la especificación.

---

# Iniciativa

## Tipo de iniciativa

Modificación de una funcionalidad existente.

## Contexto funcional

El Backoffice permite crear y gestionar presupuestos asociados a las solicitudes de los alumnos.

Actualmente, cada presupuesto se compone de una o varias líneas que el usuario administrativo introduce manualmente. En cada línea debe informar libremente el concepto, la descripción, la cantidad y el precio unitario.

Este funcionamiento permite que una misma tasa se registre con conceptos, descripciones o importes diferentes, lo que dificulta la normalización de la información de los presupuestos y aumenta el riesgo de errores durante su elaboración.

Las tasas académicas y de alojamiento se importan previamente desde UXXI y forman parte del catálogo oficial disponible en el sistema. Estas tasas deben utilizarse como referencia al incorporar conceptos a un presupuesto.

Referencias visuales:

- `prompts/006-modificar-pantalla-presupuestos/006-01.png`
- `prompts/006-modificar-pantalla-presupuestos/006-02.png`

## Objetivo funcional

Actualizar la creación y edición de las líneas de presupuesto para sustituir la introducción manual del concepto por la selección de una tasa previamente importada desde UXXI.

Cuando el usuario añada una línea a un presupuesto, deberá seleccionar una tasa del catálogo disponible en el sistema. A partir de esa selección, la aplicación incorporará automáticamente a la línea la información correspondiente a la tasa.

El objetivo es utilizar las tasas oficiales importadas desde UXXI como origen común de los conceptos presupuestarios, normalizar la información incluida en los presupuestos y reducir los errores derivados de la introducción manual de datos.

## Comportamiento esperado

La aplicación deberá permitir al usuario administrativo crear y editar líneas de presupuesto utilizando tasas previamente importadas.

El flujo esperado será el siguiente:

1. El usuario pulsa **«Añadir concepto»**.
2. El sistema incorpora una nueva línea al presupuesto.
3. La nueva línea muestra un selector con las tasas disponibles en el sistema.
4. El usuario selecciona una tasa.
5. El sistema completa automáticamente la información de la línea a partir de la tasa seleccionada.
6. El usuario puede continuar editando el presupuesto y guardar el borrador conforme al flujo existente.

Cada línea deberá mostrar, como mínimo, la siguiente información procedente de la tasa seleccionada:

- Concepto de presupuesto.
- Descripción.
- Importe.

Mientras una línea permanezca vinculada a una tasa, no se permitirá modificar manualmente los valores obtenidos de ella.

En esta primera versión:

- Se mostrarán todas las tasas disponibles.
- No se aplicarán filtros por curso, año académico, tipo de tasa o estado.
- Cada línea podrá estar vinculada a una única tasa.
- La selección de una tasa será obligatoria antes de guardar el presupuesto.
- El resto del flujo de creación, edición, cálculo, guardado y emisión del presupuesto conservará su comportamiento actual.

## Reglas de negocio

- Cada línea de presupuesto deberá estar asociada a una única tasa.
- Solo podrán seleccionarse tasas previamente importadas desde UXXI y disponibles en el catálogo del sistema.
- El concepto de presupuesto, la descripción y el importe procederán de la tasa seleccionada.
- Los datos obtenidos de la tasa no podrán editarse manualmente mientras la línea permanezca vinculada a ella.
- La selección de una tasa será obligatoria para poder guardar una línea de presupuesto.
- En esta primera versión, el catálogo mostrará todas las tasas disponibles sin aplicar filtros adicionales.
- La modificación no alterará las reglas actuales de cálculo ni el comportamiento del presupuesto una vez guardado.
- La modificación no incluirá la creación, edición, importación ni administración del catálogo de tasas.

---

# Restricciones de alcance

La especificación debe centrarse exclusivamente en:

- El comportamiento visible para el usuario.
- Las reglas funcionales aplicables a las líneas de presupuesto.
- Las validaciones y los mensajes funcionales.
- Los escenarios principales, alternativos y casos límite.
- Los criterios de aceptación verificables.

No definas todavía clases, métodos, servicios, controladores, repositorios, consultas, tablas, DTO, entidades, eventos, detalles del framework ni decisiones arquitectónicas. Estos aspectos corresponden a `plan.md`.

No amplíes el alcance hacia la importación o administración de tasas ni modifiques otras fases del ciclo de vida del presupuesto.


