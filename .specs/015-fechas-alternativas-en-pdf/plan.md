# Plan técnico: fechas alternativas en el PDF

## Datos y proyección

- Reutilizar `SolicitudDetailReadModel::getOtraFecha()` como indicador de
  fechas alternativas, normalizado mediante comparación `S` sin distinguir
  mayúsculas ni espacios.
- Para matrícula alternativa, proyectar directamente
  `getOtraFechaInicio()` y `getOtraFechaFin()`, sin sustituir una fecha ausente
  por la fecha normal.
- Mantener la proyección actual para alojamiento y para solicitudes normales.

## Perfil de columnas

- Añadir el perfil interno `matricula_alternativa` al
  `PresupuestoPdfViewDataFactory`.
- El perfil normal `matricula` seguirá renderizando fechas, horas, semanas e
  importe.
- El perfil alternativo renderizará fechas e importe; el subtotal usará dos
  columnas de concepto/fechas más importe.
- No se modifica la firma pública del read model; únicamente se añade un valor
  permitido al perfil interno existente.

## Validación

- Ampliar las pruebas unitarias de la fábrica para fechas completas y parciales.
- Ampliar las pruebas de Twig/PDF para confirmar la ausencia de horas y semanas
  y el `colspan` del subtotal.
- Ejecutar PHPUnit de la fábrica y de las vistas PDF, junto con la validación
  estática aplicable.
