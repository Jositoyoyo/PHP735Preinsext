# Tareas: actualización del módulo de tasas

**Entrada**: [spec.md](./spec.md), [plan.md](./plan.md) y artefactos de diseño de
`specs/004-actualizar-modulo-tasas/`

## Formato y reglas de ejecución

```text
- [ ] TNNN [P?] [USN?] Acción concreta en ruta exacta
```

- `[P]` indica que la tarea puede ejecutarse en paralelo después de completar
  sus dependencias y siempre que no coincidan los archivos modificados.
- `[US1]`, `[US2]` y `[US3]` enlazan con las historias de `spec.md`.
- Cada tarea se marca `[X]` únicamente después de ejecutar su validación y
  registrar evidencia.
- PHP y JavaScript seguirán el estilo limpio de módulos mantenidos distintos de
  tasas y presupuestos.
- Los scripts Oracle se preparan y revisan, pero no se ejecutan sin autorización
  humana explícita.

## Fase 1: Preparación y puerta de calidad

**Objetivo**: establecer las precondiciones de implementación y hacer que la
puerta canónica opere sobre la estructura `app/`.

- [X] T001 Verificar que `specs/004-actualizar-modulo-tasas/spec.md` esté en estado Aprobada y que la rama activa corresponda a la feature antes de modificar código
- [X] T002 [P] Corregir los scripts Composer de lint, análisis, PHPCS y pruebas para usar rutas `app/` en `composer.json`
- [X] T003 [P] Actualizar las suites PHPUnit de Backoffice y Preinsext a rutas `app/tests/` en `phpunit.xml.dist`
- [X] T004 [P] Actualizar alcance y exclusiones de PHP_CodeSniffer a rutas `app/` en `phpcs.xml`
- [X] T005 [P] Alinear `quality:unit_test`, `quality:integration_test`, `quality:functional_test`, `quality:test` y `quality:check` con Backoffice/Preinsext bajo `app/` en `support/deploy/quality.php`
- [X] T006 Validar sintaxis y grafo no destructivo de `deploy.php` y `support/deploy/quality.php`, y registrar comandos/resultados en `specs/004-actualizar-modulo-tasas/tasks.md`

---

## Fase 2: Fundamentos Oracle compartidos

**Objetivo**: preparar una migración secuencial, revisable y recuperable que
soporte todas las historias sin tocar migraciones históricas.

**Bloqueo**: esta fase crea scripts; su ejecución queda fuera de
`speckit.implement` salvo autorización humana expresa.

- [X] T007 Crear el diagnóstico de objetos, columnas, restricciones, índices, duplicados, referencias, tipo/longitud/precisión y longitud máxima real de `vprext_uxxi_tasas.codnum`, además del inventario completo de procedimientos y estado de `uimpadm.pkg_preinsext`, en `support/database/Migrations/30-07-2026/004-actualizar-modulo-tasas/01-preflight.sql`
- [X] T008 Crear la consolidación por `uxxi_id`, el ranking fecha/id, la reasignación de `prext_presupuesto_lineas.tasa_codnum` y el borrado controlado en `support/database/Migrations/30-07-2026/004-actualizar-modulo-tasas/02-consolidar-uxxi.sql`
- [X] T009 Crear la adición nullable de `descripcion_ingles`, sustitución de restricciones/índices y eliminación de las seis columnas en `support/database/Migrations/30-07-2026/004-actualizar-modulo-tasas/03-esquema.sql`
- [X] T010 Crear a partir de la exportación autorizada la declaración completa de `uimpadm.pkg_preinsext`, modificando solo las firmas de tasas y preservando todos los procedimientos ajenos, en `support/database/Migrations/30-07-2026/004-actualizar-modulo-tasas/04-pkg-preinsext-declare.sql`
- [X] T011 Crear a partir de la exportación autorizada el cuerpo completo de `uimpadm.pkg_preinsext`, modificando solo los procedimientos de tasas, preservando implementaciones ajenas y evitando `COMMIT` interno en tasas, en `support/database/Migrations/30-07-2026/004-actualizar-modulo-tasas/05-pkg-preinsext-body.sql`
- [X] T012 Crear comprobaciones finales de columnas, unicidad, huérfanos, firmas, conservación del inventario de procedimientos ajenos y objetos `VALID` en `support/database/Migrations/30-07-2026/004-actualizar-modulo-tasas/06-validar.sql`
- [X] T013 Revisar estáticamente el orden, parámetros enlazados, dependencias, no reversibilidad y copia recuperable de `support/database/Migrations/30-07-2026/004-actualizar-modulo-tasas/`, y registrar evidencia sin ejecutar SQL en `specs/004-actualizar-modulo-tasas/tasks.md`

**Punto de control**: la estrategia Oracle está lista para revisión humana; las
historias pueden implementarse contra el contrato final.

---

## Fase 3: Historia de usuario 1 — Mantener tasas sin datos retirados (P1)

**Objetivo**: conservar el CRUD manual con los datos vigentes, añadir la
descripción inglesa opcional y retirar los seis datos exclusivamente de tasas.

**Prueba independiente**: crear, consultar, modificar y eliminar una tasa
manual; comprobar que `descripcionIngles` admite `null`, que una petición legacy
ignora los campos retirados y que estos no aparecen en formularios, filtros,
listados ni detalle.

### Pruebas de US1

- [X] T014 [P] [US1] Escribir pruebas de dominio para retirada de propiedades, `descripcionIngles` nullable/longitud, sincronización y origen en `app/tests/Backoffice/Unit/Domain/Entity/TasaTest.php`
- [X] T015 [P] [US1] Adaptar la validación de comandos para la descripción inglesa y el ignore de campos legacy en `app/tests/Backoffice/Unit/Application/BackofficeWriteRequestValidationTest.php`
- [X] T016 [P] [US1] Adaptar pruebas de formulario para campos finales y ausencia de campos retirados en `app/tests/Backoffice/Unit/Presentation/Form/TasaFormFactoryTest.php`
- [X] T017 [P] [US1] Crear pruebas focalizadas de reconstitución, detalle y listado con `descripcion_ingles` en `app/tests/Backoffice/Unit/Infrastructure/Persistence/Mapper/TasaMapperTest.php`

### Implementación de US1

- [X] T018 [US1] Eliminar las seis propiedades y añadir `descripcionIngles` nullable a factorías, reconstitución, actualización, sincronización, invariantes y getters en `app/backoffice/Domain/Entity/Tasa.php`
- [X] T019 [P] [US1] Adaptar alta, normalización y whitelist de entrada a los campos finales en `app/backoffice/Application/UseCase/Tasa/Create/CreateTasaCommand.php` y `app/backoffice/Application/UseCase/Tasa/Create/CreateTasaUseCase.php`
- [X] T020 [P] [US1] Adaptar modificación manual/importada y whitelist de entrada a los campos finales en `app/backoffice/Application/UseCase/Tasa/Update/UpdateTasaCommand.php` y `app/backoffice/Application/UseCase/Tasa/Update/UpdateTasaUseCase.php`
- [X] T021 [P] [US1] Retirar el filtro de tipo e incorporar la descripción inglesa a proyecciones en `app/backoffice/Application/UseCase/Tasa/Get/TasaDetail.php`, `app/backoffice/Application/UseCase/Tasa/Listing/TasaListCriteria.php` y `app/backoffice/Application/UseCase/Tasa/Listing/TasaListItem.php`
- [X] T022 [US1] Adaptar lecturas, altas, actualizaciones y búsqueda por `uxxiId` al esquema final en `app/backoffice/Domain/Repository/TasaRepositoryInterface.php`, `app/backoffice/Infrastructure/Persistence/Oracle/Database/PrextTasas.php`, `app/backoffice/Infrastructure/Persistence/Oracle/Repository/Tasa/OracleTasaRepository.php`, `app/backoffice/Infrastructure/Persistence/Mapper/Tasa/TasaMapper.php`, `app/backoffice/Infrastructure/Persistence/Mapper/Tasa/TasaDetailMapper.php` y `app/backoffice/Infrastructure/Persistence/Mapper/Tasa/TasaListItemMapper.php`
- [X] T023 [US1] Incorporar `descripcionIngles`, retirar campos obsoletos y reconstruir el comando de edición con datos finales en `app/backoffice/Presentation/Form/Tasa/TasaFormFactory.php` y `app/backoffice/Presentation/Controller/Tasa/TasaEditFormController.php`
- [X] T024 [US1] Retirar datos obsoletos y mostrar ambas descripciones en `app/backoffice/Presentation/Views/pages/tasa/detail/index.html.twig`, `app/backoffice/Presentation/Views/pages/tasa/list/_filters.html.twig`, `app/backoffice/Presentation/Views/pages/tasa/list/_table.html.twig` y `app/backoffice/Presentation/Views/pages/tasa/list/_row.html.twig`
- [X] T025 [US1] Eliminar etiquetas/errores exclusivos de campos retirados y añadir textos de descripción inglesa en `app/backoffice/Presentation/Translations/messages.es.yaml` y `app/backoffice/Presentation/Translations/messages.en.yaml`
- [X] T026 [US1] Ejecutar las pruebas de US1 en `app/tests/Backoffice/Unit/Domain/Entity/TasaTest.php`, `app/tests/Backoffice/Unit/Application/BackofficeWriteRequestValidationTest.php`, `app/tests/Backoffice/Unit/Presentation/Form/TasaFormFactoryTest.php`, `app/tests/Backoffice/Unit/Infrastructure/Persistence/Mapper/TasaMapperTest.php` y `app/tests/Backoffice/Integration/Presentation/Routes/TasaRoutesTest.php`, completar el CRUD manual y registrar resultados en `specs/004-actualizar-modulo-tasas/tasks.md`

**Punto de control**: US1 funciona de forma independiente en PHP contra el
contrato final y no expone campos retirados.

---

## Fase 4: Historia de usuario 2 — Buscar e importar tasas desde UXXI (P1)

**Objetivo**: buscar por curso/año, validar la selección por la terna confirmada,
usar `codnum` como identidad y mantener importación/sincronización atómica.

**Prueba independiente**: buscar candidatos, importar uno, sincronizar cambios
de ambas descripciones/importe y repetir sin duplicar; bloquear selecciones
manipuladas, ambiguas o asociadas a otro curso/año.

### Pruebas de US2

- [X] T027 [P] [US2] Crear pruebas de selection ID, agrupación, normalización, ambigüedad y diferencias auxiliares en `app/tests/Backoffice/Unit/Application/Tasa/UxxiTasaRowGrouperTest.php`
- [X] T028 [P] [US2] Añadir pruebas del mapeo `codnum -> uxxiId`, `desid3 -> descripcionIngles` y auxiliares UXXI en `app/tests/Backoffice/Unit/Infrastructure/Persistence/Mapper/TasaMapperTest.php`
- [X] T029 [P] [US2] Adaptar pruebas de estados nuevo/cambiado/sin cambios/ambiguo/inválido/inconsistente y candidatos independientes en `app/tests/Backoffice/Unit/Application/Tasa/SearchTasasFromUxxiUseCaseTest.php`
- [X] T030 [P] [US2] Adaptar pruebas de validación vigente, idempotencia, sincronización inglesa, rechazo de contexto y rollback de lote en `app/tests/Backoffice/Unit/Application/Tasa/ImportTasasFromUxxiUseCaseTest.php`
- [X] T031 [P] [US2] Añadir regresión de autorización, método POST y CSRF válido/inválido de importación en `app/tests/Backoffice/Integration/Presentation/Routes/TasaRoutesTest.php` y `app/tests/Backoffice/Unit/Presentation/Controller/TasaImportFromUxxiControllerTest.php`

### Implementación de US2

- [X] T032 [US2] Remodelar la fila UXXI con los nueve campos confirmados, `codnum` como identidad, `desid3` nullable y hash de selección por terna en `app/backoffice/Application/UseCase/Tasa/ImportFromUxxi/UxxiTasaRow.php`
- [X] T033 [US2] Agrupar por selección y comparar curso, año, importe y ambas descripciones normalizadas ignorando auxiliares en `app/backoffice/Application/UseCase/Tasa/ImportFromUxxi/UxxiTasaRowGrouper.php`
- [X] T034 [US2] Sustituir `SELECT *` por la proyección confirmada con binds y adaptar el mapper/repositorio UXXI en `app/backoffice/Infrastructure/Persistence/Oracle/Database/PrextUxxiTasas.php`, `app/backoffice/Infrastructure/Persistence/Mapper/Tasa/UxxiTasaRowMapper.php` y `app/backoffice/Infrastructure/Persistence/Oracle/Repository/Tasa/OracleUxxiTasaQueryRepository.php`
- [X] T035 [US2] Incorporar descripción inglesa, estado `INCONSISTENT`, lookup por `uxxiId` y comparación de curso/año/datos sincronizables en `app/backoffice/Application/UseCase/Tasa/ImportFromUxxi/SearchTasaFromUxxiItem.php` y `app/backoffice/Application/UseCase/Tasa/ImportFromUxxi/SearchTasasFromUxxiUseCase.php`
- [X] T036 [US2] Revalidar filtro/selecciones antes de escribir y envolver el lote completo en `TransactionManagerInterface::transactional` con rollback técnico en `app/backoffice/Application/UseCase/Tasa/ImportFromUxxi/ImportTasasFromUxxiUseCase.php`
- [X] T037 [US2] Validar autorización y `_token` antes de construir el comando de importación en `app/backoffice/Presentation/Controller/Tasa/TasaImportFromUxxiController.php`
- [X] T038 [US2] Mostrar `codnum`, ambas descripciones, estados finales y el campo CSRF conservando selectores JavaScript en `app/backoffice/Presentation/Views/pages/tasa/import/_table.html.twig`
- [X] T039 [US2] Añadir mensajes de inconsistencia, descripción inglesa y ambigüedad final sin referencias retiradas en `app/backoffice/Presentation/Translations/messages.es.yaml` y `app/backoffice/Presentation/Translations/messages.en.yaml`
- [X] T040 [US2] Ejecutar pruebas UXXI de `app/tests/Backoffice/Unit/Application/Tasa/`, `app/tests/Backoffice/Unit/Infrastructure/Persistence/Mapper/TasaMapperTest.php`, `app/tests/Backoffice/Unit/Presentation/Controller/TasaImportFromUxxiControllerTest.php` y `app/tests/Backoffice/Integration/Presentation/Routes/TasaRoutesTest.php`, realizar los ocho escenarios de `specs/004-actualizar-modulo-tasas/quickstart.md` y registrar resultados en `specs/004-actualizar-modulo-tasas/tasks.md`

**Punto de control**: US2 importa y sincroniza por identidad estable sin
duplicados, reasignaciones ni escrituras parciales.

---

## Fase 5: Historia de usuario 3 — Conservar clasificación presupuestaria (P2)

**Objetivo**: conservar concepto y ámbito como único par clasificatorio de
`Tasa`, sin alterar datos homónimos de otros módulos.

**Prueba independiente**: crear, modificar, reconstituir y consultar una tasa
con concepto/ámbito; verificar que ambos se conservan y que tipo de curso,
alojamiento y semanas no intervienen.

### Pruebas e implementación de US3

- [X] T041 [US3] Reescribir pruebas de clasificación para el par concepto/ámbito y ausencia de metadatos retirados en `app/tests/Backoffice/Unit/Domain/Presupuesto/TasaBudgetMetadataTest.php`
- [X] T042 [US3] Añadir regresión que confirme que propiedades homónimas de cursos, solicitudes y presupuestos permanecen fuera del alcance en `app/tests/Backoffice/Unit/Domain/Presupuesto/TasaBudgetMetadataTest.php`
- [X] T043 [US3] Ajustar la validación y actualización de clasificación al par concepto/ámbito en `app/backoffice/Domain/Entity/Tasa.php`, `app/backoffice/Application/UseCase/Tasa/Create/CreateTasaCommand.php`, `app/backoffice/Application/UseCase/Tasa/Create/CreateTasaUseCase.php`, `app/backoffice/Application/UseCase/Tasa/Update/UpdateTasaCommand.php` y `app/backoffice/Application/UseCase/Tasa/Update/UpdateTasaUseCase.php`
- [X] T044 [US3] Confirmar persistencia y reconstitución de concepto/ámbito sin columnas retiradas en `app/backoffice/Infrastructure/Persistence/Oracle/Database/PrextTasas.php`, `app/backoffice/Infrastructure/Persistence/Mapper/Tasa/TasaMapper.php` y `app/backoffice/Infrastructure/Persistence/Mapper/Tasa/TasaDetailMapper.php`
- [X] T045 [US3] Conservar edición y consulta visible de concepto/ámbito sin controles retirados en `app/backoffice/Presentation/Form/Tasa/TasaFormFactory.php`, `app/backoffice/Presentation/Views/pages/tasa/detail/index.html.twig`, `app/backoffice/Presentation/Translations/messages.es.yaml` y `app/backoffice/Presentation/Translations/messages.en.yaml`
- [X] T046 [US3] Ejecutar `app/tests/Backoffice/Unit/Domain/Presupuesto/TasaBudgetMetadataTest.php`, completar el recorrido de clasificación/no regresión de US3 y registrar resultados en `specs/004-actualizar-modulo-tasas/tasks.md`

**Punto de control**: US3 conserva la clasificación aprobada y no modifica los
conceptos equivalentes de otros agregados.

---

## Fase 6: Calidad, integración y cierre

**Objetivo**: demostrar cobertura completa, dejar evidencia reproducible y
preparar la revisión sin ejecutar operaciones productivas.

- [X] T047 Buscar consumidores activos de las seis propiedades/columnas retiradas en `app/backoffice/` y `app/tests/Backoffice/`, y registrar resultados y excepciones homónimas válidas en `specs/004-actualizar-modulo-tasas/tasks.md`
- [ ] T048 Ejecutar PHPUnit focalizado sobre `app/tests/Backoffice/Unit/Domain/Entity/TasaTest.php`, `app/tests/Backoffice/Unit/Application/Tasa/`, `app/tests/Backoffice/Unit/Infrastructure/Persistence/Mapper/` y `app/tests/Backoffice/Unit/Presentation/`
- [ ] T049 Ejecutar la suite PHPUnit completa definida por `phpunit.xml.dist` y registrar el resultado en `specs/004-actualizar-modulo-tasas/tasks.md`
- [ ] T050 Crear la regresión de selección total e individual de importación en `app/backoffice/wwwroot/tests/tests/tasaImportSelectionTest.js`, ejecutar la suite JavaScript de `app/backoffice/wwwroot/tests/` y registrar el resultado en `specs/004-actualizar-modulo-tasas/tasks.md`
- [X] T051 Ejecutar parallel-lint mediante la tarea configurada en `composer.json` y registrar el resultado en `specs/004-actualizar-modulo-tasas/tasks.md`
- [ ] T052 Ejecutar PHPStan nivel 4 mediante la tarea configurada en `composer.json` y registrar el resultado en `specs/004-actualizar-modulo-tasas/tasks.md`
- [ ] T053 Ejecutar PHP_CodeSniffer mediante `phpcs.xml` y la tarea configurada en `composer.json`, y registrar el resultado en `specs/004-actualizar-modulo-tasas/tasks.md`
- [ ] T054 Ejecutar `quality:check` mediante `deploy.php` sin despliegue, revisar el grafo afectado y registrar el resultado en `specs/004-actualizar-modulo-tasas/tasks.md`
- [ ] T055 Completar el smoke test de `specs/004-actualizar-modulo-tasas/quickstart.md`, actualizar evidencia y limitaciones en `specs/004-actualizar-modulo-tasas/tasks.md` y registrar el cierre material en `.control/changelog/2026-07-30.md`

---

## Dependencias y orden de ejecución

### Dependencias de fases

```text
Fase 1: Preparación
    ↓
Fase 2: Fundamentos Oracle
    ↓
Fase 3: US1 ──→ Fase 4: US2
    │                 │
    └────→ Fase 5: US3
                      ↓
             Fase 6: Calidad y cierre
```

- T001 bloquea cualquier modificación de implementación.
- T002–T005 pueden realizarse en paralelo después de T001; T006 depende de
  ellas.
- T007–T012 son secuenciales por contrato aunque creen archivos distintos;
  T013 depende de los seis.
- US1 depende de Fases 1 y 2 porque define el agregado y persistencia
  compartidos.
- US2 depende de US1 para `Tasa`, `descripcionIngles` y lookup persistido.
- US3 depende de US1; puede avanzar en paralelo con US2 cuando no coincidan los
  archivos, pero T043–T045 deben coordinarse con cualquier tarea US2 que toque
  esas rutas.
- La Fase 6 requiere US1, US2 y US3 completas.

### Dependencias internas por historia

- **US1**: T014–T017 → T018 → T019–T021 → T022 → T023–T025 → T026.
- **US2**: T027–T031 → T032 → T033–T035 → T036–T039 → T040.
- **US3**: T041–T042 → T043–T045 → T046.

## Oportunidades de paralelización

### US1

```text
T014  Pruebas de dominio
T015  Pruebas de comandos       ──en paralelo──> T018 y después implementación
T016  Pruebas de formulario
T017  Pruebas de mappers
```

Después de T018, T019, T020 y T021 pueden avanzar en paralelo porque modifican
rutas distintas.

### US2

```text
T027  Pruebas de agrupación
T028  Pruebas de mapper         ──en paralelo──> T032–T035
T029  Pruebas de búsqueda
T030  Pruebas de importación
T031  Pruebas HTTP/CSRF
```

T033 y T034 pueden avanzar en paralelo después de T032 si se acuerda primero la
firma final de `UxxiTasaRow`.

### US3

T041 y T042 comparten archivo y no deben ejecutarse simultáneamente. Tras
completarlas, T043, T044 y T045 pueden repartirse por capas, coordinando los
archivos ya modificados por US1.

### Cierre

Los comandos de T048 y T050–T053 pueden procesarse en entornos independientes,
pero sus tareas se cierran de forma secuencial para registrar evidencia sin
conflictos en `tasks.md`. T049 y T054 se ejecutan después como puertas
integradas.

## Estrategia de implementación

### Incremento inicial

1. Completar preparación y scripts Oracle sin ejecutarlos.
2. Implementar US1 con pruebas primero.
3. Validar el CRUD manual de forma aislada.

US1 es el MVP funcional local. No es desplegable contra producción por sí solo
porque comparte el cambio de esquema con US2.

### Mínimo desplegable

El mínimo desplegable incluye Fundamentos + US1 + US2 + US3 y toda la Fase 6.
La migración y la aplicación deben promocionarse de forma coordinada en una
ventana autorizada.

### Disciplina de cada tarea

1. Leer la tarea pendiente y sus archivos.
2. Escribir o ajustar la prueba cuando corresponda.
3. Confirmar el fallo esperado si es técnicamente viable.
4. Implementar solo el alcance citado.
5. Ejecutar la validación focalizada.
6. Registrar resultado y marcar `[X]`.

## Evidencia de validación

Completar durante la implementación. No se marca una tarea sin evidencia
verificable.

| Fecha | Tarea | Comando o comprobación | Resultado |
|---|---|---|---|
| 2026-07-30 | T001 | Hook `speckit.spec-status.before-implement`, estado y `git branch --show-current` | Spec verificada como Aprobada antes de transicionar; rama `feature---004-tasas`; transición registrada a En implementación |
| 2026-07-30 | T002–T005 | Parseo JSON/XML y revisión de rutas de Composer, PHPUnit, PHPCS y Deployer | Configuración alineada con `app/backoffice`, `app/preinsext` y ambas familias de tests bajo `app/tests` |
| 2026-07-30 | T006 | PHP 7.3 Docker: `php -l deploy.php`, `php -l support/deploy/quality.php` y listado Deployer | Sintaxis correcta y tareas `quality:*` registradas; `tree` no se ejecutó porque `disabled_commands.php` prohíbe su invocación CLI directa |
| 2026-07-30 | T007 | Revisión estática de `01-preflight.sql` | Diagnóstico no destructivo de objetos, metadatos y valores de `codnum`, duplicados, referencias e inventario completo del paquete; SQL no ejecutado |
| 2026-07-30 | T008 | Revisión estática de `02-consolidar-uxxi.sql` | Ranking determinista, reasignación previa, borrado de perdedores y comprobación final sin `COMMIT` interno; SQL no ejecutado |
| 2026-07-30 | T009 | Revisión estática de `03-esquema.sql` | Ancho de `uxxi_id` derivado de metadatos, descripción inglesa nullable, constraints finales y seis columnas retiradas; DDL no ejecutado |
| 2026-07-30 | T010–T011 | Exportación Oracle de solo lectura de `ALL_SOURCE` y comparación normalizada | Declaración y cuerpo completos con 34 procedimientos; bloques ajenos a tasas idénticos a la exportación vigente; tasas sin parámetros retirados ni `COMMIT`/`ROLLBACK` internos |
| 2026-07-30 | T012 | Revisión estática de `06-validar.sql` | Comprueba columnas, constraints, duplicados, huérfanos, objetos `VALID`, inventario simétrico y firmas completas de tasas; SQL no ejecutado |
| 2026-07-30 | T013 | Barrido de los seis scripts, orden nominal y búsqueda de placeholders/espacios finales | Secuencia 01–06 completa, copia recuperable exigida, sin placeholders ni espacios finales; no se ejecutó SQL, DDL ni DML |
| 2026-07-30 | T014–T017 | Ejecución inicial de las cuatro pruebas focalizadas de US1 antes de implementar | Fallo esperado por ausencia de `descripcionIngles`, firmas antiguas y propiedades retiradas; ciclo TDD confirmado |
| 2026-07-30 | T018–T025 | `php -l` sobre Tasa y sus capas de aplicación, persistencia y presentación; barrido focalizado de nombres retirados | Sintaxis correcta; entidad, comandos, proyecciones, Oracle, formulario, vistas y traducciones usan el contrato final; las coincidencias restantes de `num_semanas` pertenecen a otros módulos |
| 2026-07-30 | T026 | PHPUnit focalizado de entidad, validación, formulario, mappers y rutas de tasas en PHP 7.3 Docker | 10 pruebas, 28 aserciones, resultado OK; CRUD manual cubierto en dominio/aplicación/presentación sin ejecutar la migración Oracle pendiente de autorización |
| 2026-07-30 | T027–T031 | Pruebas UXXI escritas antes de adaptar la implementación | Fallos esperados en firma nullable, agrupación auxiliar e identidad; añadidas regresiones de estados, transacción, autorización, POST y CSRF |
| 2026-07-30 | T032–T039 | `php -l` sobre importación, mappers, consulta UXXI y controlador; revisión de proyección SQL y plantilla | Sintaxis correcta; nueve columnas explícitas con binds, `codnum`/`desid3`, terna de selección, lookup por `uxxiId`, lote transaccional y `_token` correcto |
| 2026-07-30 | T040 | PHPUnit de Application/Tasa, mapper focalizado, controlador y rutas en PHP 7.3 Docker | 21 pruebas, 62 aserciones, resultado OK; cubiertos los ocho escenarios UXXI de quickstart mediante las pruebas automatizadas |
| 2026-07-30 | T041–T045 | Pruebas y revisión por capas del par concepto/ámbito y reflexión sobre agregados homónimos | Tasa conserva solo concepto/ámbito con catálogo vigente; Curso, Solicitud y Presupuesto conservan sus propiedades homónimas |
| 2026-07-30 | T046 | PHPUnit `TasaBudgetMetadataTest.php` en PHP 7.3 Docker | 4 pruebas, 13 aserciones, resultado OK; clasificación, sincronización y no regresión verificadas |
| 2026-07-30 | T047 | `rg` focalizado sobre propiedades y columnas retiradas en código y pruebas Backoffice | Sin consumidores activos en Tasa; `aceCodigo` solo permanece como auxiliar confirmado de la fila UXXI y las demás coincidencias son pruebas negativas o propiedades homónimas de otros módulos |
| 2026-07-30 | T050 (parcial) | Jest global y Jest focalizado `tests/tasaImportSelectionTest.js` | Regresión nueva: 2 pruebas OK. Suite global: 11 pruebas OK y 6 fallos preexistentes en solicitudes (DataTable y módulo `gestion/logModal` ausente); tarea no cerrada |
| 2026-07-30 | T051 | `composer lint:php` en contenedor sobre `app/backoffice app/preinsext` | 493 archivos comprobados; sin errores de sintaxis |
