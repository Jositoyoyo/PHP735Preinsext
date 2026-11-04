# Contrato Oracle

## Consulta de candidatos UXXI

Objeto: `uimpadm.vprext_uxxi_tasas`.

Proyección obligatoria:

```text
codnum
pla_codalf
desid1
desid3
impeco
ace_codnum
cim_tipcim
cim_codnum
any_anyaca
```

Filtros enlazados:

```text
pla_codalf = :pla_codalf
any_anyaca = :any_anyaca
```

No se usa `SELECT *`. `codnum` es el UXXI ID; `cim_codnum` es auxiliar.

Antes de fijar el ancho de `uxxi_id`, el preflight debe consultar el tipo,
longitud y precisión de `vprext_uxxi_tasas.codnum`, además de comprobar la
longitud máxima de sus valores no nulos. El diseño no puede asumir el máximo
histórico de siete caracteres.

## Tabla final `uimpadm.prext_tasas`

Columnas funcionales:

```text
codnum
uxxi_id
curso_codigo
anyo_academico
descripcion
descripcion_ingles
importe
origen
fecha_importacion
fecha_creacion
fecha_actualizacion
concepto_presupuesto
ambito_presupuesto
```

Columnas eliminadas:

```text
ace_codigo
tipo_tasa_codigo
tipo_importe_codigo
tipo_curso_codigo
alojamiento_tipo
num_semanas
```

Restricciones finales:

- PK por `codnum`.
- Importe mayor o igual que cero.
- `uxxi_id` único cuando esté informado.
- `MANUAL`: `uxxi_id` y `fecha_importacion` nulos.
- `UXXI`: `uxxi_id` y `fecha_importacion` informados.
- Concepto y ámbito ambos nulos o ambos informados, conservando sus checks de
  catálogo.

## Contrato de paquete

Objeto invocado por PHP: `uimpadm.pkg_preinsext`.

Es un paquete compartido por varios módulos. Los scripts `04` y `05` deben
partir de la declaración y cuerpo completos exportados del objeto desplegado,
preservar todos los procedimientos ajenos a tasas y modificar únicamente el
contrato de tasas descrito a continuación. Está prohibido reemplazarlo con una
declaración o cuerpo parciales.

### `crear_tasa`

Entradas:

```text
p_uxxi_id
p_curso_codigo
p_anyo_academico
p_descripcion
p_descripcion_ingles
p_importe
p_origen
p_fecha_importacion
p_fecha_creacion
p_fecha_actualizacion
p_concepto_presupuesto
p_ambito_presupuesto
```

### `actualizar_tasa`

Entradas:

```text
p_codnum
p_curso_codigo
p_anyo_academico
p_descripcion
p_descripcion_ingles
p_importe
p_fecha_importacion
p_fecha_actualizacion
p_concepto_presupuesto
p_ambito_presupuesto
```

### `borrar_tasa`

Conserva `p_codnum`.

Las fechas mantienen el formato `YYYY-MM-DD HH24:MI:SS`; el importe mantiene la
conversión explícita con `NLS_NUMERIC_CHARACTERS = '.,'`.

## Secuencia de migración

### `01-preflight.sql`

Debe informar y validar:

- existencia de tabla, columnas, restricciones, índice y paquete esperados;
- duplicados por `uxxi_id`;
- ranking de ganador según fecha/id;
- número de líneas presupuestarias que requieren reasignación;
- ausencia de longitudes incompatibles;
- estado de los objetos Oracle.

No modifica datos.

### `02-consolidar-uxxi.sql`

Para `uxxi_id IS NOT NULL`:

1. Calcular ganador por `fecha_actualizacion DESC NULLS LAST, codnum DESC`.
2. Actualizar `prext_presupuesto_lineas.tasa_codnum` de perdedor a ganador.
3. Eliminar perdedores.
4. Validar que no queden duplicados ni referencias a ids eliminados.

El operador registra conteos antes y después.

### `03-esquema.sql`

Orden lógico:

1. Añadir `descripcion_ingles VARCHAR2(75)`.
2. Retirar restricciones e índices que referencian columnas eliminadas.
3. Crear checks finales y unicidad por `uxxi_id`.
4. Eliminar las seis columnas.

### `04` y `05`

Reemplazan la declaración y el cuerpo completos del paquete con los parámetros
finales de tasas. Deben conservar la superficie y las implementaciones ajenas a
tasas obtenidas del objeto desplegado y no incluyen `COMMIT` interno en los
procedimientos de tasas.

### `06-validar.sql`

Debe comprobar:

- columnas y restricciones finales;
- cero duplicados por `uxxi_id`;
- cero referencias huérfanas;
- estado `VALID` del paquete y su cuerpo;
- firmas de procedimientos esperadas.
- conservación de todos los procedimientos ajenos a tasas inventariados por el
  preflight.

## Transacciones y seguridad

- Todos los valores procedentes de HTTP o UXXI se enlazan.
- La importación PHP usa una sola transacción OCI por lote.
- Los scripts DDL se ejecutan en una ventana porque Oracle confirma DDL
  implícitamente.
- Ningún script contiene credenciales, hosts ni secretos.

## Reversión

No existe rollback SQL automático fiable. Antes de `02` se exige una copia
recuperable de:

- filas completas de `prext_tasas`;
- valores originales de `prext_presupuesto_lineas.tasa_codnum`;
- declaración y cuerpo vigentes de `pkg_preinsext`;
- metadatos de restricciones e índices afectados.

La reversión restaura esa copia y la aplicación anterior. Recrear columnas
vacías no se considera rollback.
