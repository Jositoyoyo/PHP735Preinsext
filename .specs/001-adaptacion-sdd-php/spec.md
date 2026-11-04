# Especificación: adaptación de Spec-Driven Development a Preinsext

**Feature**: `001-adaptacion-sdd-php`  
**Creada**: 2026-07-24  
**Estado**: Implementada  
**Entrada**: Adaptar la configuración SDD aprobada de ejemplo al proyecto PHP
legacy sin modificar `src`.

## Trazabilidad de estado

- 2026-07-24: creada como Borrador para documentar la adaptación.
- 2026-07-24: aprobada por la autorización explícita del propietario para
  sustituir el proyecto de IA actual.
- 2026-07-24: pasa a En implementación al iniciar la adaptación.
- 2026-07-24: pasa a Implementada tras completar las tareas y validaciones
  registradas en `tasks.md`.

## Objetivo

Disponer de un entorno GitHub Copilot y Spec Kit coherente con Preinsext, que
obligue a especificar, planificar y desglosar tareas antes de cambiar la
aplicación PHP.

## Contexto y alcance

### Incluido

- Sustituir referencias Realtor/.NET por el stack real.
- Conservar los agentes y scripts upstream de Spec Kit.
- Adaptar constitución, instrucciones y plantillas.
- Incorporar skills y prompts específicos para PHP, Symfony, Oracle, Twig y
  PHPUnit.
- Retirar `.github-old` y el ejemplo funcional ajeno al proyecto.

### Fuera de alcance

- Cualquier modificación dentro de `src`.
- Cambios funcionales, de base de datos o de despliegue.
- Actualizaciones de PHP, Symfony o dependencias Composer.

## Actores

- **Desarrollador**: necesita un flujo repetible para ejecutar cambios seguros.
- **Revisor**: necesita trazabilidad desde requisito hasta archivo y prueba.
- **Agente de IA**: necesita límites técnicos y de autorización inequívocos.

## Historias de usuario

### HU1 - Gobernanza adaptada (P1)

Como desarrollador, quiero que la constitución describa el stack y la
arquitectura reales, para evitar propuestas incompatibles.

**Prueba independiente**: buscar referencias activas al stack Realtor/.NET y
confirmar que solo aparezcan en notas históricas o activos upstream.

### HU2 - Flujo Spec Kit utilizable (P1)

Como desarrollador, quiero conservar los comandos de Spec Kit y sus artefactos
canónicos, para crear nuevas features sin mantener dos sistemas paralelos.

**Prueba independiente**: comprobar que la feature activa existe y contiene
`spec.md`, `plan.md` y `tasks.md`.

### HU3 - Ayuda especializada (P2)

Como desarrollador, quiero skills para PHP, Symfony, Oracle, Twig y PHPUnit,
para que las revisiones respeten las restricciones legacy.

**Prueba independiente**: validar que cada skill contiene frontmatter y reglas
específicas del proyecto.

## Requisitos

- **RF-001**: `.specify/memory/constitution.md` DEBE describir Preinsext.
- **RF-002**: `.github/copilot-instructions.md` DEBE exigir el flujo SDD.
- **RF-003**: las plantillas DEBEN usar el stack PHP y rutas reales.
- **RF-004**: `.specify/feature.json` DEBE apuntar a una feature existente.
- **RF-005**: no DEBE quedar una configuración activa exclusiva de .NET.
- **RNF-001**: `src` DEBE permanecer sin cambios.
- **RNF-002**: los documentos específicos de Preinsext DEBEN estar en español.

## Criterios de éxito

- **CE-001**: existe un único sistema actual bajo `.github`, `.specify` y
  `specs`.
- **CE-002**: la estructura de la feature activa es válida.
- **CE-003**: las búsquedas de referencias ajenas no detectan reglas activas
  heredadas del ejemplo.

## Riesgos y supuestos

- Los agentes upstream permanecen en su idioma original para poder actualizarlos.
- Los scripts upstream conservan soporte para artefactos opcionales de diseño.
- El entorno mostrado no expone metadatos Git utilizables, por lo que la
  validación se realiza sobre el sistema de archivos.

## Decisiones pendientes

- Ninguna.
