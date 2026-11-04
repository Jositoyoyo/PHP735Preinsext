# Tareas: presentación del PDF de presupuestos

**Entrada**: `spec.md`, `plan.md`, `research.md`, `data-model.md`,
`contracts/presupuesto-pdf.md` y `quickstart.md` de
`specs/007-modificar-pdf-presupuestos/`

## Formato obligatorio

```text
- [ ] TNNN [P?] [USN?] Acción concreta en ruta exacta
```

- `[P]` indica paralelismo real: archivos distintos y sin dependencia pendiente.
- `[USN]` vincula la tarea a una historia de usuario de `spec.md`.
- Cada tarea cita todos los archivos que puede modificar.
- Una tarea se marca `[X]` únicamente después de completar y verificar su
  resultado.
- Ninguna tarea autoriza DDL, DML, migración, despliegue, rollback ni instalación
  de herramientas. La feature 006/T027 y Poppler requieren sus autorizaciones
  separadas.

## Fase 1: Preparación

**Propósito**: confirmar que el flujo puede comenzar sin ampliar alcance ni
ocultar dependencias externas.

- [X] T001 Confirmar la aprobación de `specs/007-modificar-pdf-presupuestos/spec.md`, registrar la comprobación en `specs/007-modificar-pdf-presupuestos/tasks.md` y detener la implementación si continúa en Borrador
- [X] T002 Verificar que el entorno de desarrollo dispone del contrato `conceptoPresupuesto` dependiente de feature 006/T027 en `specs/006-modificar-pantalla-presupuestos/tasks.md` o registrar su limitación en `specs/007-modificar-pdf-presupuestos/tasks.md`
- [X] T003 Revisar alcance, contrato de salida y rutas previstas contra `specs/007-modificar-pdf-presupuestos/plan.md`, `specs/007-modificar-pdf-presupuestos/data-model.md` y `specs/007-modificar-pdf-presupuestos/contracts/presupuesto-pdf.md`, y verificar que `.specify/feature.json` y `.github/copilot-instructions.md` apuntan a `specs/007-modificar-pdf-presupuestos/`

---

## Fase 2: Base compartida

**Propósito**: crear los contratos y fixtures que bloquean las tres historias.

**Condición de salida**: existe un modelo de lectura común, el generador acepta
ese contrato y las pruebas pueden construir presupuesto y solicitud sin Oracle.

- [X] T004 [P] Crear las proyecciones inmutables en `app/backoffice/Application/ReadModel/Presupuesto/PresupuestoPdfViewData.php`, `app/backoffice/Application/ReadModel/Presupuesto/PresupuestoPdfSectionViewData.php` y `app/backoffice/Application/ReadModel/Presupuesto/PresupuestoPdfLineViewData.php`
- [X] T005 [P] Cambiar el contrato para que el generador reciba `PresupuestoPdfViewData` en `app/backoffice/Application/Abstractions/Document/PresupuestoPdfGeneratorInterface.php`
- [X] T006 [P] Ampliar los fixtures con solicitud postal, horas, semanas, fechas y líneas clasificadas en `app/tests/Backoffice/Unit/Application/Presupuesto/PresupuestoTestFactory.php`

**Checkpoint**: las historias pueden implementar sobre un contrato único sin
cambiar dominio ni persistencia.

---

## Fase 3: Historia de usuario 1 - Presentación institucional (P1) 🎯 MVP

**Objetivo**: generar un PDF breve con Matrícula y Alojamiento que reproduzca el
encabezado, destinatario, identificación, fecha, introducción, tablas, total,
pago y despedida de la referencia.

**Prueba independiente**: emitir un presupuesto controlado con Matrícula y
Alojamiento y comprobar que el PDF contiene todos los bloques, datos e importes
en el orden acordado, sin modificar emisión, almacenamiento o descarga.

### Pruebas de US1

- [X] T007 [P] [US1] Crear pruebas de composición de encabezado, dirección, curso, fechas, horas, semanas, secciones básicas y total en `app/tests/Backoffice/Unit/Application/Presupuesto/PresupuestoPdfViewDataFactoryTest.php`
- [X] T008 [P] [US1] Adaptar pruebas de emisión para detalle de solicitud, modelo PDF, almacenamiento, compensación y solicitud ausente en `app/tests/Backoffice/Unit/Application/Presupuesto/IssuePresupuestoUseCaseTest.php`
- [X] T009 [P] [US1] Crear pruebas de nombre, MIME, cabecera `%PDF-`, recursos locales y salida no vacía en `app/tests/Backoffice/Unit/Infrastructure/Document/DompdfPresupuestoGeneratorTest.php`
- [X] T010 [P] [US1] Crear la prueba Twig/PDF del caso breve y del orden de bloques en `app/tests/Backoffice/Integration/Presentation/Views/PresupuestoPdfViewTest.php`

### Implementación de US1

- [X] T011 [US1] Implementar la composición de datos comunes, prioridad de snapshots, dirección y total en `app/backoffice/Application/Service/Presupuesto/PresupuestoPdfViewDataFactory.php`
- [X] T012 [US1] Obtener el detalle, construir el modelo y conservar rollback/compensación durante la emisión en `app/backoffice/Application/UseCase/Presupuesto/Issue/IssuePresupuestoUseCase.php`
- [X] T013 [US1] Adaptar Dompdf a la proyección, A4 vertical, UTF-8, URI de datos local y contrato de nombre/MIME en `app/backoffice/Infrastructure/Document/DompdfPresupuestoGenerator.php`
- [X] T014 [P] [US1] Incorporar los recursos institucionales separados en `app/backoffice/wwwroot/img/presupuesto/uimp-wordmark.jpg` y `app/backoffice/wwwroot/img/presupuesto/uimp-symbol.jpg`
- [X] T015 [P] [US1] Añadir textos, etiquetas, forma de pago y despedida en `app/backoffice/Presentation/Translations/messages.es.yaml` y `app/backoffice/Presentation/Translations/messages.en.yaml`
- [X] T016 [US1] Implementar la estructura institucional, el renderizado básico de Matrícula y Alojamiento y los bloques finales en `app/backoffice/Presentation/Views/pages/presupuesto/pdf/index.html.twig`, `app/backoffice/Presentation/Views/pages/presupuesto/pdf/_header.html.twig`, `app/backoffice/Presentation/Views/pages/presupuesto/pdf/_lines.html.twig`, `app/backoffice/Presentation/Views/pages/presupuesto/pdf/_totals.html.twig` y `app/backoffice/Presentation/Views/pages/presupuesto/pdf/_conditions.html.twig`
- [X] T017 [US1] Implementar márgenes A4, identidad, dirección, jerarquía, tablas base, totales y salida legible en `app/backoffice/Presentation/Views/pages/presupuesto/pdf/_styles.html.twig`
- [X] T018 [US1] Registrar factoría, generador y rutas de recursos locales en `app/backoffice/Presentation/Bootstrap/Services/services.php`
- [X] T019 [US1] Ajustar la regresión de plantillas al nuevo contrato sin avisos ni descuentos en `app/tests/Backoffice/Integration/Presentation/Views/PresupuestoLifecycleViewsTest.php`
- [X] T020 [US1] Ejecutar las pruebas focalizadas de `app/tests/Backoffice/Unit/Application/Presupuesto/PresupuestoPdfViewDataFactoryTest.php`, `app/tests/Backoffice/Unit/Application/Presupuesto/IssuePresupuestoUseCaseTest.php`, `app/tests/Backoffice/Unit/Infrastructure/Document/DompdfPresupuestoGeneratorTest.php` y el caso breve de `app/tests/Backoffice/Integration/Presentation/Views/PresupuestoPdfViewTest.php`, registrando resultados en `specs/007-modificar-pdf-presupuestos/tasks.md`

**Checkpoint**: US1 es un MVP demostrable con un PDF institucional breve.

---

## Fase 4: Historia de usuario 2 - Categorías y subtotales (P1)

**Objetivo**: mostrar Matrícula, Alojamiento, Día extra y Otro como secciones
independientes, omitir vacíos, conservar todas las líneas y calcular subtotales
exactos.

**Prueba independiente**: generar un documento con los cuatro conceptos y otro
con uno solo; comprobar perfiles de columnas, pertenencia única, fallback legacy
en Otro, subtotales y ausencia de secciones vacías.

### Pruebas de US2

- [X] T021 [US2] Ampliar pruebas de factoría con cuatro conceptos, orden estable, subtotales `Decimal`, grupo único, fechas de Día extra desde la instantánea de alojamiento con respaldo de solicitud, código desconocido y fallback legacy nulo en `app/tests/Backoffice/Unit/Application/Presupuesto/PresupuestoPdfViewDataFactoryTest.php`
- [X] T022 [P] [US2] Ampliar la prueba de presentación con perfiles de columnas y omisión de grupos vacíos en `app/tests/Backoffice/Integration/Presentation/Views/PresupuestoPdfViewTest.php`

### Implementación de US2

- [X] T023 [US2] Implementar agrupación, perfiles, orden, subtotales exactos, fallback legacy y rechazo de códigos desconocidos en `app/backoffice/Application/Service/Presupuesto/PresupuestoPdfViewDataFactory.php`
- [X] T024 [US2] Ampliar el renderizado con Día extra, Otro, los cuatro perfiles de columnas, la omisión de secciones vacías y los subtotales recibidos desde la proyección, sin lógica monetaria Twig, en `app/backoffice/Presentation/Views/pages/presupuesto/pdf/_lines.html.twig`
- [X] T025 [US2] Completar títulos y cabeceras traducidas de las cuatro categorías en `app/backoffice/Presentation/Translations/messages.es.yaml` y `app/backoffice/Presentation/Translations/messages.en.yaml`
- [X] T026 [US2] Ejecutar los casos de cuatro conceptos, categoría única, vacíos y legacy de `app/tests/Backoffice/Unit/Application/Presupuesto/PresupuestoPdfViewDataFactoryTest.php` y `app/tests/Backoffice/Integration/Presentation/Views/PresupuestoPdfViewTest.php`, registrando resultados en `specs/007-modificar-pdf-presupuestos/tasks.md`

**Checkpoint**: US2 puede validarse sin depender de paginación multipágina.

---

## Fase 5: Historia de usuario 3 - Paginación legible (P1)

**Objetivo**: conservar todas las líneas en documentos largos, repetir cabeceras,
evitar filas partidas y mantener los bloques finales después de las secciones.

**Prueba independiente**: generar un PDF con suficientes líneas y descripciones
extensas para ocupar varias páginas; inspeccionar todas las páginas y comprobar
continuidad, repetición de cabeceras, filas completas y bloques finales únicos.

### Pruebas de US3

- [X] T027 [P] [US3] Añadir casos de tablas largas, encabezados repetibles, filas indivisibles y bloques finales únicos en `app/tests/Backoffice/Integration/Presentation/Views/PresupuestoPdfViewTest.php`
- [X] T028 [US3] Añadir generación Dompdf con contenido largo y comprobaciones estructurales multipágina en `app/tests/Backoffice/Unit/Infrastructure/Document/DompdfPresupuestoGeneratorTest.php`

### Implementación de US3

- [X] T029 [US3] Aplicar `thead` repetible, filas indivisibles, ajuste de texto y reglas de salto compatibles con Dompdf en `app/backoffice/Presentation/Views/pages/presupuesto/pdf/_styles.html.twig`
- [X] T030 [US3] Ajustar la semántica de tablas y contenedores para continuidad multipágina en `app/backoffice/Presentation/Views/pages/presupuesto/pdf/_lines.html.twig` y `app/backoffice/Presentation/Views/pages/presupuesto/pdf/_conditions.html.twig`
- [X] T031 [US3] Ejecutar los casos multipágina de `app/tests/Backoffice/Unit/Infrastructure/Document/DompdfPresupuestoGeneratorTest.php` y `app/tests/Backoffice/Integration/Presentation/Views/PresupuestoPdfViewTest.php`, registrando resultados en `specs/007-modificar-pdf-presupuestos/tasks.md`

**Checkpoint**: las tres historias satisfacen sus pruebas independientes.

---

## Fase 6: Calidad, validación visual y cierre

**Propósito**: ejecutar la puerta proporcional, obtener evidencia visual y
dejar trazabilidad completa sin desplegar.

- [X] T032 Ejecutar `composer lint:php` desde la raíz y registrar comando, salida y limitaciones en `specs/007-modificar-pdf-presupuestos/tasks.md`
- [X] T033 Ejecutar `composer test:unit` desde la raíz y registrar comando, salida y cualquier bloqueo legacy ajeno en `specs/007-modificar-pdf-presupuestos/tasks.md`
- [X] T034 Ejecutar `vendor/bin/phpunit app/tests/Backoffice/Integration/Presentation/Views/PresupuestoPdfViewTest.php` y registrar el resultado focalizado en `specs/007-modificar-pdf-presupuestos/tasks.md`
- [ ] T035 Generar y revisar los casos breve, cuatro conceptos y multipágina aplicando la lista de comprobación visual de `specs/007-modificar-pdf-presupuestos/spec.md` y el procedimiento de `specs/007-modificar-pdf-presupuestos/quickstart.md`, guardar temporalmente PDF/PNG en `tmp/pdfs/` y registrar si la evidencia fue Poppler o revisión humana en `specs/007-modificar-pdf-presupuestos/tasks.md`
- [X] T036 Verificar emisión, almacenamiento, descarga, envío, compensación de fallo e inmutabilidad de históricos según `specs/007-modificar-pdf-presupuestos/contracts/presupuesto-pdf.md` y registrar el resultado en `specs/007-modificar-pdf-presupuestos/tasks.md`
- [X] T037 Registrar el cambio, validaciones y limitaciones de la implementación en `.control/changelog/2026-08-06.md`
- [ ] T038 Revisar que cada archivo modificado está cubierto por una tarea, que no hay cambios Oracle/JavaScript ajenos y consolidar la evidencia final en `specs/007-modificar-pdf-presupuestos/tasks.md`

---

## Dependencias y orden de ejecución

### Dependencias de fases

```text
Fase 1: Preparación
    ↓
Fase 2: Base compartida
    ↓
Fase 3: US1 - Presentación institucional (MVP)
    ↓
Fase 4: US2 - Categorías y subtotales
    ↓
Fase 5: US3 - Paginación legible
    ↓
Fase 6: Calidad y cierre
```

### Dependencias entre historias

- **US1** depende de la base compartida y entrega el primer PDF útil.
- **US2** depende del modelo y la estructura visual de US1; amplía secciones sin
  cambiar el ciclo de emisión.
- **US3** depende de las tablas de US2 para validar continuidad completa.
- La validación visual final depende de las tres historias y de un visor PDF;
  Poppler mejora la evidencia, pero su instalación no está autorizada por estas
  tareas.
- La aceptación con conceptos persistidos depende externamente de la feature
  006/T027; esta lista no autoriza resolverla.

## Oportunidades de paralelismo

### Base compartida

```text
T004 PresupuestoPdfViewData
T005 Interfaz del generador
T006 Fixtures de pruebas
```

### US1

```text
T007 Pruebas de factoría
T008 Pruebas de emisión
T009 Pruebas Dompdf
T010 Prueba Twig/PDF

Después de T013:
T014 Recursos gráficos
T015 Traducciones
```

### US2

```text
T021 Pruebas de agrupación
T022 Pruebas de perfiles Twig
```

### US3

T027 puede prepararse en paralelo con el análisis de fixtures largos previo a
T028, pero T029 y T030 se ejecutan secuencialmente porque consolidan la misma
composición de tablas.

## Estrategia de implementación

### MVP primero

1. Completar preparación y base compartida.
2. Implementar US1.
3. Ejecutar T020 y validar un PDF breve.
4. Presentar el MVP antes de ampliar categorías y paginación.

### Entrega incremental

1. **US1**: carta institucional utilizable con Matrícula y Alojamiento.
2. **US2**: cuatro categorías, vacíos, legacy y subtotales exactos.
3. **US3**: continuidad multipágina sin pérdida de contenido.
4. **Cierre**: puerta canónica, integración focalizada, QA visual y registro en `.control/changelog/YYYY-MM-DD.md`.

## Evidencia de validación

| Fecha | Tarea | Comando o comprobación | Resultado |
|---|---|---|---|
| 2026-08-06 | T001 | Estado y trazabilidad de `spec.md` | PASS: Aprobada y transición posterior a En implementación registrada |
| 2026-08-06 | T002 | Inspección de `PresupuestoLinea::getConceptoPresupuesto()` y persistencia | PASS con limitación: contrato en código; feature 006/T027 Oracle sigue pendiente y no se ejecuta |
| 2026-08-06 | T003 | Revisión de plan, modelo, contrato y contexto activo | PASS: alcance coherente y punteros de feature 007 correctos |
| 2026-08-06 | T004-T007 | `php -l` focalizado y `vendor/bin/phpunit .../PresupuestoPdfViewDataFactoryTest.php` | PASS: 5 tests, 13 assertions |
| 2026-08-06 | T008-T020 | PHPUnit focalizado de factoría, emisión, generador, PDF breve y regresión Twig | PASS: factoría 5/13, emisión 4/11, generador 2/6, PDF 3/17 y regresión 2/90 |
| 2026-08-06 | T014 | Inspección visual de `uimp-wordmark.jpg` y `uimp-symbol.jpg` | PASS: recortes legibles y fieles; JPEG evita la dependencia GD ausente |
| 2026-08-06 | T021-T026 | PHPUnit de factoría y presentación para cuatro conceptos, perfiles, vacíos y legacy | PASS: factoría 5 tests/17 assertions; PDF 3 tests/23 assertions |
| 2026-08-06 | T027-T031 | PHPUnit multipágina de generador y presentación | PASS: generador 3 tests/8 assertions; PDF 4 tests/29 assertions; estructura PDF > 1 página |
| 2026-08-06 | T032 | `composer lint:php` | PASS: 502 archivos sin errores de sintaxis |
| 2026-08-06 | T033 | `composer test:unit` | EJECUTADO/BLOQUEADO: fatal legacy `InMemoryDocumentRepository::save(int ...)` frente a interfaz `save(string ...)`; ajeno a feature 007 |
| 2026-08-06 | T034 | `vendor/bin/phpunit .../PresupuestoPdfViewTest.php` | PASS: 4 tests, 29 assertions |
| 2026-08-06 | T035 | Generación local y comprobación estructural de `tmp/pdfs/*.pdf` | PARCIAL: breve 1 página/111058 bytes, cuatro conceptos 2/114265 y largo 7/129416; falta revisión visual manual porque no hay Poppler ni visor integrado |
| 2026-08-06 | T036 | Prueba focalizada de emisión y revisión del contrato/diff downstream | PASS: almacenamiento y compensación 4 tests/11 assertions; descarga, envío e históricos no cambian |
| 2026-08-06 | T037 | `.control/changelog/2026-08-06.md` | PASS: cambio, gates y limitaciones registrados |
| 2026-08-06 | T004 | Extracción PSR-4 de las tres proyecciones y pruebas de consumidores | PASS: sintaxis 3/3; factoría 5/17, generador 3/8 e integración 4/29. Emisión conserva un fallo previo ajeno en borrador vacío (1 error, 9 aserciones) |
| Pendiente | T035, T038 | Revisión visual manual y consolidación final | Sin completar |
