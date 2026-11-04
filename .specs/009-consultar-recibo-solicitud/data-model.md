# Modelo de datos: consulta del recibo de una solicitud

## Alcance

El modelo es una proyección de solo lectura. No añade persistencia, migraciones
ni cambios a UXXI. Separa los datos externos del recibo, las reglas derivadas de
pago y la información necesaria para componer la carta.

## Solicitud para consulta de recibos

Contexto recuperado por identificador desde Preinsext.

| Campo | Tipo conceptual | Regla |
|---|---|---|
| solicitudId | cadena numérica | Obligatorio y positivo |
| estadoId | código de catálogo | Determina elegibilidad mediante códigos estables |
| alumnoDocumento | cadena | Obligatorio para consultar UXXI |
| alumnoNombre | cadena | Obligatorio para la carta |
| cursoCodigo | cadena | Obligatorio para consultar UXXI |
| cursoNombre | cadena nullable | Se muestra en la carta cuando existe |
| anyoAcademico | `YYYY-YY` | Obligatorio para consultar UXXI |

### Elegibilidad

```text
estado Borrador   -> NO CONSULTABLE
estado Pendiente  -> NO CONSULTABLE
estado Rechazada  -> NO CONSULTABLE
cualquier otro    -> CONSULTABLE
```

La decisión utiliza los códigos verificados del catálogo, no sus descripciones.
Una solicitud no consultable no produce acceso a UXXI aunque se invoque la ruta
directamente.

## ReciboMatricula

Proyección de un recibo válido recuperado desde UXXI.

| Campo | Tipo conceptual | Nulabilidad | Regla |
|---|---|---|---|
| referencia | cadena | No | Identidad dentro de la solicitud y valor para revalidar la carta |
| fechaEmision | fecha inmutable | No | Determina el orden descendente |
| importe | decimal como cadena | No | Conserva signo y dos decimales sin `float` |
| fechaCobro | fecha inmutable | Sí | Junto con importeCobrado determina pago |
| importeCobrado | decimal como cadena | Sí | `0.00` no equivale a `null` |
| medioPago | `TARJETA`, `TRANSFERENCIA` o `null` | Sí | Solo con señal UXXI inequívoca |
| valido | booleano | No | Procede de la señal explícita de UXXI |
| estadoPago | derivado | No | `PAGADA` o `PENDIENTE_PAGO` |

### Invariantes

- La referencia, fecha de emisión e importe son obligatorios para exponer el
  recibo.
- Un recibo con datos estructurales inválidos produce un fallo controlado de la
  consulta; no se completa con valores inventados.
- Solo los recibos con `valido=true` pueden salir del repositorio hacia la
  presentación.
- `PAGADA` requiere `fechaCobro != null` e `importeCobrado != null`.
- Si falta cualquiera de los dos datos de cobro, el estado es
  `PENDIENTE_PAGO`.
- El signo o valor cero de los importes no modifica por sí mismo el estado.
- El medio de pago no participa en la determinación del estado.
- Solo `PAGADA` habilita la carta.

### Orden

```text
1. fechaEmision DESC
2. referencia DESC (desempate estable)
```

## CriterioRecibosUxxi

Valor interno construido exclusivamente desde la solicitud recuperada.

| Campo | Tipo | Regla |
|---|---|---|
| anyoAcademico | cadena | No procede del cliente |
| cursoCodigo | cadena | No procede del cliente |
| alumnoDocumento | cadena | No procede del cliente |

No contiene el identificador de solicitud porque la vista UXXI no lo expone. La
solicitud actúa como raíz de autorización y de construcción del criterio.

## Estado de presentación del bloque

```text
OCULTO      -> solicitud no consultable
CARGANDO    -> petición en curso
SIN_RECIBO  -> consulta correcta sin recibos válidos
CON_DATOS   -> uno o más recibos válidos
ERROR       -> consulta fallida; acción Reintentar disponible
```

Transiciones:

```text
inicio consultable -> CARGANDO
CARGANDO -> SIN_RECIBO | CON_DATOS | ERROR
ERROR --Reintentar--> CARGANDO
CARGANDO tras reintento -> SIN_RECIBO | CON_DATOS | ERROR
```

El bloque no mantiene un estado de pago global. Cada recibo dentro de
`CON_DATOS` conserva el suyo.

## CartaConfirmacionMatriculaViewData

Proyección efímera para Twig/Dompdf.

| Campo | Tipo conceptual | Regla |
|---|---|---|
| fechaEmisionCarta | fecha | Fecha del servidor al generar |
| solicitudId | cadena | Identifica la solicitud |
| alumnoDocumento | cadena | Identifica al alumno |
| alumnoNombre | cadena | Identifica al alumno |
| cursoCodigo | cadena | Identifica el curso |
| cursoNombre | cadena nullable | Complementa el curso |
| anyoAcademico | cadena | Identifica el periodo |
| reciboReferencia | cadena | Debe coincidir con el recibo seleccionado |
| reciboImporte | decimal como cadena | Importe emitido |
| importeCobrado | decimal como cadena | Obligatorio porque el recibo está pagado |
| fechaCobro | fecha | Obligatoria porque el recibo está pagado |
| medioPago | valor nullable | Se omite si no está identificado |
| declaracionConfirmacion | clave traducible | Declara confirmada la matrícula |

### Precondiciones de generación

1. La solicitud existe y su estado permite consultar.
2. La referencia pertenece a un recibo válido de esa solicitud.
3. El recibo continúa en estado `PAGADA` al generar.
4. Los datos obligatorios de alumno, solicitud y curso están disponibles.

Si falla una precondición no se genera contenido parcial.

## GeneratedDocument

Contrato existente reutilizado para la salida en memoria.

| Campo | Valor |
|---|---|
| content | bytes PDF no vacíos |
| filename | `confirmacion-matricula-{solicitud}-{referencia}.pdf` saneado |
| mimeType | `application/pdf` |

El documento no se persiste. Su ciclo de vida termina al completar la respuesta
HTTP.

## Relaciones

```text
Solicitud 1 ── 0..N ReciboMatricula válido
Solicitud 1 ── criterio UXXI
Solicitud 1 + ReciboMatricula PAGADA ── 1 CartaConfirmacionMatriculaViewData
CartaConfirmacionMatriculaViewData ── 1 GeneratedDocument efímero
```
