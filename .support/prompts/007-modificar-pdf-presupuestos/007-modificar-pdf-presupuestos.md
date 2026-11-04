---
name: 007-modificar-pdf-presupuestos
description: Actualizar la presentacion del PDF de presupuestos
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

Actualmente, cuando un presupesto se da por valido se emite un pdf con los detalles del presuesto para enviar al solicitante.

Referencias visuales:

- `prompts/007-modificar-pantalla-presupuestos/007-01.png`

## Objetivo funcional

Actualizar la presentacion del pdf tal y como se muestra en la referencia `prompts/007-modificar-pantalla-presupuestos/007-01.png`.

---

# Restricciones de alcance

La especificación debe centrarse exclusivamente en:

- El comportamiento visible del pdf.


No definas todavía clases, métodos, servicios, controladores, repositorios, consultas, tablas, DTO, entidades, eventos, detalles del framework ni decisiones arquitectónicas. Estos aspectos corresponden a `plan.md`.

No amplíes el alcance hacia otras fases del ciclo de vida del presupuesto.


