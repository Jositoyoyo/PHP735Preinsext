# Contrato HTTP y de presentación

Este documento conserva las rutas existentes; no crea endpoints nuevos.

## CRUD manual

### Entrada aceptada

| Campo | Obligatorio | Regla |
|---|---:|---|
| `cursoCodigo` | Sí | Máximo 4 |
| `anyoAcademico` | Sí | `YYYY-YY` |
| `descripcion` | Sí | Máximo 75 |
| `descripcionIngles` | No | Máximo 75; vacío equivale a `null` |
| `importe` | Sí | Hasta 10 enteros y 2 decimales |
| `conceptoPresupuesto` | No | Catálogo vigente |
| `ambitoPresupuesto` | No | Catálogo vigente; se informa con concepto |

Los campos `aceCodigo`, `tipoTasaCodigo`, `tipoImporteCodigo`,
`tipoCursoCodigo`, `alojamientoTipo` y `numSemanas`, incluidas sus variantes
snake_case antiguas, no se renderizan ni se incorporan al comando. Si un cliente
antiguo los envía junto con datos válidos, se ignoran.

### Salida observable

Formulario, detalle y listado muestran los datos vigentes. La descripción
inglesa vacía se representa sin inventar texto. Ninguna salida de tasas contiene
los seis datos retirados.

## Búsqueda UXXI

**Ruta existente**: `GET /tasas/importar`

### Query

| Parámetro | Obligatorio | Regla |
|---|---:|---|
| `curso_codigo` | Sí al buscar | No vacío, máximo 4 |
| `anyo_academico` | Contexto de sesión | `YYYY-YY` |

Una búsqueda válida sin filas devuelve una colección vacía.

### Fila presentada

- Selection ID opaco.
- UXXI ID (`codnum`).
- Curso y año.
- Descripción principal e inglesa.
- Importe.
- Estado y mensaje cuando corresponda.

Los auxiliares pueden existir en el candidato de aplicación, pero no se
presentan como propiedades de `Tasa`.

### Estados

- `NEW`, `CHANGED`: seleccionables.
- `UNCHANGED`, `AMBIGUOUS`, `INVALID`, `INCONSISTENT`: no seleccionables.

## Importación UXXI

**Ruta existente**: `POST /tasas/importar-uxxi`

### Entrada

| Parámetro | Obligatorio | Regla |
|---|---:|---|
| `_token` | Sí | CSRF válido para `authenticate` |
| `curso_codigo` | Sí | Coincide con búsqueda reejecutada |
| `anyo_academico` | Sí | Coincide con búsqueda reejecutada |
| `selected[]` | Sí | Uno o más selection IDs vigentes |

### Validaciones

1. Usuario superadministrador.
2. Token CSRF válido.
3. Curso y año válidos.
4. Cada selection ID existe en la búsqueda actual.
5. Ningún grupo seleccionado es ambiguo o inválido.
6. Un `uxxiId` existente conserva curso y año.
7. El lote completo es válido antes de escribir.

### Resultados

- Éxito: resumen de leídas, creadas, actualizadas y sin cambios.
- Selección inválida o inconsistente: fallo funcional sin escrituras.
- Fallo técnico: rollback de todo el lote y mensaje técnico existente.

## Seguridad y compatibilidad

- Los formularios Symfony mantienen su protección CSRF.
- La importación manual valida el campo oculto ya renderizado.
- La autorización existente se conserva.
- Twig mantiene escape automático; cualquier texto usado en JavaScript conserva
  `e('js')`.
- No se renombran rutas ni métodos HTTP.
