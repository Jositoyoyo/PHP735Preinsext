# Contrato HTTP: borrador de presupuesto

## Crear borrador

```http
POST /solicitudes/{solicitudId}/presupuesto/borrador
```

### Entrada

- `solicitudId`: entero positivo en la ruta.
- `_token`: token CSRF válido.
- Sesión de administrador válida.

### Resultado correcto

Si no existe otro borrador activo, se crea un presupuesto:

```json
{
  "estado": "BORRADOR",
  "lineas": [],
  "avisos": [],
  "noches": null,
  "subtotal": "0.00",
  "descuentos": "0.00",
  "total": "0.00"
}
```

La aplicación redirige al detalle del presupuesto. La creación no consulta
tasas y no depende de que existan tasas para el año académico.

### Borrador existente

Si la solicitud ya tiene un borrador activo, se devuelve el existente y se
redirige a su detalle sin crear ni guardar otro.

### Errores

- CSRF inválido.
- Solicitud inexistente.
- Solicitud no admitida.
- Error transaccional o de persistencia.

## Actualizar líneas

```http
POST /presupuestos/{id}/actualizar
```

Se conserva el contrato existente de edición manual, `rowVersion`, CSRF, altas,
ajustes y eliminaciones. Las líneas históricas `TASA` conservan origen y
referencias al editarse y pueden eliminarse.

## Rutas retiradas

Las siguientes rutas no forman parte del contrato y deben responder como ruta
inexistente:

```http
POST /presupuestos/{id}/recalcular-vista-previa
POST /presupuestos/{id}/recalcular
```

No existe endpoint alternativo para generación automática de líneas.
