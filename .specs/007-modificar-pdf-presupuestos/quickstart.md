# Guía de validación: presentación del PDF de presupuestos

## Objetivo

Comprobar composición, agrupación, paginación, compatibilidad y fidelidad visual
del nuevo PDF sin ejecutar cambios Oracle ni desplegar a producción.

## Prerrequisitos

- Feature 007 aprobada y tareas de implementación completadas.
- Dependencias de Composer instaladas.
- Runtime PHP 7.3/7.4 del proyecto o contenedor `php735`.
- Contrato de `conceptoPresupuesto` de la feature 006 disponible para los casos
  con categorías persistidas.
- Dos presupuestos controlados en desarrollo:
  - uno breve con Matrícula y Alojamiento;
  - otro con los cuatro conceptos y suficientes líneas para varias páginas.
- Para renderizar PNG, `pdfinfo` y `pdftoppm` de Poppler. Actualmente no están
  disponibles ni en el host ni en `php735`; su instalación requiere el flujo de
  autorización del entorno.

## 1. Validación estática y unitaria

Desde la raíz:

```bash
composer lint:php
composer test:unit
```

Resultados esperados:

- no hay errores de sintaxis;
- composición, grupos, subtotales y errores superan sus unitarias;
- emisión sigue almacenando el PDF y revierte ante fallos;
- cualquier bloqueo legacy ajeno se registra sin ocultarlo ni sustituir la
  puerta por una suite más amplia.

## 2. Prueba focalizada de presentación

```bash
vendor/bin/phpunit app/tests/Backoffice/Integration/Presentation/Views/PresupuestoPdfViewTest.php
```

Debe comprobar:

- sintaxis de todos los parciales Twig;
- estructura de encabezado, secciones, total, pago y despedida;
- perfiles de columnas de Matrícula, Alojamiento, Día extra y Otro;
- omisión de secciones vacías;
- fallback en Otro para una línea legacy sin concepto, sin mutar el presupuesto;
- escape de datos externos;
- cabeceras de tabla repetibles y filas indivisibles;
- generación de un binario PDF no vacío.

## 3. Caso breve

1. Emitir en desarrollo un presupuesto con Matrícula y Alojamiento.
2. Descargarlo a `tmp/pdfs/presupuesto-una-pagina.pdf`.
3. Confirmar que el nombre y MIME conservan el contrato vigente.
4. Verificar que aparecen, en orden:
   - identidad institucional;
   - destinatario y dirección;
   - título, curso/año y fecha;
   - saludo e introducción;
   - Matrícula y Alojamiento con subtotales;
   - total general;
   - pago, instrucciones y despedida.
5. Confirmar que Día extra y Otro no aparecen si están vacíos.

## 4. Cuatro conceptos

1. Emitir un presupuesto con Matrícula, Alojamiento, Día extra y Otro.
2. Confirmar que cada línea aparece una sola vez.
3. Confirmar columnas:
   - Matrícula: Concepto, Fechas, Nº horas, Nº semanas, Importe curso;
   - Alojamiento: Concepto, Fechas, Importe;
   - Día extra: Concepto, Fechas, Importe;
   - Otro: Concepto, Importe.
4. Confirmar que cada subtotal coincide con sus líneas y que la suma coincide
   con el total general.

## 5. Caso multipágina

1. Emitir el presupuesto largo y guardarlo en
   `tmp/pdfs/presupuesto-multipagina.pdf`.
2. Comprobar que ninguna línea está dividida, truncada u omitida.
3. Comprobar que cada continuación de tabla repite encabezados.
4. Comprobar que total, pago y despedida aparecen una sola vez, después de la
   última sección.
5. Usar descripciones largas, dirección extensa y caracteres acentuados para
   verificar ajuste y glifos.

## 6. Renderizado visual con Poppler

Cuando Poppler esté disponible:

```bash
pdfinfo tmp/pdfs/presupuesto-una-pagina.pdf
pdftoppm -png tmp/pdfs/presupuesto-una-pagina.pdf tmp/pdfs/presupuesto-una-pagina
pdfinfo tmp/pdfs/presupuesto-multipagina.pdf
pdftoppm -png tmp/pdfs/presupuesto-multipagina.pdf tmp/pdfs/presupuesto-multipagina
```

Inspeccionar todas las imágenes generadas y compararlas con
`support/prompts/007-modificar-pdf-presupuestos/007-01.png`.

Rechazar la validación si existe:

- texto, cifra o logotipo recortado;
- solapamiento;
- borde roto o celda ilegible;
- sección vacía;
- encabezado no repetido;
- línea dividida;
- bloque final antes de líneas pendientes;
- glifo incorrecto o cuadrado negro.

Si Poppler no puede instalarse, abrir ambos PDF en un visor local, revisar todas
las páginas y registrar expresamente que la evidencia fue manual. No afirmar
que se realizó renderizado PNG.

## 7. Regresión del ciclo de vida

En un entorno de desarrollo controlado:

1. Emitir el presupuesto.
2. Descargar el documento almacenado.
3. Enviar el documento al destinatario de prueba.
4. Confirmar que descarga y correo usan el mismo binario y nombre.
5. Confirmar que un PDF histórico previo no se regenera ni cambia.
6. Simular fallo de composición y comprobar que no queda presupuesto emitido,
   registro documental ni archivo huérfano.

## 8. Cierre

Registrar comandos, resultados, revisión visual y limitaciones en las tareas de
la feature y en `.control/changelog/2026-08-06.md`. Eliminar de `tmp/pdfs/` los
artefactos de QA cuando dejen de ser necesarios.
