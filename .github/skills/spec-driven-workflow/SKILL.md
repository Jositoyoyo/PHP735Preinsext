---
name: spec-driven-workflow
description: Aplica el flujo Spec Kit de Preinsext y garantiza secuencia, trazabilidad y estados antes de modificar el proyecto.
---

# Flujo Spec-Driven Development

## Cuándo usarlo

Usa esta skill para cualquier feature, bug, refactorización, migración Oracle o
cambio de configuración que requiera modificar el repositorio.

## Procedimiento

1. Lee `.specify/memory/constitution.md`.
2. Obtén la feature activa desde `.specify/feature.json`.
3. Verifica `spec.md`, `plan.md` y `tasks.md` según la fase solicitada.
4. Resuelve ambigüedades funcionales antes de planificar.
5. Analiza el código existente antes de proponer archivos.
6. Vincula cada modificación a una tarea pendiente.
7. Ejecuta validaciones proporcionales al riesgo.
8. Registra evidencia antes de marcar tareas o cambiar el estado.

## Bloqueos

Detén la implementación si falta un artefacto previo, no existe una tarea para
el cambio, el plan contradice la constitución o se requiere una operación
destructiva no autorizada.
