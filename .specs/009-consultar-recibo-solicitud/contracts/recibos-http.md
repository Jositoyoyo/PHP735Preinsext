# Contrato HTTP: recibos de matrícula de una solicitud

## Convenciones

- Rutas internas del Backoffice, protegidas por su sesión y autorización
  vigentes.
- Operaciones GET, de solo lectura e idempotentes.
- Fechas JSON en `YYYY-MM-DD`; importes como cadenas decimales con punto y dos
  posiciones. La presentación local se aplica en el cliente.
- Las referencias incluidas en rutas deben codificarse como segmentos URL.
- Los errores no exponen SQL, nombres de columnas, excepciones ni datos internos
  de UXXI.

## Consultar recibos

```http
GET /solicitudes/{solicitudId}/recibos
Accept: application/json
```

### Entrada

| Parámetro | Ubicación | Regla |
|---|---|---|
| solicitudId | ruta | Identificador positivo de la solicitud |

El servidor obtiene estado, año académico, curso y documento del alumno desde
la solicitud. No acepta esos valores desde query string ni cuerpo.

### Respuesta con recibos — 200

```json
{
  "success": true,
  "items": [
    {
      "reference": "2026177886763",
      "status": "PENDING_PAYMENT",
      "issuedAt": "2026-08-27",
      "amount": "-108.00",
      "collectedAt": null,
      "collectedAmount": null,
      "paymentMethod": null,
      "letterUrl": null
    },
    {
      "reference": "20261773542133",
      "status": "PAID",
      "issuedAt": "2026-04-15",
      "amount": "130.50",
      "collectedAt": "2026-04-15",
      "collectedAmount": "130.50",
      "paymentMethod": "CARD",
      "letterUrl": "/solicitudes/19/recibos/20261773542133/carta"
    }
  ]
}
```

Reglas:

- `items` solo contiene recibos que UXXI considere válidos.
- El orden es `issuedAt` descendente y referencia descendente como desempate.
- `status=PAID` solo cuando `collectedAt` y `collectedAmount` son no nulos.
- Cualquier combinación parcial usa `PENDING_PAYMENT`.
- `paymentMethod` admite `CARD`, `BANK_TRANSFER` o `null`.
- `letterUrl` solo es no nula para `PAID`.
- El signo del importe no elimina el recibo ni cambia por sí solo el estado.

### Respuesta sin recibos válidos — 200

```json
{
  "success": true,
  "items": []
}
```

El cliente presenta `Recibo no emitido` y el mensaje funcional aprobado.

### Errores

#### Solicitud inválida o inexistente — 404

```json
{
  "success": false,
  "message": "No se ha encontrado la solicitud."
}
```

#### Estado no consultable — 422

```json
{
  "success": false,
  "message": "El estado de la solicitud no permite consultar recibos."
}
```

La ruta mantiene esta defensa aunque el bloque no se renderice en esos estados.

#### UXXI no disponible o datos estructurales inválidos — 503

```json
{
  "success": false,
  "message": "No ha sido posible consultar la información de pago en este momento. Inténtelo de nuevo más tarde."
}
```

El cliente muestra el botón `Reintentar`. Una nueva pulsación repite el mismo
contrato y sustituye el estado anterior del bloque.

## Descargar carta de confirmación

```http
GET /solicitudes/{solicitudId}/recibos/{referencia}/carta
Accept: application/pdf
```

### Entrada

| Parámetro | Ubicación | Regla |
|---|---|---|
| solicitudId | ruta | Identificador positivo |
| referencia | ruta | Referencia exacta del recibo seleccionado |

El cliente no envía estado, importes, fechas ni datos del alumno. El servidor
reconsulta la solicitud y los recibos válidos y exige que la referencia siga
pagada.

### Éxito — 200

```http
Content-Type: application/pdf
Content-Disposition: attachment; filename="confirmacion-matricula-19-20261773542133.pdf"
```

El cuerpo contiene un PDF no vacío con:

- identificación del alumno;
- solicitud y curso;
- declaración de matrícula confirmada;
- referencia, importe e importe cobrado;
- fecha de cobro;
- medio de pago cuando esté identificado;
- fecha de emisión de la carta.

### Errores

- **404**: solicitud o referencia no encontrada dentro de sus recibos válidos.
- **409**: recibo existente pero ya no pagado, o solicitud en estado no
  consultable.
- **503**: UXXI no disponible, datos obligatorios incompletos o fallo al generar
  el PDF.

Para errores, la respuesta será JSON:

```json
{
  "success": false,
  "message": "No ha sido posible generar la carta de confirmación de matrícula."
}
```

El cliente solicita la descarga con `fetch`; si no recibe PDF correcto, muestra
el mensaje junto al recibo y no abandona la Ficha administrativa.

## Compatibilidad y seguridad

- No se modifica ninguna ruta existente.
- No se persisten cartas ni recibos.
- La autorización de la Ficha administrativa se conserva en ambas rutas.
- La referencia se busca solo dentro del conjunto obtenido desde la solicitud;
  nunca sirve para una consulta global de recibos.
- Todos los valores se escapan en Twig y se insertan en la interfaz mediante
  APIs de texto, no como HTML recibido de UXXI.
