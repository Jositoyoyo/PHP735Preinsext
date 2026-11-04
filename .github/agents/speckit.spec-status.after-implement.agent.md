---
description: "Valida y ejecuta el cierre de En implementación a Implementada"
---

# Transición posterior a implementación

Valida todas las condiciones de cierre y ejecuta la transición constitucional
de **En implementación** a **Implementada**.

## Resolución de la iniciativa

1. Leer `.specify/feature.json`.
2. Resolver `feature_directory` como ruta relativa a la raíz del repositorio.
3. Comprobar que existen `spec.md`, `plan.md`, `tasks.md` y `quickstart.md`.
4. Detenerse sin modificar archivos si el contexto está ausente, es inválido o
   apunta fuera de `specs/`.

## Puertas obligatorias de cierre

Antes de transicionar, comprobar:

- `spec.md` declara exactamente el estado **En implementación**.
- `tasks.md` no contiene tareas pendientes `- [ ]`.
- `tasks.md` contiene tareas completadas `- [X]`.
- `quickstart.md` contiene la sección «Evidencia de validación» con resultados
  reales de compilación, pruebas y validación manual aplicable.
- La evidencia no contiene marcadores de pendiente ni el texto que anuncia que
  se completará en el futuro.
- Existe el changelog de la fecha efectiva en
  `.control/changelog/YYYY-MM-DD.md`.
- El registro incluye el origen de la spec, descripción, tipo, validaciones y
  limitaciones conocidas.
- No existen divergencias constitucionales o de alcance sin resolver.

Si falla cualquier puerta:

- mantener el estado **En implementación**;
- no declarar la iniciativa terminada;
- informar cada criterio incumplido y las comprobaciones ejecutadas.

## Transición

Cuando todas las puertas se cumplen:

1. Cambiar el estado de `spec.md` de **En implementación** a **Implementada**.
2. Añadir a «Trazabilidad de estado» una entrada con la fecha efectiva:
   `YYYY-MM-DD En implementación -> Implementada - Cierre automático validado por /speckit.implement`.
3. Informar estado origen, estado destino, motivo, comprobaciones y
   limitaciones conocidas.

Está prohibido ejecutar la transición si una sola puerta permanece incumplida.
