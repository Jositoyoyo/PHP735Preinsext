# Modelo de datos: clasificación al importar tasas

## Lote de importación UXXI

Objeto de entrada de aplicación; no se persiste como entidad independiente.

| Campo | Tipo lógico | Obligatorio | Regla |
|---|---|---:|---|
| `anyoAcademico` | `YYYY-YY` | Sí | Procede del contexto de búsqueda |
| `cursoCodigo` | texto, máximo 4 | Sí | Procede del filtro |
| `selectionIds` | lista de texto | Sí | Al menos un identificador vigente |
| `conceptoPresupuesto` | catálogo de concepto | Sí | Uno para todo el lote |
| `ambitoPresupuesto` | catálogo de ámbito | Sí | Uno para todo el lote |

### Invariantes

- La lista de selecciones no está vacía.
- Concepto y ámbito están ambos informados.
- La pareja es única para toda la operación.
- Todos los candidatos se resuelven antes de iniciar escrituras.

## Clasificación presupuestaria

Valor lógico compuesto que ya forma parte de `Tasa`.

### Conceptos aceptados en importación

| Valor | Etiqueta ES |
|---|---|
| `MATRICULA` | Matrícula |
| `ALOJAMIENTO` | Alojamiento |
| `DIA_EXTRA` | Día extra |
| `OTRO` | Otro |

### Ámbitos aceptados en importación

| Valor | Etiqueta |
|---|---|
| `CEFE` | CEFE |
| `CUCE` | CUCE |
| `GENERAL` | General |

### Reglas

- Ambos componentes pueden permanecer nulos en otros flujos que admiten una
  tasa sin clasificar.
- En la importación ambos son obligatorios.
- Una pareja parcial es inválida en el agregado.
- Aplicar la misma pareja no produce cambio ni altera
  `fechaActualizacion`.
- Aplicar una pareja distinta actualiza ambos componentes y
  `fechaActualizacion` de forma conjunta.

## Tasa

La feature no añade campos. Reutiliza:

| Campo | Tipo lógico | Nulable general | Regla en importación |
|---|---|---:|---|
| `conceptoPresupuesto` | catálogo | Sí | Obligatorio |
| `ambitoPresupuesto` | catálogo | Sí | Obligatorio |
| `fechaActualizacion` | fecha/hora | No | Cambia si datos UXXI o pareja cambian |

Se conservan identidad UXXI, curso, año, descripciones, importe, origen y
fechas definidos en [el modelo de la feature 004](../004-actualizar-modulo-tasas/data-model.md).

### Transiciones

```text
Candidato NEW + pareja válida
  -> Tasa UXXI creada y clasificada

Candidato CHANGED + pareja válida
  -> misma Tasa sincronizada y clasificada

Tasa existente + misma pareja y mismos datos
  -> sin escritura

Pareja ausente, parcial o inválida
  -> rechazo antes de consultar/escribir

Cualquier candidato inválido
  -> rechazo del lote completo
```

## Resultado de importación

Mantiene los contadores actuales:

- **Creada**: nueva tasa guardada con la pareja.
- **Actualizada**: cambia al menos un dato sincronizable o la clasificación.
- **Sin cambios**: no cambia ningún dato ni la pareja.
- **Error**: el lote no se escribe si la entrada o un candidato no son válidos.

## Persistencia Oracle

### Columnas existentes

- `uimpadm.prext_tasas.concepto_presupuesto VARCHAR2(20)`.
- `uimpadm.prext_tasas.ambito_presupuesto VARCHAR2(12)`.

### Restricciones

- `ck_tasas_pres_clasificacion`: ambos nulos o ambos informados; se conserva.
- `ck_tasas_pres_concepto`: catálogo de conceptos; se conserva.
- `ck_tasas_pres_ambito`: se sustituye para aceptar los ámbitos vigentes y
  preservar los valores legacy existentes.

```text
Valores persistibles por compatibilidad:
CURSO | TIPO_CURSO | GENERAL | CEFE | CUCE

Valores elegibles en la importación:
GENERAL | CEFE | CUCE
```

No se añaden columnas, relaciones ni procedimientos. Alta y actualización
continúan mediante los parámetros existentes del paquete.
