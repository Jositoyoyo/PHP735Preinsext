# Plan de implementación: presentación del PDF de presupuestos

**Feature**: `007-modificar-pdf-presupuestos` | **Fecha**: 2026-08-06 |
**Spec**: [spec.md](./spec.md)

## Resumen

Sustituir la composición mínima del PDF actual por la carta institucional de la
referencia, conservando Dompdf, Twig, A4 vertical y el flujo vigente de emisión,
almacenamiento, descarga y envío.

El cambio será incremental: aplicación compondrá un modelo de lectura específico
con el presupuesto y el detalle ya disponible de la solicitud y agrupará sus
líneas por concepto; infraestructura lo convertirá en PDF; Twig recorrerá las
secciones recibidas y aplicará los perfiles de columnas acordados. No se
modificarán dominio económico, cálculos, Oracle, rutas ni JavaScript.

## Contexto técnico

- **Lenguaje**: PHP 7.3/7.4.
- **Framework**: Symfony 5.4, Twig y traducciones YAML existentes.
- **PDF**: `dompdf/dompdf` 2.0.8, A4 vertical y salida UTF-8.
- **Persistencia**: Oracle 19c mediante los repositorios existentes; esta
  feature no cambia consultas, esquema ni datos.
- **Datos de presentación**: `Presupuesto` aporta instantáneas, líneas e
  importes; `SolicitudDetailReadModel` aporta domicilio, país, horas y semanas.
- **Pruebas**: PHPUnit 8 para aplicación, generador y renderizado Twig
  focalizado.
- **Calidad de desarrollo**: `composer lint:php`, `composer test:unit` y una
  prueba de integración Twig/PDF dirigida, justificada por RNF-001 y RNF-002.
- **Ejecución**: entorno local o contenedor `php735`, con raíz de proyecto
  `/datos/apps/html/preinsext` en el contenedor.
- **Estado de la spec**: Borrador sin aclaraciones pendientes. La planificación
  puede completarse, pero no se iniciará implementación hasta su aprobación y
  la transición de estado correspondiente.
- **Dependencia previa**: la agrupación usa `conceptoPresupuesto` introducido por
  la feature 006. El prerrequisito Oracle feature 006/T027 continúa pendiente
  de autorización; la
  aceptación con datos persistidos requiere que ese contrato esté disponible
  en el entorno de validación.
- **Limitación de herramientas**: `pdfinfo` y `pdftoppm` no están instalados en
  el host ni en `php735`; el renderizado PNG exigido para QA requerirá Poppler o,
  si no se autoriza su instalación, revisión humana del PDF en un visor local.

## Comprobación constitucional

### Antes del diseño

- [x] El alcance procede exclusivamente de [spec.md](./spec.md).
- [x] No existen aclaraciones funcionales materiales pendientes.
- [x] Se conserva PHP 7.3/7.4, Symfony 5.4, Twig y Dompdf existentes.
- [x] La obtención de datos permanece en aplicación y el renderizado en
  infraestructura/presentación.
- [x] No se alteran cálculos, estados, envío, historial ni contratos HTTP.
- [x] No existe impacto Oracle, DDL, DML, migración ni necesidad de rollback de
  datos.
- [x] Las pruebas previstas son proporcionales al riesgo visual y documental.
- [x] La implementación registrará sus cambios en
  `.control/changelog/2026-08-06.md`.

### Después del diseño

- [x] Cada ruta prevista está enumerada para trasladarla a `tasks.md`.
- [x] El modelo de presentación es de solo lectura y no modifica el agregado.
- [x] Los importes y subtotales conservan aritmética decimal exacta.
- [x] Los datos de solicitud se obtienen mediante una abstracción de aplicación
  existente y no desde Twig ni desde el generador.
- [x] Los recursos gráficos serán locales; no se habilitan URLs remotas en
  Dompdf.
- [x] El escape automático de Twig y la localización ES/EN se conservan.
- [x] Los saltos de página, repetición de cabeceras y filas indivisibles quedan
  cubiertos por pruebas y QA visual.
- [x] La puerta ordinaria no incorpora suites completas, PHPStan, PHPCS,
  `composer check` ni `quality:check`.

**Resultado del gate**: superado para planificación. No hay excepciones ni
clarificaciones técnicas abiertas. La implementación queda condicionada a la
aprobación de la spec; la validación con categorías persistidas depende además
del cierre operativo de la feature 006.

## Análisis del sistema existente

### Generación y ciclo de vida

- `IssuePresupuestoUseCase` emite el agregado dentro de una transacción, llama a
  `PresupuestoPdfGeneratorInterface`, almacena el binario, registra el documento
  y guarda el presupuesto. Si falla después de almacenar, elimina el archivo.
- `DompdfPresupuestoGenerator` recibe únicamente `Presupuesto`, renderiza
  `@backoffice/pages/presupuesto/pdf/index.html.twig`, fija A4 vertical y crea el
  nombre de archivo vigente.
- Descarga y envío consumen el documento almacenado; no necesitan cambiar si la
  emisión conserva el mismo MIME, nombre y almacenamiento.

### Datos disponibles

- `Presupuesto` ya contiene número, versión, idioma, año académico, nombre y
  correo del destinatario, curso, fechas de curso y alojamiento, líneas,
  subtotal, total y fecha de emisión.
- `PresupuestoLinea` ya conserva descripción, cantidad, precio, importe y
  `conceptoPresupuesto`, suficiente para agrupar sin consultar tasas.
- El presupuesto no contiene domicilio, país, horas ni semanas.
  `SolicitudDetailReadModel` sí ofrece nombre completo, domicilio, código
  postal, provincia, país, horas, semanas y datos de alojamiento/curso.
- `SolicitudDetailRepositoryInterface` y su implementación Oracle ya están
  registrados y son utilizados por otros casos de uso de presupuestos.

### Presentación actual

- El PDF actual tiene cuatro parciales: cabecera simple, una tabla común de
  líneas, totales y una condición breve.
- `_styles.html.twig` solo define tipografía básica, tabla genérica y totales;
  no existen identidad visual, dirección postal, grupos, forma de pago ni
  reglas explícitas de paginación.
- Las traducciones ES/EN mantienen el contrato bilingüe del presupuesto.
- `app/backoffice/wwwroot/img/logo.jpg` contiene la identidad institucional
  completa, pero la referencia separa palabra y símbolo en extremos opuestos;
  se necesitan dos recursos locales específicos para ese encabezado.

### Pruebas y limitaciones

- `IssuePresupuestoUseCaseTest` cubre emisión, persistencia y rechazo de un
  borrador vacío, pero el mock del generador solo recibe el presupuesto.
- `PresupuestoLifecycleViewsTest` valida sintaxis y ausencia de campos retirados,
  no la estructura del PDF ni los perfiles de columnas.
- No existe una prueba del generador Dompdf de presupuestos.
- Poppler no está disponible actualmente; una inspección textual no sustituye
  la validación visual requerida por la spec.

## Diseño propuesto

### 1. Modelo de lectura del documento

- Crear `PresupuestoPdfViewData` en aplicación como contrato inmutable de solo
  lectura para Twig/Dompdf.
- Crear `PresupuestoPdfViewDataFactory`, que reciba `Presupuesto` emitido y
  `SolicitudDetailReadModel`, componga encabezado, destinatario, datos de curso,
  fechas, secciones y total sin mutar ninguna entrada.
- El presupuesto será autoritativo para número, versión, idioma, instantánea de
  curso/alojamiento, líneas e importes. El detalle de solicitud completará
  domicilio, código postal, provincia, país, horas y semanas.
- La fecha del documento será `fechaEmision`, fijada por el caso de uso antes de
  construir el modelo.
- Los rangos se conservarán como fechas y se formatearán en Twig según el
  idioma; no se almacenarán textos formateados ni se modificarán snapshots.

### 2. Agrupación y perfiles de tabla

- La factoría agrupará por `MATRICULA`, `ALOJAMIENTO`, `DIA_EXTRA` y `OTRO` y
  conservará el orden de línea dentro de cada grupo.
- El orden de secciones será Matrícula, Alojamiento, Día extra y Otro, extensión
  natural del orden visible de la referencia. Los grupos vacíos no se crearán.
- Cada sección llevará código, clave de título, perfil de columnas, líneas y
  subtotal calculado con `Decimal`, sin alterar el total del presupuesto.
- Matrícula usará Concepto, Fechas, Nº de horas, Nº de semanas e Importe curso.
  Los metadatos de curso se mostrarán una vez en la primera línea de la sección,
  como en la referencia; las líneas adicionales conservarán descripción e
  importe sin duplicar esos metadatos.
- Alojamiento y Día extra usarán Concepto, Fechas e Importe. Sus fechas proceden
  de la instantánea de alojamiento del presupuesto, con el detalle de solicitud
  solo como respaldo cuando la instantánea sea nula.
- Otro usará Concepto e Importe.
- Las líneas actuales con concepto reconocido conservarán su grupo. Una línea
  legacy sin concepto se mostrará en Otro únicamente como fallback de
  presentación, sin persistir ni inferir una nueva clasificación. Un código no
  nulo desconocido seguirá tratándose como error y nunca se omitirá.

### 3. Orquestación de emisión

- `IssuePresupuestoUseCase` incorporará
  `SolicitudDetailRepositoryInterface` y `PresupuestoPdfViewDataFactory`.
- Dentro de la transacción, después de bloquear y emitir el presupuesto,
  resolverá el detalle de su solicitud, construirá el modelo y lo entregará al
  generador.
- Si el detalle no existe o el modelo recibe un código no nulo desconocido, la
  operación seguirá el fallo controlado vigente: no guardará cambios, no
  registrará documento y eliminará cualquier archivo que se hubiera creado.
- `PresupuestoPdfGeneratorInterface` pasará a recibir
  `PresupuestoPdfViewData`; es su único consumidor productivo y el cambio evita
  que infraestructura consulte Oracle.
- Nombre, MIME, almacenamiento, descarga, correo e historial no cambian.

### 4. Renderizado institucional

- `DompdfPresupuestoGenerator` seguirá usando Dompdf 2.0.8, A4 vertical y
  UTF-8. Convertirá los dos recursos gráficos locales a URI de datos antes de
  renderizar, sin activar acceso remoto.
- Crear recursos separados `uimp-wordmark.jpg` y `uimp-symbol.jpg` a partir de
  la identidad institucional ya incluida, para reproducir la disposición de la
  referencia sin depender de red.
- `_header.html.twig` contendrá identidad, dirección del destinatario, título,
  curso/año, fecha, saludo e introducción.
- `_lines.html.twig` recorrerá secciones y escogerá el perfil de columnas
  declarado por el modelo; no recalculará grupos ni subtotales.
- `_totals.html.twig` mostrará el total general una sola vez.
- `_conditions.html.twig` incorporará forma de pago, tabla bancaria,
  instrucciones y despedida institucional.
- `_styles.html.twig` definirá márgenes A4, tipografía, colores, bordes,
  alineación, anchos y reglas compatibles con Dompdf:
  `thead { display: table-header-group; }` y
  `tr { page-break-inside: avoid; }`. Los bloques finales permanecerán después
  de las secciones sin forzar todo el documento a una página.

### 5. Localización y salida segura

- Añadir etiquetas y textos institucionales a `messages.es.yaml` y su
  equivalente inglés a `messages.en.yaml`, preservando `presupuesto.idioma`.
- Mantener escape automático para nombre, dirección, curso y descripción de
  líneas. No introducir `raw` para datos del solicitante ni del presupuesto.
- Las cifras usarán la moneda y los importes ya normalizados; la vista solo
  aplicará formato de presentación.
- Los datos bancarios e institucionales serán literales de traducción
  versionados, no configuración remota ni secretos de entorno.

### 6. Compatibilidad y despliegue

- No se modifica Oracle, el agregado, la persistencia, los contratos HTTP, el
  almacenamiento ni los documentos ya emitidos.
- Los PDF históricos almacenados permanecen intactos. Solo nuevas emisiones
  usarán la presentación actualizada.
- El código depende de que las líneas nuevas dispongan de
  `conceptoPresupuesto`; la feature 006 debe estar operativa en el entorno antes
  de validar casos reales con las cuatro categorías.
- La reversión consiste en desplegar la versión anterior de aplicación; no hay
  migración ni datos que revertir.

## Estructura afectada

```text
app/backoffice/
├── Application/
│   ├── Abstractions/Document/PresupuestoPdfGeneratorInterface.php
│   ├── ReadModel/Presupuesto/PresupuestoPdfViewData.php
│   ├── ReadModel/Presupuesto/PresupuestoPdfSectionViewData.php
│   ├── ReadModel/Presupuesto/PresupuestoPdfLineViewData.php
│   ├── Service/Presupuesto/PresupuestoPdfViewDataFactory.php
│   └── UseCase/Presupuesto/Issue/IssuePresupuestoUseCase.php
├── Infrastructure/Document/DompdfPresupuestoGenerator.php
├── Presentation/
│   ├── Bootstrap/Services/services.php
│   ├── Translations/
│   │   ├── messages.es.yaml
│   │   └── messages.en.yaml
│   └── Views/pages/presupuesto/pdf/
│       ├── index.html.twig
│       ├── _header.html.twig
│       ├── _lines.html.twig
│       ├── _totals.html.twig
│       ├── _conditions.html.twig
│       └── _styles.html.twig
└── wwwroot/img/presupuesto/
    ├── uimp-wordmark.jpg
    └── uimp-symbol.jpg

app/tests/Backoffice/
├── Unit/
│   ├── Application/Presupuesto/
│   │   ├── IssuePresupuestoUseCaseTest.php
│   │   ├── PresupuestoPdfViewDataFactoryTest.php
│   │   └── PresupuestoTestFactory.php
│   └── Infrastructure/Document/DompdfPresupuestoGeneratorTest.php
└── Integration/Presentation/Views/
    ├── PresupuestoLifecycleViewsTest.php
    └── PresupuestoPdfViewTest.php

specs/007-modificar-pdf-presupuestos/
├── spec.md
├── plan.md
├── research.md
├── data-model.md
├── quickstart.md
├── contracts/presupuesto-pdf.md
└── checklists/requirements.md

.github/copilot-instructions.md
.specify/feature.json
.control/changelog/2026-08-06.md
```

Si durante implementación aparece otro consumidor imprescindible, se añadirá
primero una tarea y se actualizará esta estructura antes de modificarlo.

## Estrategia de datos

- No hay nuevas entidades persistidas, tablas, columnas, consultas ni
  migraciones.
- `PresupuestoPdfViewData` y sus secciones son proyecciones efímeras creadas en
  memoria durante la emisión.
- Líneas, precios e importes proceden exclusivamente de la instantánea del
  presupuesto bloqueado para emisión.
- El detalle actual de solicitud solo completa datos no persistidos en el
  presupuesto: dirección, país, horas y semanas.
- Los subtotales por sección se suman con `Decimal`; el total general se toma
  del presupuesto y se comprueba en pruebas contra la suma de secciones.
- El documento almacenado sigue siendo el binario final inmutable asociado a la
  versión emitida.
- No se ejecutará ninguna operación Oracle durante planificación o
  implementación de esta feature fuera de las lecturas ya realizadas por el
  flujo vigente.

## Estrategia de pruebas

- **Aplicación**: agrupación de uno y cuatro conceptos, fallback visual de
  líneas legacy sin concepto, omisión de vacíos,
  perfiles de columnas, orden estable, subtotales, dirección, horas/semanas,
  fechas, clasificación desconocida y uso de la fecha de emisión.
- **Caso de uso**: obtiene la solicitud, entrega el modelo al generador,
  conserva emisión/almacenamiento y revierte cuando falta la solicitud o falla
  la composición.
- **Generador**: produce `%PDF-`, conserva nombre/MIME, usa A4 vertical, carga
  recursos locales y rechaza salida vacía sin habilitar recursos remotos.
- **Twig dirigida**: sintaxis de todos los parciales, estructura de encabezado,
  columnas por perfil, ausencia de grupos vacíos, total y pago una sola vez,
  `thead` repetible y filas indivisibles.
- **Regresión**: `PresupuestoLifecycleViewsTest` sigue garantizando que no
  reaparecen avisos, descuentos ni atributos retirados.
- **Visual**: generar casos de una página, cuatro conceptos y varias páginas;
  renderizar todas las páginas a PNG con Poppler e inspeccionar logotipos,
  alineación, cortes, cabeceras repetidas, totales y despedida. Si Poppler sigue
  ausente, la revisión humana en un visor PDF será una limitación explícita y no
  se declarará validación visual automatizada.
- **JavaScript**: no aplica; no se modifica código de navegador.

## Validación

Puerta ordinaria de desarrollo:

```bash
composer lint:php
composer test:unit
```

La spec exige validar el renderizado, por lo que se añade solo la prueba de
integración focalizada:

```bash
vendor/bin/phpunit app/tests/Backoffice/Integration/Presentation/Views/PresupuestoPdfViewTest.php
```

Validación visual, después de descargar los casos en `tmp/pdfs/` y cuando
Poppler esté disponible:

```bash
pdfinfo tmp/pdfs/presupuesto-una-pagina.pdf
pdftoppm -png tmp/pdfs/presupuesto-una-pagina.pdf tmp/pdfs/presupuesto-una-pagina
pdfinfo tmp/pdfs/presupuesto-multipagina.pdf
pdftoppm -png tmp/pdfs/presupuesto-multipagina.pdf tmp/pdfs/presupuesto-multipagina
```

No se incluyen PHPStan, PHPCS, suites completas, funcionales,
`composer check` ni `quality:check`. La puerta completa se mantiene para
promoción/producción.

## Despliegue y reversión

1. Aprobar la spec, generar `tasks.md` e implementar únicamente sus tareas.
2. Confirmar que el entorno objetivo dispone del contrato de categorías de la
   feature 006; su DDL pendiente requiere autorización separada y no forma parte
   de esta iniciativa.
3. Ejecutar lint, unitarias, prueba Twig/PDF focalizada y revisión visual.
4. Registrar resultados y limitaciones en `.control/changelog/2026-08-06.md`.
5. Desplegar aplicación mediante la tarea pública autorizada de Deployer; no
   ejecutar migraciones.
6. Verificar una emisión, descarga y envío controlados sin alterar históricos.
7. Ante un fallo, usar el rollback autorizado de Deployer a la versión anterior;
   los PDF ya almacenados y Oracle permanecen intactos.

## Riesgos y mitigaciones

| Riesgo | Impacto | Mitigación |
|---|---|---|
| Falta el detalle de solicitud durante emisión | Documento incompleto o estado parcial | Abortar dentro de la transacción y conservar la limpieza vigente de archivos |
| Usar datos actuales donde existe snapshot | Un PDF no representa la versión emitida | Priorizar siempre presupuesto para curso, fechas, líneas e importes |
| Línea legacy sin concepto | Emisión bloqueada o línea omitida | Mostrarla en Otro solo en la proyección, sin modificar datos |
| Código no nulo desconocido | Línea omitida y total visual incoherente | Rechazar el modelo; nunca descartar líneas silenciosamente |
| Subtotales calculados con coma flotante | Diferencias monetarias | Reutilizar `Decimal` y contrastar suma de secciones con total |
| Recursos remotos o rutas no accesibles | Logotipos ausentes en producción | Recursos locales convertidos a URI de datos por el generador |
| CSS no soportado por Dompdf | Cortes, cabeceras no repetidas o solapamientos | CSS 2.1 conservador, pruebas focalizadas y revisión visual multipágina |
| Descripciones largas | Filas cortadas o tablas deformadas | Anchos definidos, ajuste de texto y `page-break-inside: avoid` |
| Poppler ausente | No hay evidencia PNG automatizada | Instalarlo con autorización o registrar revisión humana explícita |
| Feature 006 no operativa en Oracle | No pueden persistirse categorías para aceptación real | Tratar feature 006/T027 como prerrequisito externo, sin ejecutarlo desde esta feature |
| Cambiar traducciones solo en español | Regresión del idioma inglés vigente | Actualizar y probar ES/EN en paralelo |

## Excepciones constitucionales

Ninguna. La prueba de integración focalizada está justificada por los requisitos
explícitos de fidelidad visual y paginación; no incorpora una suite completa a
la puerta ordinaria.
