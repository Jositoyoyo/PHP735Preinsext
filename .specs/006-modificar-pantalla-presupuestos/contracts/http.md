# Contrato HTTP y de interfaz: líneas de presupuesto por tasa

No se crean rutas nuevas. Se amplían las rutas existentes de detalle y guardado
de borradores.

## GET detalle de presupuesto

**Ruta lógica existente**: `backoffice/presupuestos/ver`.

Cuando el presupuesto está en borrador, la respuesta HTML incluye:

- Una fila por línea existente.
- Un selector `lineas[n][tasaId]` obligatorio por línea activa.
- Todas las tasas seleccionables, sin filtros ni paginación.
- Concepto, descripción y precio unitario como datos de solo lectura.
- Cantidad editable.
- Controles existentes para añadir y eliminar.
- Mensaje visible si no hay tasas disponibles.

Cada opción de tasa expone al JavaScript, con escape HTML, estos datos:

- id interno;
- concepto presupuestario;
- descripción;
- importe unitario.

Una línea con tasa no disponible conserva información suficiente para indicar
que debe reemplazarse, pero esa opción no se considera seleccionable.

Para presupuestos no editables se mantiene la respuesta actual y no se necesita
cargar el catálogo.

## POST actualización de borrador

**Ruta lógica existente**: `backoffice/presupuestos/actualizar`.

### Entrada

```text
rowVersion: entero positivo como texto
lineas[n][id]: entero positivo opcional para línea persistida
lineas[n][_delete]: "0" o "1" para línea persistida
lineas[n][tasaId]: entero positivo obligatorio para línea activa
lineas[n][cantidad]: entero positivo obligatorio para línea activa
```

No forman parte del contrato autoritativo `conceptoPresupuesto`, `descripcion`,
`precioUnitario` ni `importe`. Si un cliente los envía, se ignoran.

### Reglas

- CSRF y autorización conservan el comportamiento vigente.
- Cada `id` de línea debe pertenecer al presupuesto y no repetirse.
- Cada `tasaId` activo debe ser único dentro del presupuesto.
- Todos los ids seleccionados deben resolverse como tasas UXXI clasificadas y
  disponibles al guardar.
- El servidor obtiene concepto, descripción y precio de la tasa.
- Si una línea conserva la misma tasa y ya tiene snapshot completo, conserva
  esos valores; cantidad e importe calculado sí se actualizan.
- El reemplazo completo es atómico y respeta `rowVersion`.

### Resultado correcto

- Redirect al detalle existente.
- Flash de borrador guardado.
- Todas las líneas activas quedan vinculadas a una tasa distinta y con snapshot
  completo.

### Errores observables

- CSRF inválido.
- Línea inexistente, ajena o repetida.
- Tasa requerida.
- Tasa repetida en otra línea activa.
- Tasa no disponible, incluido id inexistente, manual o sin clasificación.
- Cantidad inválida.
- Cambio concurrente.
- Fallo técnico de guardado.

En cualquier error de validación no se reemplaza parcialmente el presupuesto.

## Contrato JavaScript

- El alta crea nombres monotónicos para `tasaId` y `cantidad`.
- Cambiar tasa actualiza concepto, descripción y precio visibles.
- Una selección duplicada queda inválida y muestra el mensaje localizado.
- Eliminar una línea libera su tasa para las restantes.
- Sin JavaScript, `required` y el backend mantienen la integridad.
- Cargar el script fuera del detalle de un borrador no produce errores.
