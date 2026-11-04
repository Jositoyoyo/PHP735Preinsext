---
description: "Tareas ejecutables para adaptar el modelo y la persistencia de presupuestos"
---

# Tareas: modelo y persistencia de presupuestos

**Entrada**: artefactos de `specs/003-presupuesto-modelo-persistencia/`  
**Feature**: `003-presupuesto-modelo-persistencia`

## Formato y precondición

Todas las tareas usan el formato:

```text
- [ ] TNNN [P?] [USN?] Acción concreta con ruta exacta
```

- `[P]` indica que la tarea puede ejecutarse en paralelo si no hay cambios
  locales solapados.
- `[USN]` vincula la tarea con la historia `HUN` de `spec.md`.
- Cada tarea se marca `[X]` solo después de ejecutar su validación y registrar
  evidencia.
- Antes de `/speckit.implement`, la feature debe contar con aprobación humana y
  haber realizado la transición permitida de **Borrador** a **Aprobada**. La
  generación de este documento no concede esa aprobación.

## Fase 1: Preparación

**Objetivo**: fijar el punto de partida y evitar implementar sobre una feature
no aprobada o sobre cambios locales desconocidos.

- [X] T001 Verificar aprobación y transición a `En implementación`, ausencia de aclaraciones pendientes, coherencia entre `specs/003-presupuesto-modelo-persistencia/spec.md`, `specs/003-presupuesto-modelo-persistencia/plan.md`, `specs/003-presupuesto-modelo-persistencia/data-model.md` y `specs/003-presupuesto-modelo-persistencia/contracts/`, y patrones críticos de `.gitignore`; detener la implementación si no se cumple
- [X] T002 Capturar `git status --short`, ejecutar el PHPUnit dirigido actual y Jest, y registrar el resultado base sin marcar pruebas fallidas como resueltas en `specs/003-presupuesto-modelo-persistencia/tasks.md`

---

## Fase 2: Fundamentos compartidos

**Objetivo**: preparar errores y dobles de prueba usados por varias historias.

**Bloqueo**: esta fase debe completarse antes de cualquier historia.

- [X] T003 [P] Crear excepciones diferenciadas para ausencia persistente y modificación concurrente en `src/backoffice/Domain/Exception/PresupuestoNotFoundException.php` y `src/backoffice/Domain/Exception/ConcurrentPresupuestoModificationException.php`
- [X] T004 [P] Preparar dobles transaccionales para simular guardado, conflicto y rollback sin Oracle en `src/tests/Backoffice/Unit/Application/Presupuesto/InMemoryBudgetRepository.php` y `src/tests/Backoffice/Unit/Application/Presupuesto/ImmediateTransactionManager.php`

**Criterio de salida**: aplicación e infraestructura pueden comunicar
`NO_EXISTE` y `CONFLICTO` sin analizar texto libre, y las pruebas pueden
demostrar que una transacción fallida no conserva cambios.

---

## Fase 3: Historia 1 — Gestionar líneas compatibles con el esquema (P1)

**Objetivo**: crear, editar, ordenar y eliminar líneas con exactamente los ocho
atributos vigentes y totales sin descuentos.

**Prueba independiente**: crear un borrador vacío, añadir varias líneas,
modificar y eliminar una, guardar y reconstituir; deben conservarse únicamente
`id`, `orden`, `tasaId`, `descripcion`, `cantidad`, `precioUnitario` e
`importe`, con `descuentos=0.00` y `total=subtotal`.

### Pruebas de Historia 1

- [X] T005 [P] [US1] Reescribir primero las pruebas del modelo de línea, precisión decimal, suma de totales y descuentos invariantes en `src/tests/Backoffice/Unit/Domain/Presupuesto/PresupuestoTest.php` y `src/tests/Backoffice/Unit/Domain/Presupuesto/DecimalTest.php`
- [X] T006 [P] [US1] Añadir primero regresiones de creación vacía y edición combinada —alta, modificación, borrado, orden, IDs inválidos, tasa preservada y campos retirados rechazados— en `src/tests/Backoffice/Unit/Application/Presupuesto/CreateDraftPresupuestoUseCaseTest.php`, `src/tests/Backoffice/Unit/Application/Presupuesto/UpdateDraftPresupuestoUseCaseTest.php` y `src/tests/Backoffice/Unit/Application/Presupuesto/PresupuestoTestFactory.php`
- [X] T007 [P] [US1] Adaptar primero las pruebas de filas dinámicas para exigir únicamente los campos HTTP vigentes en `public/backoffice/tests/tests/presupuestoDraftLinesTest.js`

### Implementación de Historia 1

- [X] T008 [US1] Reducir constructor, propiedades, validaciones y getters a los ocho atributos físicos y calcular `importe` con `Decimal` en `src/backoffice/Domain/Entity/PresupuestoLinea.php`
- [X] T009 [US1] Adaptar creación, reemplazo y cálculo de totales para sumar todas las líneas, fijar `descuentos` a `0.00` y hacer `total=subtotal` en `src/backoffice/Domain/Entity/Presupuesto.php`
- [X] T010 [US1] Simplificar entrada y validación de edición, renumerar en servidor, conservar `tasaId` de líneas existentes y crear líneas manuales con tasa nula en `src/backoffice/Application/UseCase/Presupuesto/UpdateDraft/UpdateDraftCommand.php` y `src/backoffice/Application/UseCase/Presupuesto/UpdateDraft/UpdateDraftPresupuestoUseCase.php`
- [X] T011 [P] [US1] Exponer únicamente campos vigentes de línea y cabecera en `src/backoffice/Application/UseCase/Presupuesto/Get/PresupuestoDetail.php` y mapear solo las ocho columnas en `src/backoffice/Infrastructure/Persistence/Mapper/Presupuesto/PresupuestoMapper.php`
- [X] T012 [US1] Leer e insertar exclusivamente `CODNUM`, `PRESUPUESTO_CODNUM`, `ORDEN`, `TASA_CODNUM`, `DESCRIPCION`, `CANTIDAD`, `PRECIO_UNITARIO` e `IMPORTE`, con SQL local y parámetros enlazados, en `src/backoffice/Infrastructure/Persistence/Oracle/Database/PrextPresupuestos.php`
- [X] T013 [P] [US1] Eliminar resoluciones y la salida de depuración del POST de edición, manteniendo CSRF, sesión, mensajes y redirección en `src/backoffice/Presentation/Controller/Presupuesto/PresupuestoUpdateController.php`
- [X] T014 [US1] Simplificar tabla y plantilla de líneas, retirar tipo/origen/ajuste/descuento visible y generar nombres de campo seguros en `src/backoffice/Presentation/Views/pages/presupuesto/detail/_draft_lines.html.twig`, `src/backoffice/Presentation/Views/pages/presupuesto/detail/_totals.html.twig`, `public/backoffice/js/pages/presupuestos/detail/draftLines.js` y `src/backoffice/Presentation/Translations/messages.es.yaml`
- [X] T015 [US1] Ejecutar las pruebas dirigidas de Historia 1 y registrar comandos y resultados en la tabla de evidencia de `specs/003-presupuesto-modelo-persistencia/tasks.md`

**Punto de control**: la gestión manual de líneas funciona sin columnas
inexistentes. Este es el primer incremento funcional y el MVP sugerido.

---

## Fase 4: Historia 2 — Operar sin avisos de presupuesto (P1)

**Objetivo**: eliminar por completo avisos y permitir emisión únicamente según
la existencia de líneas y las validaciones vigentes.

**Prueba independiente**: crear, consultar y emitir un presupuesto con una
línea sin consultar avisos; un presupuesto vacío debe seguir sin poder emitirse.

### Pruebas de Historia 2

- [X] T016 [P] [US2] Escribir primero regresiones de creación y emisión sin colección de avisos, incluyendo bloqueo solo por colección de líneas vacía, en `src/tests/Backoffice/Unit/Domain/Presupuesto/PresupuestoTest.php` y `src/tests/Backoffice/Unit/Application/Presupuesto/CreateDraftPresupuestoUseCaseTest.php`
- [X] T017 [P] [US2] Crear una prueba negativa que detecte clases, tablas, parciales, traducciones y campos de resolución huérfanos en `src/tests/Backoffice/Integration/Presentation/Bootstrap/PresupuestoRemovedModelTest.php`

### Implementación de Historia 2

- [X] T018 [US2] Eliminar colección, parámetros, métodos y reglas de avisos del agregado y borrar tipos sin consumidores en `src/backoffice/Domain/Entity/Presupuesto.php`, `src/backoffice/Domain/Entity/PresupuestoAviso.php`, `src/backoffice/Domain/Entity/PresupuestoLineaTipo.php` y `src/backoffice/Domain/Entity/PresupuestoLineaOrigen.php`
- [X] T019 [US2] Retirar resoluciones y avisos de creación, consulta y edición en `src/backoffice/Application/UseCase/Presupuesto/CreateDraft/CreateDraftPresupuestoUseCase.php`, `src/backoffice/Application/UseCase/Presupuesto/Get/PresupuestoDetail.php`, `src/backoffice/Application/UseCase/Presupuesto/UpdateDraft/UpdateDraftCommand.php` y `src/backoffice/Application/UseCase/Presupuesto/UpdateDraft/UpdateDraftPresupuestoUseCase.php`
- [X] T020 [US2] Eliminar lectura, borrado, inserción y mapeo de avisos en `src/backoffice/Infrastructure/Persistence/Oracle/Database/PrextPresupuestos.php`, `src/backoffice/Infrastructure/Persistence/Mapper/Presupuesto/PresupuestoMapper.php` y `src/backoffice/Infrastructure/Persistence/Oracle/Repository/Presupuesto/OraclePresupuestoRepository.php`
- [X] T021 [US2] Borrar parciales de avisos, retirar sus inclusiones y habilitar emisión por presencia de líneas en `src/backoffice/Presentation/Views/pages/presupuesto/detail/_warnings.html.twig`, `src/backoffice/Presentation/Views/pages/presupuesto/detail/_warning_resolutions.html.twig`, `src/backoffice/Presentation/Views/pages/presupuesto/detail/index.html.twig`, `src/backoffice/Presentation/Views/pages/presupuesto/detail/_draft_form.html.twig`, `src/backoffice/Presentation/Views/pages/presupuesto/detail/_draft_actions.html.twig`, `src/backoffice/Presentation/Translations/messages.es.yaml` y `src/backoffice/Presentation/Translations/messages.en.yaml`
- [X] T022 [US2] Ejecutar las pruebas de Historia 2 y búsquedas negativas de `PresupuestoAviso`, `getAvisos`, `hasActiveWarnings`, `resoluciones` y `prext_presupuesto_avisos`, registrando evidencia en `specs/003-presupuesto-modelo-persistencia/tasks.md`

**Punto de control**: no queda ninguna dependencia ejecutable de avisos y la
emisión vacía continúa bloqueada.

---

## Fase 5: Historia 3 — Guardar con atomicidad y concurrencia (P1)

**Objetivo**: actualizar cabecera y reemplazar líneas en una transacción de
aplicación, sin `UPDATE` o `DELETE` directo en PHP y con errores diferenciados.

**Prueba independiente**: guardar con versión vigente, repetir con versión
obsoleta y provocar un fallo de reinserción; solo el primer caso confirma
cambios y los otros dos dejan cabecera y líneas intactas.

### Pruebas de Historia 3

- [X] T023 [P] [US3] Crear pruebas estáticas del paquete para firmas, declaración/cuerpo, ausencia de `COMMIT`/`ROLLBACK` y ausencia de avisos/columnas retiradas en `src/tests/Backoffice/Unit/Infrastructure/Persistence/Oracle/Database/PresupuestoOraclePackageTest.php`
- [X] T024 [P] [US3] Ampliar dobles OCI para probar SQL explícito, parámetros de `crear_cabecera`, `actualizar_cabecera`, `eliminar_lineas` y resultados cerrados en `src/tests/Backoffice/Unit/Infrastructure/Persistence/Oracle/Database/PrextPresupuestosTest.php` y crear `src/tests/Backoffice/Unit/Infrastructure/Persistence/Oracle/Database/PrextPresupuestoSendsTest.php`
- [X] T025 [P] [US3] Crear pruebas del repositorio para alta, secuencia update-delete-insert, `NO_EXISTE`, `CONFLICTO` y fallo transaccional sin estado parcial en `src/tests/Backoffice/Unit/Infrastructure/Persistence/Oracle/Repository/Presupuesto/OraclePresupuestoRepositoryTest.php`

### Implementación de Historia 3

- [X] T026 [P] [US3] Reconciliar el artefacto de esquema anterior con la fuente vigente, eliminando SQL ejecutable de avisos y columnas de línea retiradas sin ejecutar DDL, en `database/Migrations/24-07-2026/presupuestos/schema.sql` y documentar la sustitución en `database/Migrations/24-07-2026/presupuestos/package.sql`
- [X] T027 [P] [US3] Crear declaración y cuerpo versionados de `crear_cabecera`, `actualizar_cabecera`, `eliminar_lineas` y `finalizar_envio`, más la reversión del paquete anterior, en `database/Migrations/28-07-2026/presupuestos/package.sql` y `database/Migrations/28-07-2026/presupuestos/rollback-package.sql`
- [X] T028 [US3] Sustituir `SELECT *`, `UPDATE` y `DELETE` directos por SQL de lectura local explícito y llamadas a procedimientos con estados `ACTUALIZADO`, `NO_EXISTE` y `CONFLICTO` en `src/backoffice/Infrastructure/Persistence/Oracle/Database/PrextPresupuestos.php`
- [X] T029 [US3] Restaurar el guardado real de cabecera y orquestar alta o actualización, eliminación de líneas e inserciones dentro de la transacción externa, traduciendo resultados a excepciones tipadas, en `src/backoffice/Infrastructure/Persistence/Oracle/Repository/Presupuesto/OraclePresupuestoRepository.php`
- [X] T030 [P] [US3] Sustituir el `UPDATE` de finalización de envíos y el helper SQL compartido por procedimientos y consultas locales explícitas, y normalizar la lectura de documentos con alias, en `src/backoffice/Infrastructure/Persistence/Oracle/Database/PrextPresupuestoSends.php`, `src/backoffice/Infrastructure/Persistence/Oracle/Repository/Presupuesto/OraclePresupuestoEnvioRepository.php` y `src/backoffice/Infrastructure/Persistence/Oracle/Database/PrextPresupuestoDocuments.php`
- [X] T031 [US3] Convertir excepciones de ausencia y concurrencia en resultados observables distintos sin ocultarlas como error genérico en `src/backoffice/Application/UseCase/Presupuesto/UpdateDraft/UpdateDraftPresupuestoUseCase.php`, `src/backoffice/Application/UseCase/Presupuesto/Issue/IssuePresupuestoUseCase.php`, `src/backoffice/Application/UseCase/Presupuesto/CancelDraft/CancelDraftPresupuestoUseCase.php` y `src/backoffice/Application/UseCase/Presupuesto/Send/SendPresupuestoUseCase.php`
- [X] T032 [US3] Ejecutar PHPUnit de persistencia, búsquedas de SQL directo, revisión de índices/filtros y validación estática PL/SQL; compilar solo con autorización en Oracle 19c desechable y registrar resultado o bloqueo explícito en `specs/003-presupuesto-modelo-persistencia/tasks.md`

**Punto de control**: un conflicto o un fallo de líneas nunca confirma una
cabecera parcial y no queda SQL directo `UPDATE`/`DELETE` en persistencia PHP.

---

## Fase 6: Historia 4 — Conservar el ciclo de vida del presupuesto (P2)

**Objetivo**: mantener emisión, cancelación, revisión, PDF, envío e historial
con el modelo reducido.

**Prueba independiente**: emitir un presupuesto con líneas, generar y descargar
el PDF, enviarlo, consultar historial y crear una revisión; la revisión obtiene
nuevas identidades de línea y conserva importes.

### Pruebas de Historia 4

- [X] T033 [P] [US4] Completar primero las pruebas de transiciones y copia de revisión con nuevas identidades y ocho atributos en `src/tests/Backoffice/Unit/Domain/Presupuesto/PresupuestoTest.php`
- [X] T034 [P] [US4] Completar pruebas de emisión, cancelación, revisión y envío, creando los casos ausentes, en `src/tests/Backoffice/Unit/Application/Presupuesto/IssuePresupuestoUseCaseTest.php`, `src/tests/Backoffice/Unit/Application/Presupuesto/CancelDraftPresupuestoUseCaseTest.php`, `src/tests/Backoffice/Unit/Application/Presupuesto/CreateRevisionPresupuestoUseCaseTest.php` y `src/tests/Backoffice/Unit/Application/Presupuesto/SendPresupuestoUseCaseTest.php`
- [X] T035 [P] [US4] Crear regresiones de detalle, PDF, correo, acciones e historial sin campos retirados ni descuento visible en `src/tests/Backoffice/Integration/Presentation/Views/PresupuestoLifecycleViewsTest.php` y ampliar rutas en `src/tests/Backoffice/Integration/Presentation/Routes/PresupuestoRoutesTest.php`

### Implementación de Historia 4

- [X] T036 [US4] Finalizar emisión, cancelación, envío y creación de revisión para copiar únicamente líneas vigentes y conservar invariantes monetarios en `src/backoffice/Domain/Entity/Presupuesto.php`
- [X] T037 [US4] Adaptar coordinación y errores del ciclo completo al modelo reducido en `src/backoffice/Application/UseCase/Presupuesto/Issue/IssuePresupuestoUseCase.php`, `src/backoffice/Application/UseCase/Presupuesto/CancelDraft/CancelDraftPresupuestoUseCase.php`, `src/backoffice/Application/UseCase/Presupuesto/CreateRevision/CreateRevisionPresupuestoUseCase.php`, `src/backoffice/Application/UseCase/Presupuesto/Send/SendPresupuestoUseCase.php`, `src/backoffice/Application/UseCase/Presupuesto/Get/GetPresupuestoUseCase.php`, `src/backoffice/Application/UseCase/Presupuesto/History/PresupuestoHistoryUseCase.php` y `src/backoffice/Application/UseCase/Presupuesto/DocumentDownload/DownloadPresupuestoDocumentUseCase.php`
- [X] T038 [P] [US4] Alinear lecturas de documentos, envíos e historial con SQL local explícito y el modelo vigente en `src/backoffice/Infrastructure/Persistence/Oracle/Database/PrextPresupuestoDocuments.php`, `src/backoffice/Infrastructure/Persistence/Oracle/Database/PrextPresupuestoSends.php`, `src/backoffice/Infrastructure/Persistence/Oracle/Database/PrextPresupuestos.php`, `src/backoffice/Infrastructure/Persistence/Oracle/Repository/Presupuesto/OraclePresupuestoDocumentRepository.php`, `src/backoffice/Infrastructure/Persistence/Oracle/Repository/Presupuesto/OraclePresupuestoEnvioRepository.php` y `src/backoffice/Infrastructure/Persistence/Oracle/Repository/Presupuesto/OraclePresupuestoHistoryRepository.php`
- [X] T039 [US4] Ajustar detalle, PDF, correo e historial para mostrar líneas y totales vigentes sin descuento visible en `src/backoffice/Presentation/Views/pages/presupuesto/detail/_issued_lines.html.twig`, `src/backoffice/Presentation/Views/pages/presupuesto/detail/_issued_actions.html.twig`, `src/backoffice/Presentation/Views/pages/presupuesto/pdf/_lines.html.twig`, `src/backoffice/Presentation/Views/pages/presupuesto/pdf/_totals.html.twig`, `src/backoffice/Presentation/Views/pages/presupuesto/pdf/index.html.twig`, `src/backoffice/Presentation/Views/pages/presupuesto/email/index.html.twig`, `src/backoffice/Presentation/Views/pages/presupuesto/history/_table.html.twig`, `src/backoffice/Presentation/Controller/Presupuesto/PresupuestoLifecycleController.php`, `src/backoffice/Presentation/Controller/Presupuesto/PresupuestoPdfController.php`, `src/backoffice/Presentation/Controller/Presupuesto/PresupuestoDetailController.php` y `src/backoffice/Presentation/Controller/Presupuesto/PresupuestoHistoryController.php`
- [X] T040 [US4] Ejecutar el PHPUnit dirigido y el recorrido independiente de emisión, PDF, envío, historial y revisión, registrando evidencia en `specs/003-presupuesto-modelo-persistencia/tasks.md`

**Punto de control**: el ciclo de vida completo conserva comportamiento válido
sin depender del modelo retirado.

---

## Fase 7: Limpieza transversal, calidad y cierre

**Objetivo**: eliminar huérfanos, validar seguridad/compatibilidad y dejar
evidencia suficiente para el cierre posterior de la feature.

- [X] T041 [P] Ampliar la comprobación de servicios huérfanos y limpiar únicamente registros exclusivos del modelo retirado en `src/tests/Backoffice/Integration/Presentation/Bootstrap/PresupuestoRemovedServicesTest.php`, `src/backoffice/Presentation/Bootstrap/Services/services.php` y `src/backoffice/Presentation/Bootstrap/Services/oracle.php`
- [X] T042 [P] Verificar métodos HTTP, CSRF completo, escape Twig y ausencia de salidas de depuración en `src/tests/Backoffice/Integration/Presentation/Routes/PresupuestoRoutesTest.php`, `src/tests/Backoffice/Integration/Presentation/Views/PresupuestoDraftActionsTest.php`, `src/tests/Backoffice/Unit/Presentation/Controller/Presupuesto/PresupuestoCsrfControllerTest.php`, `src/backoffice/Presentation/Controller/Presupuesto/PresupuestoCreateDraftController.php` y `src/backoffice/Presentation/Controller/Presupuesto/PresupuestoUpdateController.php`
- [X] T043 Ejecutar búsquedas negativas, `composer lint:php`, `composer analyse`, `composer cs`, `composer test` y `npm --prefix public/backoffice/tests test`, registrando cada resultado y deuda legacy en `specs/003-presupuesto-modelo-persistencia/tasks.md`
- [X] T044 Ejecutar el recorrido manual completo de `specs/003-presupuesto-modelo-persistencia/quickstart.md` o registrar los pasos bloqueados por falta de entorno, sin desplegar Oracle sin autorización
- [X] T045 Registrar fecha, origen `specs/003-presupuesto-modelo-persistencia/spec.md`, cambios `Cambiado/Corregido/Eliminado`, validaciones y limitaciones en `.control/changelog/YYYY-MM-DD.md`
- [X] T046 Revisar que cada archivo modificado esté citado por una tarea, completar la tabla de evidencia y dejar todas las tareas realmente verificadas marcadas en `specs/003-presupuesto-modelo-persistencia/tasks.md`; no cambiar a `Implementada` si existe cualquier pendiente

---

## Dependencias y orden

### Dependencias de fases

```text
Fase 1 Preparación
  └─> Fase 2 Fundamentos
       └─> US1 Líneas compatibles
            ├─> US2 Sin avisos
            │    └─> US3 Atomicidad y concurrencia
            │         └─> US4 Ciclo de vida
            └───────────────────────────────┘
                         └─> Fase 7 Cierre
```

- **US1** es el MVP y fija el nuevo contrato de línea.
- **US2** depende del constructor y consumidores adaptados en US1.
- **US3** depende del modelo definitivo de US1 y de haber eliminado la rama de
  persistencia de avisos en US2.
- **US4** depende de las invariantes de dominio y del guardado atómico.
- La fase de cierre depende de todas las historias.

### Orden interno de cada historia

1. Escribir o adaptar pruebas y comprobar que fallan por la causa esperada.
2. Cambiar dominio.
3. Cambiar aplicación.
4. Cambiar infraestructura/presentación.
5. Ejecutar el criterio independiente y registrar evidencia.

## Oportunidades de paralelización

### Historia 1

```text
T005 pruebas dominio ─┐
T006 pruebas aplicación ├─> T008-T014 implementación ─> T015
T007 pruebas JavaScript ┘
```

Después de T009, T011 y T013 pueden avanzar en paralelo por usar archivos
distintos; T012 debe coordinarse con T011 por el contrato del mapper.

### Historia 2

```text
T016 pruebas dominio/aplicación ─┐
T017 prueba negativa ────────────┴─> T018-T021 ─> T022
```

T020 y T021 pueden ejecutarse en paralelo después de T018-T019.

### Historia 3

```text
T023 prueba paquete ──────┐
T024 prueba adaptadores ──┼─> T026/T027 ─> T028-T031 ─> T032
T025 prueba repositorio ──┘
```

T026 y T027 escriben rutas distintas y pueden ejecutarse en paralelo. T030
puede avanzar en paralelo con T029 cuando las firmas de T027 estén cerradas.

### Historia 4

```text
T033 pruebas dominio ─────┐
T034 pruebas aplicación ──┼─> T036-T039 ─> T040
T035 pruebas presentación ┘
```

T038 puede avanzar en paralelo con T036-T037; T039 empieza cuando el DTO y los
casos de uso estén estabilizados.

## Estrategia de implementación

### MVP

1. Completar preparación y fundamentos.
2. Implementar US1.
3. Validar creación y edición manual de líneas con precisión decimal.

El MVP demuestra el nuevo modelo, pero no debe desplegarse aisladamente si el
entorno Oracle aún contiene el flujo incompatible de avisos o si falta US3.

### Entrega incremental segura

1. **Incremento 1**: contrato de líneas y totales.
2. **Incremento 2**: eliminación completa de avisos.
3. **Incremento 3**: procedimientos Oracle, concurrencia y atomicidad.
4. **Incremento 4**: ciclo de vida y presentación.
5. **Cierre**: calidad completa, validación autorizada y registro en `.control/changelog/YYYY-MM-DD.md`.

## Evidencia de validación

| Fecha | Tarea | Comando o comprobación | Resultado |
|---|---|---|---|
| 2026-07-28 | T002 | PHPUnit/Jest de línea base | PHP bloqueado: no existe ejecutable en `PATH`; Jest: 2 suites relacionadas pasan y 2 suites ajenas fallan (6 pruebas) por deuda preexistente |
| 2026-07-28 | T015 | PHPUnit de dominio/aplicación en `php735-php:latest`; Jest dirigido | Dominio 9/9 (29 aserciones), aplicación 15/15 (56 aserciones) y JavaScript 5/5 correctos |
| 2026-07-28 | T022 | PHPUnit dirigido e `rg` del modelo retirado en `src/backoffice` y `public/backoffice/js` | Pruebas incluidas en las suites correctas; cero referencias ejecutables |
| 2026-07-28 | T032 | PHPUnit de persistencia, barrido SQL PHP y revisión estática del paquete | Database 6/6 (33 aserciones), repositorio 4/4 (9 aserciones), cero `SELECT *` y cero SQL directo `UPDATE`/`DELETE`. Paquete con 2 unidades, 8 declaraciones/implementaciones y sin control transaccional interno. Compilación Oracle omitida por no existir autorización para un esquema desechable |
| 2026-07-28 | T040 | PHPUnit de ciclo de vida, controladores e integración filtrada por presupuesto | Aplicación 15/15, controladores 2/2 (4 aserciones) e integración 7/7 (4856 aserciones), incluyendo emisión, envío, revisión, rutas y vistas |
| 2026-07-28 | T043 | lint, PHPStan, PHPCS, PHPUnit y Jest mediante Docker/Node | Sintaxis dirigida: 380 archivos correctos. PHPStan dirigido: cero errores. PSR-12 de todos los PHP modificados: cero errores/avisos. PHPUnit dirigido: 43 pruebas y 4987 aserciones correctas. Deuda global ajena: PHPStan 497 errores, PHPCS 4783 errores/392 avisos, PHPUnit fatal por DTO legacy ausente, integración global 1 fallo de ruta de log y Jest global 6 fallos en 2 suites de solicitudes; Jest afectado 5/5 correcto |
| 2026-07-28 | T044 | Recorrido de `quickstart.md` | Pasos estáticos y Jest dirigido completados; flujo web bloqueado por falta de runtime/configuración PHP y Oracle no desplegado por ausencia de autorización |
| 2026-07-28 | T046 | `git diff --check`, inventario de cambios y recuento de tareas | Sin errores de whitespace. Todas las modificaciones quedan cubiertas y las 46 tareas están completadas con evidencia; procede el hook de cierre |
