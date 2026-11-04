# Contrato de procedimientos Oracle

**Paquete**: `uimpadm.pkg_prext_presupuestos`  
**Compatibilidad**: Oracle 19c  
**Propiedad transaccional**: ningún procedimiento contiene `COMMIT` ni
`ROLLBACK`.

Los tipos y longitudes definitivos deben coincidir con las columnas indicadas en
`data-model.md`. Las fechas se enlazan con el formato ya empleado por el
adaptador OCI del proyecto.

## `crear_cabecera`

Se conserva el contrato de alta existente, corrigiendo la llamada PHP para que
use `uimpadm.pkg_prext_presupuestos`.

Entradas:

- snapshot de solicitud y destinatario;
- versión, estado y número;
- snapshot de curso y alojamiento;
- subtotal, descuentos y total;
- usuario creador.

Salida:

- `p_codnum OUT NUMBER`: identidad creada.

Reglas:

- inicializa `ROW_VERSION=1`;
- recibe `DESCUENTOS=0.00`;
- no crea líneas ni avisos;
- no confirma la transacción.

## `actualizar_cabecera`

Entradas mínimas:

- `p_codnum IN NUMBER`;
- `p_row_version_esperada IN NUMBER`;
- número, versión y estado;
- subtotal, descuentos y total;
- usuarios de actualización, emisión y envío;
- fechas de actualización, emisión y envío.

Salida:

- `p_resultado OUT VARCHAR2`.

Valores cerrados:

| Valor | Significado |
|---|---|
| `ACTUALIZADO` | Se actualizó exactamente la cabecera esperada |
| `NO_EXISTE` | No existe `p_codnum` |
| `CONFLICTO` | Existe, pero `ROW_VERSION` no coincide |

Reglas:

- el `UPDATE` interno filtra por `CODNUM` y `ROW_VERSION`;
- escribe la nueva `ROW_VERSION` ya validada por el dominio;
- exige `DESCUENTOS=0.00` y `TOTAL=SUBTOTAL`;
- si no actualiza ninguna fila, consulta solo la existencia para elegir el
  resultado;
- no reemplaza líneas ni controla la transacción.

## `eliminar_lineas`

Entrada:

- `p_presupuesto_codnum IN NUMBER`.

Comportamiento:

- elimina todas las filas de `PREXT_PRESUPUESTO_LINEAS` del presupuesto;
- se invoca únicamente después de `ACTUALIZADO`;
- no toca cabecera, avisos, documentos ni envíos;
- no confirma la transacción.

Las líneas vigentes se insertan después desde PHP, con:

```text
CODNUM, PRESUPUESTO_CODNUM, ORDEN, TASA_CODNUM,
DESCRIPCION, CANTIDAD, PRECIO_UNITARIO, IMPORTE
```

## `finalizar_envio`

Entradas:

- `p_codnum IN NUMBER`;
- `p_estado IN VARCHAR2`;
- `p_mensaje_error IN VARCHAR2`;
- `p_fecha_resultado IN VARCHAR2`.

Salida:

- `p_resultado OUT VARCHAR2`, con `ACTUALIZADO` o `NO_EXISTE`.

Comportamiento:

- actualiza el resultado de una reserva existente;
- valida que el estado pertenece al conjunto vigente;
- no confirma la transacción.

## Traducción en PHP

`PrextPresupuestos` y `PrextPresupuestoSends` llaman al paquete mediante
`OracleQuery::callProcedure()`.

- `NO_EXISTE` de cabecera se traduce a una excepción tipada de presupuesto no
  encontrado.
- `CONFLICTO` se traduce a una excepción tipada de modificación concurrente.
- un valor de salida desconocido se trata como error de infraestructura.
- ningún caso de uso analiza texto libre de una excepción Oracle para decidir
  el resultado funcional.

## Validación no destructiva previa

Antes de un despliegue autorizado:

- comprobar estáticamente correspondencia entre declaración y cuerpo;
- comprobar parámetros y llamadas PHP;
- verificar ausencia de `COMMIT` y `ROLLBACK`;
- verificar ausencia de referencias a tablas o columnas retiradas.

La compilación se realizará solo en un esquema Oracle 19c desechable o de
validación. Tras compilar, `USER_ERRORS` o `ALL_ERRORS` debe devolver cero
errores para el paquete.
