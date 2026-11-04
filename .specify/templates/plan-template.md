# Plan de implementación: [NOMBRE DE LA FEATURE]

**Feature**: `[NNN-nombre]` | **Fecha**: [FECHA] | **Spec**: [enlace a spec.md]

## Resumen

[Objetivo y estrategia técnica incremental.]

## Contexto técnico

- **Lenguaje**: PHP 7.3/7.4.
- **Framework**: componentes Symfony 5.4 y Twig.
- **Persistencia**: Oracle 19c mediante OCI y repositorios.
- **Pruebas**: PHPUnit 8 y pruebas JavaScript existentes.
- **Calidad**: parallel-lint.
- **Ejecución**: entorno legacy local o contenedor del proyecto.

## Comprobación constitucional

- [ ] El alcance procede de `spec.md`.
- [ ] Cada archivo previsto tendrá una tarea en `tasks.md`.
- [ ] Se conserva compatibilidad PHP 7.3/7.4 y Symfony 5.4.
- [ ] Se respetan las dependencias entre capas.
- [ ] Los cambios Oracle incluyen seguridad, despliegue y rollback.
- [ ] Las pruebas son proporcionales al riesgo.

## Análisis del sistema existente

[Archivos, flujo actual, contratos y riesgos observados antes de cambiar código.]

## Diseño propuesto

[Responsabilidades, flujo, límites entre capas y decisiones.]

## Estructura afectada

```text
[Rutas reales que se crearán o modificarán]
```

## Estrategia de datos

[Sin impacto o cambios Oracle, transacciones, migración y rollback.]

## Estrategia de pruebas

- **Unitarias**: [casos y rutas].
- **Integración/funcionales**: [casos y rutas, si están justificados].
- **JavaScript**: [casos, si aplica].
- **Regresión manual**: [recorrido mínimo].

## Validación

```bash
composer lint:php
composer test:unit
# Si cambia JavaScript: comando Jest focalizado aplicable
```

No incluir por defecto PHPStan, PHPCS, suites completas, pruebas de integración
o funcionales, `composer check` ni `quality:check`. Estas comprobaciones solo se
añaden si la spec las exige; la puerta completa se conserva para
promoción/producción.

## Despliegue y reversión

[Orden de despliegue, compatibilidad y procedimiento de rollback.]

## Riesgos y mitigaciones

| Riesgo | Impacto | Mitigación |
|---|---|---|
| [Riesgo] | [Impacto] | [Mitigación] |

## Excepciones constitucionales

[Ninguna o justificación explícita.]
