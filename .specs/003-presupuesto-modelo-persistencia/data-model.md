# Modelo de datos: presupuestos

**Feature**: `003-presupuesto-modelo-persistencia`  
**Fuente de verdad**: `spec.md`

## Agregado `Presupuesto`

`Presupuesto` es la raíz del agregado y corresponde a
`uimpadm.prext_presupuestos`.

| Propiedad | Columna | Tipo de dominio | Nulable | Regla |
|---|---|---|---:|---|
| `id` | `CODNUM` | `int` | Solo antes de persistir | Positivo tras asignarse |
| `solicitudId` | `SOLICITUD_CODNUM` | `int` | No | Positivo |
| `numero` | `NUMERO` | `string` | Sí | Máximo 30; se asigna al emitir |
| `version` | `VERSION` | `int` | No | Mayor que cero |
| `estado` | `ESTADO` | `string` | No | Estado canónico válido |
| `moneda` | `MONEDA` | `string` | No | Siempre `EUR` |
| `anyoAcademico` | `ANYO_ACADEMICO` | `string` | No | Formato `AAAA-AA` |
| `destinatarioNombre` | `DESTINATARIO_NOMBRE` | `string` | No | No vacío, máximo 200 |
| `destinatarioEmail` | `DESTINATARIO_EMAIL` | `string` | No | Máximo 254; válido al emitir |
| `idioma` | `IDIOMA` | `string` | No | `es` o `en` |
| `cursoCodigo` | `CURSO_CODIGO` | `string` | Sí | Máximo 20 |
| `cursoNombre` | `CURSO_NOMBRE` | `string` | Sí | Máximo 250 |
| `tipoCursoCodigo` | `TIPO_CURSO_CODIGO` | `string` | Sí | Máximo 20 |
| `fechaInicioCurso` | `FECHA_INICIO_CURSO` | `DateTimeInterface` | Sí | Fecha Oracle |
| `fechaFinCurso` | `FECHA_FIN_CURSO` | `DateTimeInterface` | Sí | Fecha Oracle |
| `alojamientoTipo` | `ALOJAMIENTO_TIPO` | `string` | Sí | Máximo 30 |
| `fechaEntradaAlojamiento` | `FECHA_ENTRADA_ALOJ` | `DateTimeInterface` | Sí | Fecha Oracle |
| `fechaSalidaAlojamiento` | `FECHA_SALIDA_ALOJ` | `DateTimeInterface` | Sí | Fecha Oracle |
| `noches` | `NOCHES` | `int` | Sí | No negativa cuando exista |
| `observaciones` | `OBSERVACIONES` | `string` | Sí | Máximo 1000 |
| `subtotal` | `SUBTOTAL` | decimal como `string` | No | Suma exacta de importes |
| `descuentos` | `DESCUENTOS` | decimal como `string` | No | Siempre `0.00` |
| `total` | `TOTAL` | decimal como `string` | No | Igual a `subtotal` |
| `rowVersion` | `ROW_VERSION` | `int` | No | Mayor que cero; aumenta al mutar |
| `creadoPor` | `CREADO_POR` | `int` | No | Positivo |
| `actualizadoPor` | `ACTUALIZADO_POR` | `int` | Sí | Positivo cuando exista |
| `emitidoPor` | `EMITIDO_POR` | `int` | Sí | Positivo cuando exista |
| `enviadoPor` | `ENVIADO_POR` | `int` | Sí | Positivo cuando exista |
| `fechaCreacion` | `FECHA_CREACION` | `DateTimeInterface` | No | Asignada al crear |
| `fechaActualizacion` | `FECHA_ACTUALIZACION` | `DateTimeInterface` | No | Asignada en cada mutación |
| `fechaEmision` | `FECHA_EMISION` | `DateTimeInterface` | Sí | Asignada al emitir |
| `fechaEnvio` | `FECHA_ENVIO` | `DateTimeInterface` | Sí | Asignada al enviar |
| `lineas` | Relación 1:N | `PresupuestoLinea[]` | No | Colección ordenada; puede estar vacía en borrador |

No existen `avisos`, resoluciones ni reglas asociadas.

### Invariantes monetarios

```text
importe(linea) = cantidad × precioUnitario
subtotal = suma(importe de todas las líneas)
descuentos = 0.00
total = subtotal
```

Todas las operaciones se realizan mediante `Decimal`, nunca con `float`.

## Entidad `PresupuestoLinea`

Corresponde a `uimpadm.prext_presupuesto_lineas`.

| Propiedad | Columna | Tipo de dominio | Nulable | Regla |
|---|---|---|---:|---|
| `id` | `CODNUM` | `int` | Solo antes de persistir | Positivo tras persistir |
| — | `PRESUPUESTO_CODNUM` | relación | No | Se aporta desde el repositorio |
| `orden` | `ORDEN` | `int` | No | Positivo, único y consecutivo por presupuesto |
| `tasaId` | `TASA_CODNUM` | `int` | Sí | Positivo cuando exista |
| `descripcion` | `DESCRIPCION` | `string` | No | No vacía, máximo 200 |
| `cantidad` | `CANTIDAD` | `int` | No | Mayor que cero |
| `precioUnitario` | `PRECIO_UNITARIO` | decimal como `string` | No | No negativo, dos decimales |
| `importe` | `IMPORTE` | decimal como `string` | No | Calculado, no aceptado como autoridad del cliente |

No forman parte de la entidad: `tipo`, `tasaUxxiId`, `codigo`, `origen`,
`observaciones`, `ajustadaManual` ni `motivoAjuste`.

## Relaciones con documentos y envíos

- Un presupuesto puede tener un documento persistido por versión en
  `PREXT_PRESUPUESTO_DOCUMENTOS`.
- Un presupuesto puede tener múltiples intentos en
  `PREXT_PRESUPUESTO_ENVIOS`.
- Esas tablas no forman parte del agregado de líneas, pero sus lecturas y
  mutaciones deben usar el mismo identificador de presupuesto.
- La feature no modifica sus columnas; únicamente adapta el SQL al patrón local
  explícito y mueve la finalización de envíos a un procedimiento.

## Estados y transiciones

```text
BORRADOR ── emitir ──> EMITIDO ── envío correcto ──> ENVIADO
    │                     │
    └── anular ──> ANULADO└── fallo de envío ──> ERROR_ENVIO
                                         │
                                         └── reintento correcto ──> ENVIADO

EMITIDO / ENVIADO / ERROR_ENVIO ── crear revisión ──> nuevo BORRADOR
```

Reglas:

- Solo `BORRADOR` admite reemplazo de líneas y cancelación.
- Emitir requiere al menos una línea y un correo válido.
- La ausencia de avisos no participa en ninguna transición.
- Cada mutación de una cabecera existente exige la `rowVersion` leída y genera
  una versión optimista nueva.
- Una revisión conserva datos de snapshot y valores de línea, pero sus líneas
  reciben nueva identidad persistida.

## Persistencia atómica

Para un presupuesto existente:

```text
actualizar_cabecera(id, rowVersion esperada, datos)
  ├─ ACTUALIZADO -> eliminar_lineas(id) -> INSERT líneas -> commit aplicación
  ├─ NO_EXISTE   -> excepción de no encontrado -> rollback aplicación
  └─ CONFLICTO   -> excepción de concurrencia -> rollback aplicación
```

Un error durante cualquier `INSERT` revierte también la cabecera y el borrado.
Los procedimientos Oracle no confirman ni revierten la transacción.
