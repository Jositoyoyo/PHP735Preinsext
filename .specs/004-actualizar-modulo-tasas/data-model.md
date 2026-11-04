# Modelo de datos: actualización del módulo de tasas

## Tasa

Agregado persistido para tasas manuales o importadas.

| Campo | Tipo lógico | Nulable | Regla |
|---|---|---:|---|
| `id` | entero positivo | Solo antes de persistir | Identificador interno |
| `uxxiId` | texto, ancho pendiente de preflight | Sí | Nulo en manual; estable y único en UXXI; el ancho debe admitir `codnum` sin truncamiento |
| `cursoCodigo` | texto, máximo 4 | No | No se sincroniza para un `uxxiId` existente |
| `anyoAcademico` | `YYYY-YY` | No | No se sincroniza para un `uxxiId` existente |
| `descripcion` | texto, máximo 75 | No | Descripción principal |
| `descripcionIngles` | texto, máximo 75 | Sí | Vacío se normaliza a `null` |
| `importe` | decimal normalizado `0.00` | No | Hasta 10 enteros y 2 decimales |
| `origen` | `MANUAL` o `UXXI` | No | Determina invariantes de integración |
| `fechaImportacion` | fecha/hora | Sí | Obligatoria solo en UXXI |
| `fechaCreacion` | fecha/hora | No | Se conserva |
| `fechaActualizacion` | fecha/hora | No | Ordena consolidación histórica |
| `conceptoPresupuesto` | catálogo vigente | Sí | Se informa junto con ámbito |
| `ambitoPresupuesto` | catálogo vigente | Sí | Se informa junto con concepto |

### Invariantes

- Una tasa manual tiene `uxxiId = null` y `fechaImportacion = null`.
- Una tasa UXXI tiene `uxxiId` y `fechaImportacion`.
- Concepto y ámbito están ambos presentes o ambos ausentes.
- `uxxiId` reconoce una única tasa importada.
- Para un `uxxiId` existente, curso y año son invariantes.
- Descripción principal, descripción inglesa e importe son sincronizables.

### Datos eliminados

`aceCodigo`, `tipoTasaCodigo`, `tipoImporteCodigo`, `tipoCursoCodigo`,
`alojamientoTipo` y `numSemanas` no pertenecen al agregado ni a su tabla. Los
campos homónimos de otros agregados permanecen intactos.

## Candidato UXXI

Objeto de aplicación no persistido que refleja una fila de la vista.

| Campo fuente | Campo lógico | Uso |
|---|---|---|
| `codnum` | `uxxiId` | Identidad estable |
| `pla_codalf` | `cursoCodigo` | Búsqueda y validación |
| `any_anyaca` | `anyoAcademico` | Búsqueda y validación |
| `desid1` | `descripcion` | Dato sincronizable |
| `desid3` | `descripcionIngles` | Dato sincronizable nullable |
| `impeco` | `importe` | Dato sincronizable |
| `ace_codnum` | auxiliar ACE | Solo candidato |
| `cim_tipcim` | auxiliar tipo CIM | Solo candidato |
| `cim_codnum` | auxiliar CIM | Solo candidato; nunca identidad |

### Claves calculadas

- **Clave de selección/grupo**: hash de `uxxiId + cursoCodigo +
  anyoAcademico`.
- **Firma de compatibilidad**: curso, año, importe normalizado, descripción
  principal normalizada y descripción inglesa normalizada.

Dos filas del mismo grupo son ambiguas si sus firmas difieren. Las diferencias
solo auxiliares no cambian la firma.

## Resultado de búsqueda UXXI

| Estado | Seleccionable | Significado |
|---|---:|---|
| `NEW` | Sí | No existe una tasa con ese `uxxiId` |
| `CHANGED` | Sí | Coinciden curso/año y cambia un dato sincronizable |
| `UNCHANGED` | No | Coinciden las dos descripciones y el importe |
| `AMBIGUOUS` | No | El grupo contiene firmas incompatibles |
| `INVALID` | No | Algún dato requerido no supera validación |
| `INCONSISTENT` | No | El `uxxiId` existe con otro curso o año |

## Resultado de importación

Resume el lote como creado, actualizado o sin cambios. Las selecciones
desconocidas, ambiguas, inválidas o inconsistentes impiden iniciar la escritura.
Una excepción técnica revierte todo el lote.

## Persistencia Oracle

### Estado final de `uimpadm.prext_tasas`

- Añade `descripcion_ingles VARCHAR2(75) NULL`.
- Retira las seis columnas excluidas del agregado.
- Mantiene PK por `codnum`.
- Impone unicidad de `uxxi_id` para valores no nulos.
- Mantiene importe no negativo.
- Mantiene invariantes de origen sin campos retirados.
- Mantiene el par concepto/ámbito.

### Relación protegida

`uimpadm.prext_presupuesto_lineas.tasa_codnum` continúa referenciando
`prext_tasas.codnum`. En consolidación:

```text
perdedor de Tasa ──reasignar referencias──> ganador de Tasa
                                  después └─ eliminar perdedor
```

## Transiciones

```text
Candidato NEW          -> Tasa UXXI creada
Candidato CHANGED      -> misma Tasa UXXI sincronizada
Candidato UNCHANGED    -> sin escritura
Candidato AMBIGUOUS    -> rechazo
Candidato INVALID      -> rechazo
Candidato INCONSISTENT -> rechazo
```

Una tasa manual conserva su CRUD. Una tasa UXXI puede modificar descripciones e
importe, pero nunca cambia automáticamente de curso, año, identidad u origen.
