# Tareas: consulta del recibo de una solicitud

**Entrada**: artefactos de `specs/009-consultar-recibo-solicitud/`  
**Estado de entrada**: la spec fue aprobada y pasó automáticamente a En
implementación el 2026-08-31.

## Formato obligatorio

```text
- [ ] TNNN [P?] [USN?] Acción concreta con ruta exacta
```

- `[P]` indica que la tarea puede ejecutarse en paralelo una vez satisfechas sus
  dependencias.
- `[USN]` vincula la tarea con la historia correspondiente de `spec.md`.
- Cada tarea cita todos los archivos que puede modificar.
- Una tarea se marca `[X]` únicamente después de completar su validación y
  registrar evidencia.

## Fase 1: Preparación y gate de estado

**Propósito**: confirmar autorización, proteger el trabajo existente y resolver
la evidencia ambiental antes de escribir código.

- [X] T001 Verificar que `specs/009-consultar-recibo-solicitud/spec.md` está en estado Aprobada, que no contiene aclaraciones pendientes y que `specs/009-consultar-recibo-solicitud/plan.md`, `specs/009-consultar-recibo-solicitud/tasks.md` y `.specify/feature.json` corresponden a la feature activa; detener la implementación si el gate no se cumple
- [X] T002 Inspeccionar y preservar el cambio no versionado existente en `app/backoffice/Infrastructure/Persistence/Oracle/Database/PrextUxxiRecibos.php`, documentando su punto de partida y cualquier solapamiento en `specs/009-consultar-recibo-solicitud/tasks.md`
- [X] T003 Ejecutar consultas Oracle estrictamente de solo lectura para confirmar códigos de Borrador, Pendiente y Rechazada, columnas de validez y señales inequívocas de tarjeta/transferencia; registrar únicamente conclusiones sin datos personales en `specs/009-consultar-recibo-solicitud/research.md` y `specs/009-consultar-recibo-solicitud/tasks.md`, y detenerse si la validez no puede determinarse sin inferencias

**Punto de control**: la spec está aprobada, el archivo del usuario está
preservado y la consulta puede diseñarse con códigos y columnas verificados.

---

## Fase 2: Fundamentos compartidos

**Propósito**: establecer las reglas y dobles reutilizados por todas las
historias antes de exponer rutas o presentación.

- [X] T004 [P] Añadir pruebas de referencia, decimales con signo, cobro completo/parcial, validez y medio de pago en `app/tests/Backoffice/Unit/Domain/Recibo/ReciboMatriculaTest.php`
- [X] T005 [P] Añadir pruebas de elegibilidad con los códigos verificados de Borrador, Pendiente, Rechazada y un estado consultable en `app/tests/Backoffice/Unit/Application/Recibo/SolicitudReciboEligibilityTest.php`
- [X] T006 Implementar el modelo y el contrato de repositorio de solo lectura en `app/backoffice/Domain/Entity/Recibo/ReciboMatricula.php` y `app/backoffice/Domain/Repository/Recibo/ReciboMatriculaRepositoryInterface.php` hasta superar `app/tests/Backoffice/Unit/Domain/Recibo/ReciboMatriculaTest.php`
- [X] T007 Implementar la política centralizada por códigos estables en `app/backoffice/Application/Service/Recibo/SolicitudReciboEligibility.php` hasta superar `app/tests/Backoffice/Unit/Application/Recibo/SolicitudReciboEligibilityTest.php`
- [X] T008 Crear el doble reutilizable del repositorio de recibos para casos de uso en `app/tests/Backoffice/Unit/Application/Recibo/InMemoryReciboMatriculaRepository.php`

**Punto de control**: pago, validez y elegibilidad son reglas probadas sin
dependencias de Symfony, Oracle, Twig o JavaScript.

---

## Fase 3: Historia de usuario 1 — Conocer el estado de pago (P1) 🎯 MVP

**Objetivo**: ocultar el bloque en estados excluidos y mostrar carga, recibo no
emitido, pendiente o pagada para una consulta válida.

**Prueba independiente**: abrir fichas excluidas y consultables con ausencia,
cobro parcial y cobro completo, verificando el estado y mensaje correctos sin
recargar la página.

### Pruebas de US1

- [X] T009 [P] [US1] Añadir pruebas de SQL parametrizado, mapeo de fechas/importes nulos y consulta de un recibo válido en `app/tests/Backoffice/Unit/Infrastructure/Persistence/Oracle/Database/PrextUxxiRecibosTest.php`, `app/tests/Backoffice/Unit/Infrastructure/Persistence/Mapper/Recibo/ReciboMatriculaMapperTest.php` y `app/tests/Backoffice/Unit/Infrastructure/Persistence/Oracle/Repository/Recibo/OracleReciboMatriculaRepositoryTest.php`
- [X] T010 [P] [US1] Añadir pruebas de solicitud inexistente, estado excluido, lista vacía, pendiente, pagada y fallo UXXI en `app/tests/Backoffice/Unit/Application/Recibo/ListSolicitudRecibosUseCaseTest.php`
- [X] T011 [P] [US1] Añadir pruebas del contrato JSON 200/404/422/503 y URL de carta solo para pagados en `app/tests/Backoffice/Unit/Presentation/Controller/Solicitud/SolicitudRecibosListControllerTest.php`
- [X] T012 [P] [US1] Añadir pruebas Jest de ausencia segura, carga inicial, vacío, pendiente y pagada en `app/backoffice/wwwroot/tests/tests/solicitudRecibosTest.js`

### Implementación de US1

- [X] T013 [US1] Completar la consulta parametrizada preservando el cambio del usuario y añadir mapeo/repositorio en `app/backoffice/Infrastructure/Persistence/Oracle/Database/PrextUxxiRecibos.php`, `app/backoffice/Infrastructure/Persistence/Mapper/Recibo/ReciboMatriculaMapper.php`, `app/backoffice/Infrastructure/Persistence/Oracle/Repository/Recibo/OracleReciboMatriculaRepository.php` y `app/backoffice/Presentation/Bootstrap/Services/oracle.php`
- [X] T014 [US1] Implementar la coordinación de solicitud, elegibilidad, criterio confiable y errores controlados en `app/backoffice/Application/UseCase/Recibo/Listing/ListSolicitudRecibosUseCase.php`
- [X] T015 [US1] Implementar la ruta JSON y su serialización sin campos internos UXXI en `app/backoffice/Presentation/Controller/Solicitud/SolicitudRecibosListController.php`, `app/backoffice/Presentation/Routes/routes.php` y `app/backoffice/Presentation/Bootstrap/Services/services.php`
- [X] T016 [US1] Incorporar el bloque únicamente para estados consultables, sus textos y la URL asíncrona en `app/backoffice/Presentation/Controller/Solicitud/SolicitudFormController.php`, `app/backoffice/Presentation/Views/pages/solicitud/form/_recibos.html.twig`, `app/backoffice/Presentation/Views/pages/solicitud/form/index.html.twig` y `app/backoffice/Presentation/Translations/messages.es.yaml`
- [X] T017 [US1] Implementar carga, vacío y render seguro de un recibo pendiente o pagado mediante nodos de texto en `app/backoffice/wwwroot/js/pages/solicitudes/form/recibos.js` y cargar el script desde `app/backoffice/Presentation/Views/pages/solicitud/form/index.html.twig`
- [X] T018 [US1] Ejecutar las pruebas focalizadas de US1 y registrar sus comandos, fallos iniciales y resultados finales en `specs/009-consultar-recibo-solicitud/tasks.md`

**Punto de control**: US1 entrega por sí sola un bloque funcional para ausencia y
un único recibo, manteniendo ocultos los estados excluidos.

---

## Fase 4: Historia de usuario 2 — Revisar todos los recibos (P1)

**Objetivo**: presentar todos los recibos válidos, con estado independiente,
datos correctos, medios reconocidos y orden estable.

**Prueba independiente**: consultar una solicitud con varios recibos válidos,
estados mixtos y un recibo invalidado; comprobar que solo aparecen los válidos,
una vez cada uno y del más reciente al más antiguo.

### Pruebas de US2

- [X] T019 [P] [US2] Ampliar las pruebas de dominio, mapeo y repositorio con varios recibos, referencias empatadas por fecha, importes negativos, recibos no válidos y medios tarjeta/transferencia/desconocido en `app/tests/Backoffice/Unit/Domain/Recibo/ReciboMatriculaTest.php`, `app/tests/Backoffice/Unit/Infrastructure/Persistence/Mapper/Recibo/ReciboMatriculaMapperTest.php` y `app/tests/Backoffice/Unit/Infrastructure/Persistence/Oracle/Repository/Recibo/OracleReciboMatriculaRepositoryTest.php`
- [X] T020 [P] [US2] Ampliar las pruebas del caso de uso para exclusión de inválidos, lista compuesta y orden por emisión/referencia en `app/tests/Backoffice/Unit/Application/Recibo/ListSolicitudRecibosUseCaseTest.php`
- [X] T021 [P] [US2] Ampliar el contrato HTTP con varios recibos, estados mixtos, campos nulos y ausencia de estado global en `app/tests/Backoffice/Unit/Presentation/Controller/Solicitud/SolicitudRecibosListControllerTest.php`
- [X] T022 [P] [US2] Ampliar Jest con varios recibos, orden recibido, datos pagados/pendientes, medio ausente y botones independientes en `app/backoffice/wwwroot/tests/tests/solicitudRecibosTest.js`

### Implementación de US2

- [X] T023 [US2] Aplicar la señal de validez verificada, la normalización conservadora del medio y el orden descendente estable en `app/backoffice/Infrastructure/Persistence/Oracle/Database/PrextUxxiRecibos.php`, `app/backoffice/Infrastructure/Persistence/Mapper/Recibo/ReciboMatriculaMapper.php` y `app/backoffice/Infrastructure/Persistence/Oracle/Repository/Recibo/OracleReciboMatriculaRepository.php`
- [X] T024 [US2] Entregar todos los recibos válidos sin estado agregado y con contrato completo en `app/backoffice/Application/UseCase/Recibo/Listing/ListSolicitudRecibosUseCase.php` y `app/backoffice/Presentation/Controller/Solicitud/SolicitudRecibosListController.php`
- [X] T025 [US2] Renderizar la colección con campos condicionales y acciones por recibo sin insertar HTML remoto en `app/backoffice/wwwroot/js/pages/solicitudes/form/recibos.js` y `app/backoffice/Presentation/Views/pages/solicitud/form/_recibos.html.twig`
- [X] T026 [US2] Ejecutar las pruebas focalizadas de US2 y registrar la evidencia de validez, orden, medios e importes negativos en `specs/009-consultar-recibo-solicitud/tasks.md`

**Punto de control**: US2 es demostrable sin PDF y cubre todos los resultados de
consulta aprobados.

---

## Fase 5: Historia de usuario 3 — Descargar la carta (P1)

**Objetivo**: revalidar un recibo pagado y descargar desde la ficha una carta PDF
completa, legible y vinculada a su referencia.

**Prueba independiente**: solicitar la carta de un recibo pagado y comprobar
contenido, nombre, MIME y descarga; rechazar referencias inexistentes, inválidas
o pendientes sin abandonar la ficha.

### Pruebas de US3

- [X] T027 [P] [US3] Añadir pruebas de view data y caso de uso para solicitud/recibo inexistentes, estado excluido, recibo pendiente, revalidación pagada y fallo de generación en `app/tests/Backoffice/Unit/Application/Recibo/CartaConfirmacionMatriculaViewDataFactoryTest.php` y `app/tests/Backoffice/Unit/Application/Recibo/GenerateCartaConfirmacionMatriculaUseCaseTest.php`
- [X] T028 [P] [US3] Añadir pruebas de renderer y generador para contenido obligatorio, escape, salida no vacía, A4, recursos remotos deshabilitados y nombre saneado en `app/tests/Backoffice/Unit/Infrastructure/Document/TwigCartaConfirmacionMatriculaHtmlRendererTest.php` y `app/tests/Backoffice/Unit/Infrastructure/Document/DompdfCartaConfirmacionMatriculaGeneratorTest.php`
- [X] T029 [P] [US3] Añadir pruebas HTTP de PDF 200 y errores 404/409/503 sin confiar en datos del cliente en `app/tests/Backoffice/Unit/Presentation/Controller/Solicitud/SolicitudReciboCartaControllerTest.php`
- [X] T030 [P] [US3] Ampliar Jest con descarga por Blob, nombre desde `Content-Disposition` y error localizado junto al recibo en `app/backoffice/wwwroot/tests/tests/solicitudRecibosTest.js`

### Implementación de US3

- [X] T031 [US3] Crear contratos de documento, view data, factoría y caso de uso con reconsulta y revalidación en `app/backoffice/Application/Abstractions/Document/CartaConfirmacionMatriculaGeneratorInterface.php`, `app/backoffice/Application/Abstractions/Document/CartaConfirmacionMatriculaHtmlRendererInterface.php`, `app/backoffice/Application/ReadModel/Recibo/CartaConfirmacionMatriculaViewData.php`, `app/backoffice/Application/Service/Recibo/CartaConfirmacionMatriculaViewDataFactory.php` y `app/backoffice/Application/UseCase/Recibo/Carta/GenerateCartaConfirmacionMatriculaUseCase.php`
- [X] T032 [US3] Implementar HTML y PDF bajo demanda sin persistencia ni recursos remotos en `app/backoffice/Infrastructure/Document/TwigCartaConfirmacionMatriculaHtmlRenderer.php`, `app/backoffice/Infrastructure/Document/DompdfCartaConfirmacionMatriculaGenerator.php` y `app/backoffice/Presentation/Views/pages/recibo/carta/index.html.twig`
- [X] T033 [US3] Exponer la descarga autenticada y registrar renderer/generador/controlador en `app/backoffice/Presentation/Controller/Solicitud/SolicitudReciboCartaController.php`, `app/backoffice/Presentation/Routes/routes.php` y `app/backoffice/Presentation/Bootstrap/Services/services.php`
- [X] T034 [US3] Implementar la descarga por `fetch`/`Blob`, limpieza de URL temporal y mensaje de error por recibo en `app/backoffice/wwwroot/js/pages/solicitudes/form/recibos.js`, `app/backoffice/Presentation/Views/pages/solicitud/form/_recibos.html.twig` y `app/backoffice/Presentation/Translations/messages.es.yaml`
- [ ] T035 [US3] Ejecutar las pruebas focalizadas de US3, abrir un PDF generado y registrar evidencia de contenido, legibilidad, MIME y referencia seleccionada en `specs/009-consultar-recibo-solicitud/tasks.md`

**Punto de control**: US3 entrega la carta completa sin almacenamiento ni cambios
Oracle y rechaza cualquier estado no vigente.

---

## Fase 6: Historia de usuario 4 — Mantener utilizable la ficha ante fallos (P1)

**Objetivo**: aislar los fallos UXXI/PDF, conservar el resto de la ficha y
permitir reintentar la consulta manualmente.

**Prueba independiente**: provocar un error UXXI, comprobar mensaje y resto de la
ficha, pulsar Reintentar y observar carga seguida de éxito o de un nuevo error.

### Pruebas de US4

- [X] T036 [P] [US4] Ampliar pruebas de aplicación y controlador con excepción UXXI, datos estructurales inválidos, mensaje funcional y ausencia de detalles internos en `app/tests/Backoffice/Unit/Application/Recibo/ListSolicitudRecibosUseCaseTest.php` y `app/tests/Backoffice/Unit/Presentation/Controller/Solicitud/SolicitudRecibosListControllerTest.php`
- [X] T037 [P] [US4] Ampliar Jest con error inicial, botón Reintentar, transición error-carga-éxito, error repetido y conservación de contenido ajeno en `app/backoffice/wwwroot/tests/tests/solicitudRecibosTest.js`

### Implementación de US4

- [X] T038 [US4] Consolidar el mapeo de excepciones y respuestas controladas sin bloquear la ficha en `app/backoffice/Application/UseCase/Recibo/Listing/ListSolicitudRecibosUseCase.php`, `app/backoffice/Presentation/Controller/Solicitud/SolicitudRecibosListController.php` y `app/backoffice/Presentation/Translations/messages.es.yaml`
- [X] T039 [US4] Implementar Reintentar con reinicio determinista de carga, datos y error sin recarga global en `app/backoffice/wwwroot/js/pages/solicitudes/form/recibos.js` y `app/backoffice/Presentation/Views/pages/solicitud/form/_recibos.html.twig`
- [X] T040 [US4] Ejecutar las pruebas focalizadas de US4 y registrar la evidencia de aislamiento, reintento y recuperación en `specs/009-consultar-recibo-solicitud/tasks.md`

**Punto de control**: la indisponibilidad externa queda confinada al bloque y el
usuario puede recuperarlo sin abandonar la ficha.

---

## Fase 7: Calidad, seguridad y cierre

**Propósito**: verificar el conjunto completo, documentar resultados y conservar
el estado correcto de la feature.

- [X] T041 Revisar autenticación heredada, autorización por solicitud, escape Twig, uso de `textContent`, ausencia de CSRF innecesario en GET, revalidación de referencia y no exposición de datos UXXI en `app/backoffice/Presentation/Routes/routes.php`, `app/backoffice/Presentation/Controller/Solicitud/SolicitudRecibosListController.php`, `app/backoffice/Presentation/Controller/Solicitud/SolicitudReciboCartaController.php`, `app/backoffice/Presentation/Views/pages/recibo/carta/index.html.twig` y `app/backoffice/wwwroot/js/pages/solicitudes/form/recibos.js`
- [X] T042 Ejecutar `composer lint:php` y registrar el resultado verificable en `specs/009-consultar-recibo-solicitud/tasks.md`
- [X] T043 Ejecutar `composer test:unit` y registrar número de pruebas, aserciones, fallos y limitaciones en `specs/009-consultar-recibo-solicitud/tasks.md`
- [X] T044 Ejecutar `npm --prefix app/backoffice/wwwroot/tests test -- --runTestsByPath tests/solicitudRecibosTest.js` y registrar el resultado en `specs/009-consultar-recibo-solicitud/tasks.md`
- [ ] T045 Recorrer todos los casos manuales de `specs/009-consultar-recibo-solicitud/quickstart.md`, incluida la revisión visual del PDF, y registrar resultados y limitaciones en `specs/009-consultar-recibo-solicitud/tasks.md`
- [ ] T046 Revisar que cada archivo modificado esté citado por una tarea, actualizar estado y trazabilidad sin saltar transiciones en `specs/009-consultar-recibo-solicitud/spec.md`, completar la evidencia en `specs/009-consultar-recibo-solicitud/tasks.md` y registrar el cambio material en `.control/changelog/2026-08-31.md`

---

## Dependencias y orden de ejecución

### Dependencias de fases

```text
Fase 1 (gate y Oracle)
    -> Fase 2 (modelo y elegibilidad)
        -> US1 (consulta básica/MVP)
            -> US2 (colección, validez y orden)
            -> US3 (carta y descarga)
            -> US4 (errores y reintento)
                -> Fase 7 (calidad y cierre)
```

- La Fase 1 bloquea cualquier edición de código. T003 bloquea el SQL definitivo.
- La Fase 2 bloquea todas las historias.
- US1 establece el contrato y la presentación base.
- US2, US3 y US4 dependen de US1, pero pueden avanzar en paralelo entre sí
  cuando no modifiquen los mismos archivos.
- La fase final depende de las cuatro pruebas independientes.

### Dependencias entre historias

- **US1**: no depende de otra historia y constituye el MVP.
- **US2**: amplía el repositorio, contrato y render creados por US1.
- **US3**: depende del modelo/listado de US1 para reconsultar y revalidar; no
  depende funcionalmente del render múltiple de US2.
- **US4**: depende del flujo `fetch` de US1; no depende del PDF ni del orden.

## Oportunidades de paralelización

### Fundamentos

```text
T004 (pruebas del recibo) || T005 (pruebas de elegibilidad)
```

### US1

```text
T009 (Oracle/mapeo) || T010 (caso de uso) || T011 (HTTP) || T012 (Jest)
```

### US2

```text
T019 (dominio/infraestructura) || T020 (aplicación) || T021 (HTTP) || T022 (Jest)
```

### US3

```text
T027 (aplicación) || T028 (documento) || T029 (HTTP) || T030 (Jest)
```

### US4

```text
T036 (PHP) || T037 (JavaScript)
```

Las ramas paralelas deben integrarse antes de las tareas de implementación que
consuman sus contratos y nunca escribir simultáneamente el mismo archivo.

## Estrategia de implementación

### MVP primero

1. Completar el gate y la verificación Oracle.
2. Implementar los fundamentos compartidos.
3. Completar US1 y demostrar su prueba independiente.
4. Detenerse para validar que ausencia, pendiente y pagada funcionan antes de
   ampliar la colección o el PDF.

### Entrega incremental

1. **MVP — US1**: consulta básica y estados comprensibles.
2. **US2**: varios recibos válidos, medios y orden.
3. **US3**: carta PDF revalidada y descargable.
4. **US4**: recuperación manual ante fallos.
5. **Cierre**: seguridad, puerta ordinaria, smoke y trazabilidad.

## Evidencia de validación

| Fecha | Tarea | Comando o comprobación | Resultado |
|---|---|---|---|
| 2026-08-31 | T001 | Hook previo, estado, artefactos y marcadores | PASS: origen Aprobada, transición a En implementación, artefactos presentes y sin aclaraciones pendientes |
| 2026-08-31 | T002 | Inspección, estado Git y SHA-256 de `PrextUxxiRecibos.php` | PASS: consulta parametrizada preservada; baseline SHA-256 `4624A9A5900130AC2425CED39B3D7F216093C5BE9BE2D42879EEE7047049EC3D` |
| 2026-08-31 | T003 | `docker ps --format "{{.Names}}"` | BLOQUEADA: Docker Desktop está pausado; no se ejecutaron consultas Oracle ni se infirieron códigos o columnas |
| 2026-08-31 | T003 | SELECT sobre `VPREXT_ESTADOS_PREF`, `ALL_TAB_COLUMNS`, comentarios y agregados técnicos | PASS: estados `B`/`P`/`D`, validez por `FLGINV`, tarjeta por señales 4B y transferencia no identificable de forma inequívoca; sin datos personales |
| 2026-08-31 | T004-T018 | PHPUnit focalizado de fundamentos y US1 | PASS: dominio, elegibilidad, Oracle, mapeo, repositorio, caso de uso y HTTP |
| 2026-08-31 | T019-T026 | PHPUnit focalizado y Jest de colección | PASS: inválidos excluidos, orden estable, importes negativos, estados independientes y acciones por recibo |
| 2026-08-31 | T027-T034 | PHPUnit focalizado y Jest de carta | PASS: revalidación, errores 404/409/503, PDF no vacío, nombre saneado y descarga Blob con revocación de URL |
| 2026-08-31 | T035 | PDF ficticio `tmp/pdfs/carta-feature009.pdf` | PARCIAL: 19.444 bytes, MIME y referencia correctos; no pudo abrirse visualmente porque no hay Poppler, Ghostscript, ImageMagick ni navegador disponible |
| 2026-08-31 | T036-T040 | PHPUnit focalizado y Jest de fallos/reintento | PASS: error controlado, reintento error-carga-éxito/error y conservación de contenido ajeno |
| 2026-08-31 | T041 | Revisión estática y compilación del contenedor Symfony | PASS: GET autenticadas por el Backoffice, referencia revalidada, Twig escapado, nodos de texto y sin detalles UXXI en JSON; contenedor con 248 servicios |
| 2026-08-31 | T042 | `composer lint:php` | PASS con PHP 7.4.33 |
| 2026-08-31 | T043 | `composer test:unit` | FAIL preexistente: 342 pruebas, 976 aserciones, 47 errores, 20 fallos, 10 warnings y 3 omitidas; los errores corresponden a Presupuestos/Preinsext ajenos a la feature |
| 2026-08-31 | T044 | `npm.cmd --prefix app/backoffice/wwwroot/tests test -- --runTestsByPath tests/solicitudRecibosTest.js` | PASS: 1 suite, 5 pruebas |
| Pendiente | T035, T045, T046 | Revisión visual, smoke manual y cierre | Sin completar |

## Notas operativas

- No ejecutar DDL, DML, despliegue, promoción ni rollback como parte de estas
  tareas sin autorización humana específica.
- No usar `flgastblq`, signo del importe o errores en línea como sustituto de la
  señal real de validez.
- No comparar descripciones localizadas para decidir elegibilidad.
- No sobrescribir el contenido no versionado de `PrextUxxiRecibos.php`; integrar
  cambios localizados después de revisar su diff.
- El punto de partida preservado de `PrextUxxiRecibos.php` selecciona 29 campos
  de `uimpadm.vprext_uxxi_recibos`, enlaza `pla_codalf`, `any_anyaca` y `dnialu`,
  y devuelve `fetchObjectAll()`; cualquier cambio posterior debe conservar esa
  consulta del usuario salvo la ampliación localizada exigida por T013/T023.
- No marcar `Implementada` mientras cualquier tarea o evidencia obligatoria siga
  pendiente.
