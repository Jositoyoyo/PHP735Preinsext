# Plan de implementación: adaptación SDD a PHP

**Feature**: `001-adaptacion-sdd-php` | **Fecha**: 2026-07-24 |
**Spec**: `specs/001-adaptacion-sdd-php/spec.md`

## Resumen

Se conserva la infraestructura upstream de Spec Kit y se reemplaza únicamente
la capa específica del proyecto de ejemplo. El resultado usa una constitución,
instrucciones, plantillas, prompts y skills alineados con Preinsext.

## Contexto técnico

- PHP 7.3/7.4, Symfony 5.4, Twig y JavaScript.
- Oracle 19c mediante repositorios OCI.
- PHPUnit 8, PHPStan, PHP_CodeSniffer y parallel-lint.
- Estructura por capas dentro de `src/preinsext`, `src/backoffice` y
  `src/console`.

## Comprobación constitucional

- Alcance autorizado explícitamente fuera de `src`: conforme.
- Cambios trazados en `tasks.md`: conforme.
- Compatibilidad del runtime: no se modifica código ejecutable de aplicación.
- Persistencia: sin impacto.
- Seguridad: sin secretos ni operaciones externas.

## Diseño

```text
.github/
├── agents/          # agentes upstream Spec Kit
├── instructions/    # reglas PHP/Symfony/Oracle/Twig
├── prompts/         # comandos upstream y ayudas de Preinsext
└── skills/          # capacidades especializadas
.specify/
├── memory/constitution.md
├── scripts/         # upstream sin cambios funcionales
└── templates/       # spec, plan y tasks adaptados
specs/
└── 001-adaptacion-sdd-php/
    ├── spec.md
    ├── plan.md
    └── tasks.md
```

## Estrategia

1. Retirar activos exclusivos de Realtor/.NET.
2. Conservar el motor y agentes genéricos de Spec Kit.
3. Definir gobernanza compatible con el repositorio real.
4. Crear skills pequeñas en vez de duplicar instrucciones extensas.
5. Validar estructura, JSON, YAML, frontmatter y referencias.

## Validación

- Comprobar que `.specify/feature.json` es JSON válido.
- Comprobar que la feature activa y sus tres archivos existen.
- Buscar referencias Realtor/.NET en activos específicos del proyecto.
- Verificar que `src` no se ha escrito durante la adaptación.
- Revisar que cada skill contiene `name` y `description`.

## Despliegue y reversión

No hay despliegue de aplicación. La reversión consiste en restaurar la
configuración anterior desde el sistema de control de versiones o copia de
seguridad del repositorio.

## Riesgos

| Riesgo | Impacto | Mitigación |
|---|---|---|
| Divergir de Spec Kit upstream | Comandos incompatibles | Conservar agentes y scripts genéricos |
| Arrastrar reglas .NET | Propuestas erróneas | Búsqueda final de referencias |
| Duplicar sistemas | Gobernanza ambigua | Retirar `.github-old` |

## Excepciones constitucionales

La spec se formaliza durante la sustitución inicial del propio sistema de
gobernanza; las siguientes features deberán existir antes de implementar.
