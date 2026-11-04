# Tareas: adaptación SDD a PHP

**Entrada**: `spec.md` y `plan.md` de esta feature.

## Preparación

- [X] T001 Inventariar `.github-old`, `.github`, `.specify`, `specs` y el stack
  declarado en `composer.json`.
- [X] T002 Analizar la estructura de `src` en modo de solo lectura.

## Adaptación

- [X] T003 Retirar `.github-old`, la spec Realtor de ejemplo, skills .NET y
  prompts exclusivos del ejemplo.
- [X] T004 Adaptar `.specify/memory/constitution.md` y
  `.github/copilot-instructions.md`.
- [X] T005 Crear instrucciones en `.github/instructions/` para arquitectura,
  backend, Oracle y presentación.
- [X] T006 Adaptar las plantillas de `.specify/templates/`.
- [X] T007 Crear skills PHP en `.github/skills/`.
- [X] T008 Adaptar prompts propios en `.github/prompts/`.
- [X] T009 Configurar `.specify/feature.json` con la feature fundacional.

## Validación

- [X] T010 Validar JSON y YAML de configuración.
- [X] T011 Verificar estructura y frontmatter de skills.
- [X] T012 Buscar referencias residuales al proyecto Realtor/.NET.
- [X] T013 Confirmar que la adaptación no escribe dentro de `src`.

## Evidencia de validación

| Fecha | Tarea | Comprobación | Resultado |
|---|---|---|---|
| 2026-07-24 | T010 | Parseo JSON, sintaxis PowerShell y revisión estructural YAML | Correcto; el entorno no incluye un parser YAML |
| 2026-07-24 | T011 | Revisión de skills | Frontmatter completo |
| 2026-07-24 | T012 | Búsqueda con `rg` | Sin reglas activas ajenas |
| 2026-07-24 | T013 | Alcance de operaciones | Ninguna escritura en `src` |
