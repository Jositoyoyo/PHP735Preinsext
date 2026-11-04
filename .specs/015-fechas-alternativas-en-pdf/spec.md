# Fechas alternativas en el PDF de presupuestos

## Contexto

El PDF de presupuesto utiliza actualmente las fechas normales del curso y
muestra también las columnas de horas y semanas en la sección de matrícula. Las
solicitudes pueden indicar fechas alternativas de inicio y fin del curso.

## Objetivo

Mostrar en el PDF las fechas alternativas solicitadas y ocultar las columnas de
horas y semanas cuando la solicitud utiliza ese calendario alternativo.

## Requisitos funcionales

- **RF-001**: cuando la solicitud indique que usa fechas alternativas, la
  sección de matrícula DEBE usar la fecha alternativa de inicio y la fecha
  alternativa de fin en la columna `FECHAS`.
- **RF-002**: en ese caso NO DEBEN aparecer las columnas `Nº HORAS` ni
  `Nº DE SEMANAS`.
- **RF-003**: si falta una de las fechas alternativas, la fecha ausente DEBE
  mostrarse vacía y las columnas de horas y semanas DEBEN seguir ocultas.
- **RF-004**: las fechas de alojamiento DEBEN conservar su comportamiento actual.
- **RF-005**: una solicitud sin fechas alternativas DEBE conservar las fechas,
  horas y semanas normales.
- **RF-006**: el formato de las fechas DEBE seguir siendo `dd/mm/YYYY - dd/mm/YYYY`.

## Escenarios de aceptación

### Solicitud con fechas alternativas

- Dado un presupuesto con una solicitud marcada con fechas alternativas.
- Cuando se genera el PDF.
- Entonces la matrícula muestra las fechas alternativas y no muestra horas ni
  semanas.

### Fecha alternativa incompleta

- Dada una solicitud marcada con fechas alternativas y solo una fecha informada.
- Cuando se genera el PDF.
- Entonces se muestra la fecha disponible, la otra queda vacía y las columnas de
  horas y semanas no aparecen.

### Solicitud normal

- Dada una solicitud sin fechas alternativas.
- Cuando se genera el PDF.
- Entonces se conservan las fechas normales, horas y semanas.

## Fuera de alcance

- Cambios en solicitudes, tablas Oracle, paquetes, rutas HTTP o contratos
  externos.
- Alteración de las fechas de alojamiento.
