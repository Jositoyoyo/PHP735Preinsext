# Contrato de presentación: PDF de presupuesto

## Propósito

Definir la entrada de composición y la salida observable del documento emitido
sin cambiar el contrato HTTP de descarga ni el ciclo de vida del presupuesto.

## Precondiciones

- El presupuesto existe, está bloqueado para emisión y tiene al menos una línea.
- El número y la fecha de emisión ya han sido asignados.
- Cada línea tiene uno de los cuatro conceptos aprobados o carece de concepto
  por ser legacy.
- Existe un detalle de solicitud correspondiente al `solicitudId`.
- Los importes y el total ya han sido calculados por el dominio.

## Entrada al generador

El generador recibe un único `PresupuestoPdfViewData` completo. No consulta
Oracle, no modifica el presupuesto y no recibe datos sin normalizar del
navegador.

La entrada contiene:

- identidad y fecha del documento;
- locale;
- destinatario y dirección postal;
- curso, año y metadatos temporales;
- secciones no vacías con líneas y subtotales;
- total general y moneda.

## Estructura visible

El orden de bloques es:

1. Identidad gráfica institucional.
2. Dirección del destinatario.
3. Título «Confirmación de reserva» y curso/año.
4. Fecha de emisión.
5. Saludo e introducción.
6. Secciones económicas presentes.
7. Total general.
8. Forma de pago y datos bancarios.
9. Instrucciones posteriores al pago y despedida.

Los valores ilustrativos de la referencia se sustituyen por los datos de la
entrada. Los recursos gráficos se incorporan localmente y no dependen de red.

## Secciones económicas

| Concepto | Columnas |
|---|---|
| Matrícula | Concepto, Fechas, Nº horas, Nº semanas, Importe curso |
| Alojamiento | Concepto, Fechas, Importe |
| Día extra | Concepto, Fechas, Importe |
| Otro | Concepto, Importe |

Reglas:

- una sección solo aparece si contiene líneas;
- cada línea aparece exactamente una vez;
- una línea legacy sin concepto aparece en Otro solo en el documento y no se
  modifica en persistencia;
- el orden de líneas conserva el presupuesto;
- cada sección termina con su subtotal;
- Matrícula muestra fechas, horas y semanas una vez, junto a su primera línea;
- los importes se presentan en EUR con dos decimales;
- el total general aparece una sola vez tras la última sección.

## Paginación

- El documento puede ocupar cualquier número de páginas necesario.
- Una línea de tabla no se divide entre páginas.
- Una tabla continuada repite su encabezado.
- No se omiten ni truncan líneas para reducir páginas.
- Total, pago y despedida aparecen después de todas las secciones y una sola vez.
- Cada página conserva márgenes que evitan recortes.

## Salida

- MIME: `application/pdf`.
- Papel: A4 vertical.
- Codificación de origen: UTF-8.
- Nombre: conserva el patrón vigente basado en número y versión.
- Contenido: binario no vacío iniciado por una cabecera PDF válida.

El documento sigue almacenándose y descargándose mediante los contratos
existentes.

## Errores

La generación falla sin producir un documento persistente cuando:

- falta el detalle de solicitud;
- falta número o fecha de emisión;
- una línea contiene un código no nulo desconocido;
- la suma exacta de secciones no coincide con el total;
- no puede leerse un recurso gráfico local;
- Dompdf devuelve contenido vacío o lanza un error.

El caso de uso conserva su compensación: si ya se creó un archivo antes de un
fallo posterior, lo elimina y revierte la operación.

## Seguridad y compatibilidad

- Twig escapa destinatario, dirección, curso y descripciones.
- No se habilitan recursos remotos.
- No se exponen rutas internas, excepciones ni datos técnicos en la respuesta.
- No cambian ruta HTTP, autorización, almacenamiento, descarga, envío ni PDF
  históricos.
- Español e inglés continúan seleccionándose mediante el locale del presupuesto.
