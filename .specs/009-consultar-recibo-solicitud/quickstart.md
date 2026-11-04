# Guía de validación: consulta del recibo de una solicitud

## Prerrequisitos

- Dependencias Composer instaladas.
- Dependencias Jest instaladas en `app/backoffice/wwwroot/tests`.
- Acceso de Backoffice a una Oracle de prueba con
  `uimpadm.vprext_uxxi_recibos` disponible.
- Usuario autorizado para abrir la Ficha administrativa.
- Casos controlados para: solicitud excluida, sin recibos, recibo pendiente,
  recibo pagado, varios recibos y recibo invalidado.

No ejecutar DDL ni DML para preparar los casos. Utilizar datos de prueba ya
disponibles o dobles automatizados.

## 1. Verificación ambiental de solo lectura

Antes de implementar el mapeo definitivo:

1. Consultar el catálogo de estados y registrar los códigos de Borrador,
   Pendiente y Rechazada.
2. Inspeccionar las columnas de `uimpadm.vprext_uxxi_recibos` mediante
   `ALL_TAB_COLUMNS` o herramienta equivalente.
3. Identificar la señal explícita de anulación/invalidez y documentar por qué no
   se confunde con bloqueo, devolución o error de pago.
4. Verificar las señales inequívocas de RedSys/tarjeta y transferencia.
5. Registrar solo nombres técnicos y conclusiones; no copiar documentos,
   nombres, referencias ni otros datos personales.

Si no existe una señal inequívoca de validez, detener la implementación y volver
a aclaración/planificación. No inferirla.

## 2. Pruebas focalizadas durante el desarrollo

Ejecutar primero las clases nuevas o modificadas con el binario PHPUnit del
proyecto, por ejemplo:

```bash
vendor/bin/phpunit app/tests/Backoffice/Unit/Domain/Recibo
vendor/bin/phpunit app/tests/Backoffice/Unit/Application/Recibo
vendor/bin/phpunit app/tests/Backoffice/Unit/Infrastructure/Persistence/Mapper/Recibo
vendor/bin/phpunit app/tests/Backoffice/Unit/Infrastructure/Persistence/Oracle/Repository/Recibo
vendor/bin/phpunit app/tests/Backoffice/Unit/Infrastructure/Document
vendor/bin/phpunit app/tests/Backoffice/Unit/Presentation/Controller/Solicitud
```

Resultados mínimos:

- pago solo con fecha e importe cobrados;
- cobro parcial siempre pendiente;
- importes negativos conservados;
- recibos no válidos excluidos;
- orden descendente estable;
- URL de carta solo para pagados;
- revalidación antes de generar;
- fallos UXXI y Dompdf convertidos en resultados controlados.

## 3. Prueba JavaScript focalizada

```bash
npm --prefix app/backoffice/wwwroot/tests test -- --runTestsByPath tests/solicitudRecibosTest.js
```

Debe cubrir:

- ausencia segura del script en fichas no consultables;
- carga automática al existir el bloque;
- estado sin recibo;
- render de varios recibos y de sus estados independientes;
- omisión de campos nulos;
- botón solo en pagados;
- error y reintento sin recarga;
- descarga mediante `Blob`;
- error de carta mostrado junto al recibo.

## 4. Puerta ordinaria

```bash
composer lint:php
composer test:unit
npm --prefix app/backoffice/wwwroot/tests test -- --runTestsByPath tests/solicitudRecibosTest.js
```

No añadir PHPStan, PHPCS, suites completas, `composer check` ni `quality:check`
a esta puerta ordinaria. `quality:check` se conserva para la promoción a
producción.

## 5. Validación manual independiente

### Caso A — estado excluido

1. Abrir una solicitud en Borrador, Pendiente y Rechazada.
2. Confirmar que el bloque no existe en el DOM.
3. Confirmar en la pestaña de red que no se solicita la ruta de recibos.

### Caso B — recibo no emitido

1. Abrir una solicitud consultable sin recibos válidos.
2. Observar el indicador de carga.
3. Confirmar `Recibo no emitido` y su mensaje, nunca Pendiente de pago.

### Caso C — recibo pendiente

1. Usar un recibo sin fecha, importe cobrado o ambos.
2. Confirmar estado Pendiente de pago.
3. Verificar referencia, emisión, importe y medio cuando exista.
4. Confirmar que no aparece descarga.

### Caso D — recibo pagado

1. Usar un recibo válido con fecha e importe cobrados.
2. Confirmar estado Pagada y todos sus datos.
3. Descargar la carta.
4. Abrir el PDF y verificar identidad del alumno, solicitud, curso, declaración,
   referencia, importes, cobro, medio disponible y fecha de carta.

### Caso E — varios recibos

1. Usar una solicitud con varios recibos válidos y estados distintos.
2. Confirmar que aparecen todos, sin estado global y del más reciente al más
   antiguo.
3. Confirmar que cada botón pertenece exclusivamente a un recibo pagado.
4. Verificar que un recibo invalidado no aparece.

### Caso F — fallos y reintento

1. Simular indisponibilidad de UXXI.
2. Confirmar el mensaje y que el resto de la ficha sigue utilizable.
3. Pulsar Reintentar y observar una nueva carga sin recarga global.
4. Recuperar UXXI y confirmar que el resultado sustituye al error.
5. Simular fallo de PDF y confirmar el mensaje junto al recibo sin abandonar la
   ficha.

## 6. Evidencia

Registrar en `tasks.md` y en `.control/changelog/YYYY-MM-DD.md`:

- comandos ejecutados y resultado;
- número de pruebas y aserciones;
- conclusión de la inspección Oracle sin datos personales;
- casos manuales recorridos;
- limitaciones ambientales reales;
- estado final de cada tarea.

No marcar la feature Implementada mientras exista cualquier tarea o validación
obligatoria pendiente.

### Evidencia parcial — 2026-08-31

- Oracle: verificados por SELECT los estados `B`, `P`, `D`, `FLGINV` y las
  señales 4B sin extraer datos personales.
- PHP focalizado: todas las pruebas de Recibo ejecutadas por grupos resultaron
  correctas.
- JavaScript focalizado: 5 pruebas correctas.
- Contenedor Backoffice: compilación correcta con 248 servicios.
- PDF: generado correctamente con datos ficticios, 19.444 bytes y MIME
  `application/pdf`; revisión visual pendiente por ausencia de renderizador y
  navegador disponible.
- Suite unitaria global: 342 pruebas, 976 aserciones, 47 errores, 20 fallos, 10
  warnings y 3 omitidas por deuda previa ajena a la feature.
