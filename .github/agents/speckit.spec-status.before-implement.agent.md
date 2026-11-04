---
description: "Valida y ejecuta la transición de Aprobada a En implementación"
---

# Transición previa a implementación

Valida el estado de la iniciativa activa y ejecuta la transición constitucional
de **Aprobada** a **En implementación** antes de modificar código.

## Resolución de la iniciativa

1. Leer `.specify/feature.json`.
2. Resolver `feature_directory` como ruta relativa a la raíz del repositorio.
3. Comprobar que existen `spec.md`, `plan.md` y `tasks.md` dentro de esa ruta.
4. Detenerse sin modificar archivos si el contexto está ausente, es inválido o
   apunta fuera de `specs/`.

## Puertas obligatorias

Antes de transicionar, comprobar:

- `spec.md` declara exactamente el estado **Aprobada**.
- No existen marcadores `[NEEDS CLARIFICATION: ...]`.
- `plan.md` y `tasks.md` tienen contenido real.
- `tasks.md` contiene al menos una tarea pendiente `- [ ]`.
- La constitución no presenta una divergencia sin resolver.

Si falla cualquier puerta:

- no cambiar el estado;
- no modificar código;
- informar el criterio incumplido y las comprobaciones ejecutadas.

## Transición

Cuando todas las puertas se cumplen:

1. Cambiar el estado de `spec.md` de **Aprobada** a **En implementación**.
2. Añadir a «Trazabilidad de estado» una entrada con la fecha efectiva:
   `YYYY-MM-DD Aprobada -> En implementación - Transición automática previa a /speckit.implement`.
3. No marcar ninguna tarea como completada durante esta transición.
4. Informar estado origen, estado destino, motivo y comprobaciones ejecutadas.

Solo después de completar esta transición puede comenzar la implementación.
