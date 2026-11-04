# Tareas: selección de tasas en presupuestos

**Entrada**: [spec.md](./spec.md), [plan.md](./plan.md),
[research.md](./research.md), [data-model.md](./data-model.md),
[contracts/http.md](./contracts/http.md) y [quickstart.md](./quickstart.md).

## Formato y reglas de ejecución

- Cada tarea usa `- [ ] TNNN [P?] [USN?]` y cita todas las rutas que puede
  modificar.
- `[P]` solo indica paralelismo cuando no hay conflicto de archivos ni de estado.
- Las tareas de historias no comienzan hasta completar la fase fundamental.
- Una tarea se marca `[X]` únicamente después de implementar y verificar su
  resultado.
- Ninguna tarea autoriza DDL, DML, despliegue o rollback Oracle. T027 exige una
  autorización humana explícita nueva antes de ejecutarse.

## Fase 1: Preparación

**Propósito**: fijar las rutas reales, dependencias y límites antes de tocar
código.

- [X] T001 Confirmar fecha, alcance, dependencia de la feature 005, contexto activo y estructura afectada; actualizar cualquier divergencia en `.github/copilot-instructions.md`, `specs/006-modificar-pantalla-presupuestos/plan.md`, `specs/006-modificar-pantalla-presupuestos/quickstart.md` y `specs/006-modificar-pantalla-presupuestos/tasks.md`
- [X] T002 Inventariar mediante consultas de solo lectura el contrato Oracle vigente de `UIMPADM.PKG_PREINSEXT.INSERTAR_LINEA`, y registrar compatibilidad, objetos y limitaciones en `specs/006-modificar-pantalla-presupuestos/research.md` y `specs/006-modificar-pantalla-presupuestos/plan.md`

---

## Fase 2: Fundamentos compartidos

**Propósito**: preparar el snapshot de línea, el catálogo seleccionable y la
persistencia aditiva que necesitan las tres historias.

**⚠️ CRÍTICO**: ninguna historia puede completarse antes de esta fase.

- [X] T003 [P] Añadir caracterización unitaria de líneas legacy, snapshot de concepto, duplicados al reemplazar y revisiones en `app/tests/Backoffice/Unit/Domain/Presupuesto/PresupuestoTest.php`
- [X] T004 Implementar `conceptoPresupuesto` compatible con lectura legacy y las invariantes de tasa/concepto/unicidad al guardar en `app/backoffice/Domain/Entity/PresupuestoLinea.php` y `app/backoffice/Domain/Entity/Presupuesto.php`
- [X] T005 [P] Crear el read model, contrato, caso de uso de listado, doble en memoria y sus pruebas unitarias en `app/backoffice/Application/UseCase/Presupuesto/SelectableTasa/SelectablePresupuestoTasa.php`, `app/backoffice/Application/UseCase/Presupuesto/SelectableTasa/SelectablePresupuestoTasaRepositoryInterface.php`, `app/backoffice/Application/UseCase/Presupuesto/SelectableTasa/ListSelectablePresupuestoTasasUseCase.php`, `app/tests/Backoffice/Unit/Application/Presupuesto/InMemorySelectablePresupuestoTasaRepository.php` y `app/tests/Backoffice/Unit/Application/Presupuesto/ListSelectablePresupuestoTasasUseCaseTest.php`
- [X] T006 Implementar la consulta Oracle enlazada de tasas UXXI clasificadas, el repositorio y sus pruebas unitarias de filtro, orden y mapeo en `app/backoffice/Infrastructure/Persistence/Oracle/Database/PrextTasas.php`, `app/backoffice/Infrastructure/Persistence/Oracle/Repository/Presupuesto/OracleSelectablePresupuestoTasaRepository.php` y `app/tests/Backoffice/Unit/Infrastructure/Persistence/Oracle/Database/PrextTasasTest.php`
- [X] T007 Adaptar reconstitución e inserción de la instantánea de concepto mediante el procedimiento aditivo y cubrir sus parámetros en `app/backoffice/Infrastructure/Persistence/Mapper/Presupuesto/PresupuestoMapper.php`, `app/backoffice/Infrastructure/Persistence/Oracle/Database/PrextPresupuestos.php`, `app/tests/Backoffice/Unit/Infrastructure/Persistence/Mapper/PresupuestoMapperTest.php` y `app/tests/Backoffice/Unit/Infrastructure/Persistence/Oracle/Database/PrextPresupuestosTest.php`
- [X] T008 Crear preflight, columna nullable, índice único condicionado, procedimiento autónomo `insertar_linea_tasa`, validación y rollback guardado en `support/database/Migrations/31-07-2026/006-modificar-pantalla-presupuestos/00-preflight.sql`, `support/database/Migrations/31-07-2026/006-modificar-pantalla-presupuestos/01-linea-concepto.sql`, `support/database/Migrations/31-07-2026/006-modificar-pantalla-presupuestos/02-insertar-linea-tasa.sql`, `support/database/Migrations/31-07-2026/006-modificar-pantalla-presupuestos/03-validar.sql` y `support/database/Migrations/31-07-2026/006-modificar-pantalla-presupuestos/rollback.sql`
- [X] T009 Registrar el caso de uso y repositorio seleccionable sin cambiar rutas públicas en `app/backoffice/Presentation/Bootstrap/Services/services.php` y `app/backoffice/Presentation/Bootstrap/Services/oracle.php`

**Punto de control**: el dominio admite históricos, el catálogo elegible tiene
contrato propio y la persistencia está diseñada sin transformar datos existentes.

---

## Fase 3: Historia de usuario 1 — Añadir una línea desde una tasa importada (P1) 🎯 MVP

**Objetivo**: añadir una línea, seleccionar una tasa UXXI y completar concepto,
descripción y precio sin edición manual.

**Prueba independiente**: crear un borrador vacío, añadir una línea, seleccionar
una tasa y guardar modificando únicamente su cantidad; la línea y los totales
deben usar los valores autorizados de la tasa.

- [X] T010 [P] [US1] Añadir pruebas unitarias del listado de opciones en detalle y del guardado feliz ignorando valores derivados manipulados en `app/tests/Backoffice/Unit/Presentation/Controller/PresupuestoDetailControllerTest.php` y `app/tests/Backoffice/Unit/Application/Presupuesto/UpdateDraftPresupuestoUseCaseTest.php`
- [X] T011 [US1] Resolver tasas por lote y construir nuevas líneas con concepto, descripción e importe autoritativos en `app/backoffice/Application/UseCase/Presupuesto/UpdateDraft/UpdateDraftPresupuestoUseCase.php`
- [X] T012 [US1] Cargar el catálogo solo para borradores y entregar un fallo controlado sin opciones en `app/backoffice/Presentation/Controller/Presupuesto/PresupuestoDetailController.php`
- [X] T013 [P] [US1] Añadir etiquetas y mensajes base ES/EN para tasa, concepto, selector obligatorio y catálogo vacío en `app/backoffice/Presentation/Translations/messages.es.yaml` y `app/backoffice/Presentation/Translations/messages.en.yaml`
- [X] T014 [US1] Sustituir descripción y precio editables por selector, concepto y valores de solo lectura manteniendo cantidad y borrado en `app/backoffice/Presentation/Views/pages/presupuesto/detail/index.html.twig`, `app/backoffice/Presentation/Views/pages/presupuesto/detail/_draft_form.html.twig` y `app/backoffice/Presentation/Views/pages/presupuesto/detail/_draft_lines.html.twig`
- [X] T015 [US1] Implementar alta con `tasaId`, autocompletado, limpieza e índices monotónicos, y cubrirlos con Jest en `app/backoffice/wwwroot/js/pages/presupuestos/detail/draftLines.js` y `app/backoffice/wwwroot/tests/tests/presupuestoDraftLinesTest.js`

**Punto de control**: US1 es demostrable de forma independiente y constituye el
MVP funcional.

---

## Fase 4: Historia de usuario 2 — Editar y regularizar borradores (P1)

**Objetivo**: exigir tasa al volver a guardar líneas antiguas, cambiar una tasa
cuando se solicite y conservar snapshots completos cuando la selección no cambia.

**Prueba independiente**: abrir un borrador con línea manual, comprobar el
bloqueo, asignar una tasa y guardar; después cambiar solo cantidad y verificar
que el snapshot no se refresca silenciosamente.

- [X] T016 [P] [US2] Añadir pruebas unitarias de línea manual, línea vinculada sin concepto, cambio de tasa, misma tasa con snapshot completo y copia al crear revisión en `app/tests/Backoffice/Unit/Application/Presupuesto/UpdateDraftPresupuestoUseCaseTest.php` y `app/tests/Backoffice/Unit/Domain/Presupuesto/PresupuestoTest.php`
- [X] T017 [US2] Implementar regularización legacy, sustitución al cambiar tasa y preservación del snapshot con la misma selección en `app/backoffice/Application/UseCase/Presupuesto/UpdateDraft/UpdateDraftPresupuestoUseCase.php`, `app/backoffice/Domain/Entity/Presupuesto.php` y `app/backoffice/Domain/Entity/PresupuestoLinea.php`
- [X] T018 [US2] Representar líneas manuales, vinculadas sin concepto y con tasa no disponible sin modificar presupuestos fuera de edición en `app/backoffice/Presentation/Controller/Presupuesto/PresupuestoDetailController.php` y `app/backoffice/Presentation/Views/pages/presupuesto/detail/_draft_lines.html.twig`

**Punto de control**: US2 regulariza únicamente el borrador guardado y mantiene
intactos emitidos, históricos y ediciones canceladas.

---

## Fase 5: Historia de usuario 3 — Impedir asociaciones no válidas (P1)

**Objetivo**: bloquear tasas ausentes, repetidas o no disponibles sin borrar ni
reemplazar líneas automáticamente.

**Prueba independiente**: intentar guardar con una tasa repetida y con otra que
ya no sea seleccionable; ambos intentos deben fallar antes de escribir y
conservar el presupuesto anterior.

- [X] T019 [P] [US3] Añadir pruebas unitarias para tasa requerida, repetida, manual, desclasificada, inexistente, catálogo vacío y ausencia de escritura en `app/tests/Backoffice/Unit/Application/Presupuesto/UpdateDraftPresupuestoUseCaseTest.php`
- [X] T020 [US3] Implementar validación previa de formato, unicidad y disponibilidad con mensajes funcionales y operación atómica en `app/backoffice/Application/UseCase/Presupuesto/UpdateDraft/UpdateDraftPresupuestoUseCase.php`
- [X] T021 [P] [US3] Añadir mensajes de duplicidad y no disponibilidad y renderizar el aviso de catálogo vacío o selección inválida en `app/backoffice/Presentation/Translations/messages.es.yaml`, `app/backoffice/Presentation/Translations/messages.en.yaml` y `app/backoffice/Presentation/Views/pages/presupuesto/detail/_draft_lines.html.twig`
- [X] T022 [US3] Detectar duplicados, liberar la tasa al borrar y mantener defensa sin JavaScript, ampliando código y Jest focalizado en `app/backoffice/wwwroot/js/pages/presupuestos/detail/draftLines.js` y `app/backoffice/wwwroot/tests/tests/presupuestoDraftLinesTest.js`

**Punto de control**: las tres validaciones funcionales bloquean el guardado sin
alterar las demás líneas.

---

## Fase 6: Calidad, validación autorizada y cierre

**Propósito**: comprobar el conjunto con la puerta ligera acordada, validar la
integración Oracle solo con permiso y registrar evidencia verificable.

- [X] T023 Ejecutar y revisar la cobertura unitaria existente de autorización, CSRF, versión optimista y redirect/flash, registrando el resultado y cualquier nueva tarea necesaria antes de modificar producción en `app/tests/Backoffice/Unit/Presentation/Controller/Presupuesto/PresupuestoCsrfControllerTest.php` y `specs/006-modificar-pantalla-presupuestos/tasks.md`
- [X] T024 Ejecutar `composer lint:php` y registrar fecha, salida y resultado en `specs/006-modificar-pantalla-presupuestos/tasks.md`
- [X] T025 Ejecutar `composer test:unit` sin sustituirlo por suites completas; registrar éxito o el bloqueo preexistente verificable en `specs/006-modificar-pantalla-presupuestos/tasks.md`
- [X] T026 Ejecutar `npm test -- --runTestsByPath tests/presupuestoDraftLinesTest.js` desde `app/backoffice/wwwroot/tests` y registrar el resultado en `specs/006-modificar-pantalla-presupuestos/tasks.md`
- [ ] T027 Con autorización humana explícita, validar preflight, migración aditiva, procedimiento autónomo, unicidad condicionada y rollback guardado según `specs/006-modificar-pantalla-presupuestos/quickstart.md`, registrando comandos y resultados en `specs/006-modificar-pantalla-presupuestos/tasks.md`
- [X] T028 Actualizar estado, trazabilidad, limitaciones y evidencia final sin marcar Implementada mientras haya tareas pendientes en `specs/006-modificar-pantalla-presupuestos/spec.md`, `specs/006-modificar-pantalla-presupuestos/tasks.md` y `.control/changelog/2026-07-31.md`

No se añaden tareas PHPStan, PHPCS, suites PHPUnit completas, integración,
funcionales, `composer check` ni `quality:check`. La puerta completa permanece
en `deploy:promocionar` para promoción/producción.

---

## Dependencias y orden de historias

```text
Fase 1 Preparación
        ↓
Fase 2 Fundamentos
        ↓
US1 Selección y autocompletado (MVP)
        ↓
US2 Regularización y snapshots
        ↓
US3 Validaciones de asociaciones
        ↓
Fase 6 Calidad y cierre
```

- US1 depende del snapshot, catálogo seleccionable y persistencia de Fase 2.
- US2 depende de US1 porque amplía el mismo guardado y selector para líneas
  persistidas.
- US3 depende del contrato de US1 y de los estados legacy resueltos en US2.
- T027 puede prepararse después de T008, pero su ejecución requiere autorización
  y debe completarse antes del cierre de una implementación que despliegue el
  cambio Oracle.

## Oportunidades de paralelismo

### Fundamentos

```text
T003 caracterización de dominio
T005 contrato/read model/caso de uso seleccionable
```

Después de T005, T006 puede avanzar en paralelo con T007 si T004 ya fijó el
contrato de `PresupuestoLinea`.

### US1

```text
T010 pruebas PHP de aplicación/presentación
T013 traducciones ES/EN
```

T015 puede comenzar cuando T014 haya fijado el DOM definitivo.

### US2

T016 prepara los escenarios en archivos de prueba antes de T017; no es paralelo
con otras tareas que escriban esos mismos tests o entidades.

### US3

```text
T019 pruebas de aplicación
T021 traducciones y estados Twig
```

T022 comienza después de T021 para reutilizar el mensaje y DOM definitivos.

## Estrategia de implementación

### MVP primero

1. Completar Fases 1 y 2.
2. Completar US1 y demostrar su prueba independiente.
3. Mantener el cambio sin promoción hasta cerrar US2, US3 y Oracle.

### Entrega incremental

1. **US1** aporta selección, autocompletado y guardado autoritativo.
2. **US2** añade compatibilidad controlada con borradores existentes.
3. **US3** completa errores, duplicados y catálogo no disponible.
4. La fase final ejecuta exclusivamente lint, unitarias y Jest focalizado como
   puerta de desarrollo, más la validación Oracle separada y autorizada. Los
   recorridos manuales de `quickstart.md` son opcionales y no bloqueantes.

## Evidencia de validación

| Fecha | Tarea | Comando o comprobación | Resultado |
|---|---|---|---|
| 2026-07-31 | T001 | Revisión de spec, plan, feature 005, contexto activo, rutas e ignores | Alcance y estructura confirmados; feature 005 aporta en el árbol de desarrollo la clasificación requerida |
| 2026-07-31 | T002 | Consultas Oracle de solo lectura sobre `ALL_OBJECTS` y `ALL_ARGUMENTS` | `PKG_PREINSEXT` y cuerpo `VALID`; firma histórica de siete argumentos confirmada; procedimiento autónomo ausente |
| 2026-07-31 | T003-T022 | Pruebas focalizadas PHPUnit de dominio, aplicación, persistencia y presentación | 24 tests y 122 aserciones correctas, incluida cobertura CSRF |
| 2026-07-31 | T023 | `PresupuestoCsrfControllerTest.php` | 2 tests y 4 aserciones correctas; autorización, CSRF y redirect/flash conservados |
| 2026-07-31 | T024 | `composer lint:php` | 497 archivos comprobados; sin errores de sintaxis |
| 2026-07-31 | T025 | `composer test:unit` | Bloqueo preexistente: firma incompatible de `TipoCursoRepositoryInMemory::findOneByCodNum()` en `SolicitudRegistrationFlowTest.php:282`; las pruebas focalizadas de 006 pasan |
| 2026-07-31 | T026 | `npm test -- --runTestsByPath tests/presupuestoDraftLinesTest.js` | 1 suite y 5 tests correctos |
| 2026-07-31 | T027 | Revisión de autorización | Pendiente: los scripts están guardados pero no se ejecutó DDL, DML ni rollback Oracle |
| 2026-07-31 | T028 | Revisión de estado y trazabilidad | Feature conservada En implementación mientras T027 siga pendiente |
