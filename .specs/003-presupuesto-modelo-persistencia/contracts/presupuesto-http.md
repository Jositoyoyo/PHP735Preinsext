# Contrato HTTP de presupuestos

**Feature**: `003-presupuesto-modelo-persistencia`

Las rutas conservan autenticación, autorización, sesión, CSRF y redirecciones
del backoffice. Este documento fija únicamente los cambios observables del
modelo.

## Crear borrador

`POST /solicitudes/{solicitudId}/presupuesto/borrador`

Entrada:

- `solicitudId`: entero positivo en la ruta;
- `_token`: token CSRF renderizado por el helper común;
- el usuario creador procede de la sesión, no del cuerpo.

Resultado correcto:

- crea o devuelve el borrador vigente de la solicitud admitida;
- redirige a `GET /presupuestos/{id}`;
- el nuevo borrador tiene `lineas=[]`, `subtotal=0.00`,
  `descuentos=0.00`, `total=0.00` y `noches=null`;
- no consulta tasas ni avisos.

Errores:

- solicitud inexistente;
- solicitud no admitida;
- token CSRF inválido;
- fallo transaccional.

## Consultar detalle

`GET /presupuestos/{id}`

El modelo entregado a Twig contiene la cabecera vigente y:

```text
lineas[]:
  id
  orden
  tasaId|null
  descripcion
  cantidad
  precioUnitario
  importe
```

No contiene `avisos`, `tipo`, `origen`, `tasaUxxiId`, `codigo`,
`observaciones` de línea, `ajustadaManual` ni `motivoAjuste`.

`descuentos` puede conservarse en el DTO como correspondencia física, pero su
valor es siempre `0.00` y no se presenta como campo editable ni como línea de
totales en la interfaz.

## Actualizar borrador

`POST /presupuestos/{id}/actualizar`

Campos de formulario:

```text
_token
rowVersion
lineas[{indice}][id]              opcional para una línea nueva
lineas[{indice}][_delete]         0 o 1 para una línea persistida
lineas[{indice}][descripcion]
lineas[{indice}][cantidad]
lineas[{indice}][precioUnitario]
```

`tasaId` es trazabilidad del servidor: se conserva para una línea persistida y
es nulo en una línea manual nueva mientras no exista un selector autorizado.
El cliente no envía `importe` ni `orden` como valores de autoridad; el servidor
los recalcula.

Resultado correcto:

- valida identidades existentes y no duplicadas;
- descarta las líneas marcadas para eliminar;
- renumera el resto de forma consecutiva desde 1;
- calcula cada importe y los totales con precisión decimal;
- incrementa `rowVersion`;
- persiste cabecera y colección de líneas atómicamente;
- redirige al detalle con mensaje de guardado.

Errores diferenciados:

| Situación | Resultado observable |
|---|---|
| Presupuesto no encontrado | mensaje `not_found` y semántica 404 en aplicación |
| Estado no editable | `not_editable` |
| Línea o identidad inválida | `line_invalid` o `line_id_invalid` |
| `rowVersion` obsoleta | `concurrent_change`; no cambia ningún dato |
| Error de persistencia | `save_failed`; transacción revertida |

El controlador no interrumpe la ejecución con salidas de depuración.

## Emitir, anular, revisar y enviar

Se conservan:

- `POST /presupuestos/{id}/emitir`;
- `POST /presupuestos/{id}/anular`;
- `POST /presupuestos/{id}/revision`;
- `POST /presupuestos/{id}/enviar`;
- `GET /presupuestos/{id}/pdf`;
- `GET /solicitudes/{solicitudId}/presupuestos/historial`.

Cambios:

- emitir solo se bloquea si no hay líneas o el resto de validaciones vigentes
  falla; nunca por avisos;
- una revisión copia únicamente los ocho datos de línea y asigna nuevas
  identidades;
- PDF, correo e historial usan subtotal y total iguales;
- la UI no muestra descuentos;
- la actualización final de un intento de envío se realiza mediante
  procedimiento Oracle.
