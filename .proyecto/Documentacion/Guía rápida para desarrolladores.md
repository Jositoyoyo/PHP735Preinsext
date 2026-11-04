# Guía rápida para desarrolladores

## Objetivo

Esta guía describe el flujo de trabajo que debe seguir cualquier desarrollador para realizar cambios en el proyecto.

Todos los cambios (nuevas funcionalidades, mejoras, refactorizaciones o corrección de errores) deben seguir el proceso definido por Spec-Driven Development (SDD).

---

# Tipos de cambios

Antes de comenzar identifica el tipo de trabajo:

| Tipo | Descripción |
|-------|-------------|
| Nueva funcionalidad | Añade una capacidad nueva al sistema. |
| Mejora | Amplía una funcionalidad existente sin cambiar su objetivo principal. |
| Bug | Corrige un comportamiento incorrecto. |
| Refactor | Mejora el código sin modificar el comportamiento funcional. |
| Hotfix | Corrección urgente para producción. |

Cada tipo de cambio sigue un flujo diferente.

---

# 1. Nueva funcionalidad

Para cualquier funcionalidad nueva:

1. Crear una nueva iniciativa en `.specs/`.
2. Ejecutar `speckit.specify`.
3. Resolver dudas con `speckit.clarify` (si es necesario).
4. Generar el plan con `speckit.plan`.
5. Generar las tareas con `speckit.tasks`.
6. Revisar con `speckit.analyze` (opcional).
7. Implementar con `speckit.implement`.

Nunca comenzar escribiendo código.

---

# 2. Corrección de bugs

Para corregir un error:

1. Reproducir el problema.
2. Identificar la causa raíz.
3. Crear una rama específica para el bug.
4. Añadir o actualizar una prueba que reproduzca el error.
5. Corregir únicamente la causa del problema.
6. Verificar que la prueba pasa correctamente.
7. Actualizar el registro diario en `.support/changelog/YYYY-MM-DD.md`.

Si el bug implica un cambio funcional importante deberá abrirse una nueva especificación.

---

# 3. Mejoras

Cuando una funcionalidad ya existe pero necesita evolucionar:

- Si modifica el comportamiento funcional → crear una nueva especificación.
- Si únicamente mejora rendimiento, legibilidad o mantenibilidad → puede implementarse directamente manteniendo la trazabilidad en el registro diario `.support/changelog/YYYY-MM-DD.md`.

---

# 4. Refactorizaciones

Las refactorizaciones deben cumplir siempre:

- No modificar el comportamiento funcional.
- Mantener compatibilidad con PHP 7.4.
- Mantener compatibilidad con Symfony 5.4.
- Mantener todas las pruebas existentes.

No mezclar refactorizaciones con cambios funcionales.

---

# 5. Hotfix

Un hotfix debe ser lo más pequeño posible.

Flujo recomendado:

1. Crear rama desde `master`.
2. Corregir únicamente el problema.
3. Validar la solución.
4. Desplegar.
5. Fusionar posteriormente en `desarrollo`.

---

# Buenas prácticas

Antes de realizar cualquier cambio:

- Leer el código existente.
- Revisar si ya existe un caso de uso similar.
- Buscar implementaciones equivalentes.
- Mantener los controladores ligeros.
- No duplicar lógica de negocio.
- Utilizar siempre los repositorios existentes.
- Respetar la arquitectura por capas.

---

# Checklist antes de hacer commit

- El proyecto compila.
- Las pruebas pasan correctamente.
- No existen errores de lint.
- Se ha actualizado el registro diario en `.support/changelog/YYYY-MM-DD.md` cuando corresponde.
- El cambio afecta únicamente al alcance previsto.
- No existen cambios accidentales.

---

# Qué evitar

No realizar nunca:

- Cambios funcionales sin especificación.
- Refactorizaciones masivas junto con nuevas funcionalidades.
- Cambios de estilo innecesarios.
- Código duplicado.
- Consultas SQL sin parámetros bind.
- Código incompatible con PHP 7.4.

---

# Regla de oro

Cada commit debe responder claramente a una única pregunta:

> **¿Qué problema resuelve este cambio?**

Si la respuesta no es evidente, probablemente el cambio es demasiado grande y debería dividirse en varias iniciativas.
