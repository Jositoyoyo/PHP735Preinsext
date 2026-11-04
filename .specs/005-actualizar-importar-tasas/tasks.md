# Tareas: clasificación presupuestaria al importar tasas

**Entrada**: [spec.md](./spec.md), [plan.md](./plan.md) y artefactos de diseño de
`specs/005-actualizar-importar-tasas/`

## Formato y reglas de ejecución

```text
- [ ] TNNN [P?] [USN?] Acción concreta en ruta exacta
```

- `[P]` identifica tareas paralelizables después de completar sus dependencias
  y siempre que no coincidan los archivos modificados.
- `[US1]` y `[US2]` enlazan con las historias de usuario de `spec.md`.
- Cada tarea debe marcarse `[X]` únicamente después de ejecutar su validación y
  registrar evidencia en este archivo.
- Ninguna tarea puede ampliar los archivos citados sin actualizar antes
  `plan.md` y esta lista.
- Los scripts Oracle se pueden crear y revisar, pero solo se ejecutarán con
  autorización humana explícita.
- La implementación solo puede comenzar con `spec.md` en estado Aprobada y
  después de ejecutar el hook constitucional previo.

## Fase 1: Preparación

**Objetivo**: establecer gates, línea base y trazabilidad antes de modificar
código.

- [X] T001 Verificar que `specs/005-actualizar-importar-tasas/spec.md` está Aprobada y `.specify/feature.json` apunta a la feature; si la ejecución no ocurre el 31-07-2026, sustituir las rutas fechadas por fechas reales y concretas en `specs/005-actualizar-importar-tasas/plan.md`, `specs/005-actualizar-importar-tasas/quickstart.md` y `specs/005-actualizar-importar-tasas/tasks.md` antes de crear archivos
- [X] T002 Comprobar disponibilidad de Docker/PHP y ejecutar la línea base focalizada indicada en `specs/005-actualizar-importar-tasas/quickstart.md`, registrando comandos, resultados y fallos preexistentes en `specs/005-actualizar-importar-tasas/tasks.md`
- [X] T003 Revisar que el alcance y los archivos previstos de `specs/005-actualizar-importar-tasas/plan.md` siguen siendo coherentes con el código activo, crear las exclusiones Docker requeridas en `.dockerignore` y registrar cualquier divergencia antes de editar en `specs/005-actualizar-importar-tasas/tasks.md`

**Punto de control**: la feature está aprobada, activa y dispone de una línea
base reproducible.

---

## Fase 2: Fundamentos compartidos

**Objetivo**: preparar la compatibilidad Oracle y los textos compartidos que
bloquean ambos incrementos.

- [X] T004 [P] Crear el diagnóstico de tabla, columnas, definición de `ck_tasas_pres_ambito`, definición de `ck_tasas_pres_clasificacion`, valores de ámbito y estado del paquete en `support/database/Migrations/31-07-2026/005-actualizar-importar-tasas/01-preflight.sql`, tras confirmar la fecha en T001
- [X] T005 Crear la reparación idempotente y autorizada del prerrequisito `ck_tasas_pres_clasificacion` en `support/database/Migrations/31-07-2026/005-actualizar-importar-tasas/00-reparar-clasificacion.sql` y la sustitución focalizada y compatible de `ck_tasas_pres_ambito` para `CURSO`, `TIPO_CURSO`, `GENERAL`, `CEFE` y `CUCE` en `support/database/Migrations/31-07-2026/005-actualizar-importar-tasas/02-ambito-constraint.sql`, tras confirmar la fecha en T001
- [X] T006 [P] Crear las comprobaciones posteriores del catálogo, pareja, columnas, datos y paquete en `support/database/Migrations/31-07-2026/005-actualizar-importar-tasas/03-validar.sql`, tras confirmar la fecha en T001
- [X] T007 Crear la reversión condicional que aborte ante filas CEFE/CUCE y restaure el check anterior solo cuando sea seguro en `support/database/Migrations/31-07-2026/005-actualizar-importar-tasas/rollback.sql`, tras confirmar la fecha en T001
- [X] T008 Revisar estáticamente orden, esquemas explícitos, ausencia de DML de conversión, abortos seguros y reversibilidad de `support/database/Migrations/31-07-2026/005-actualizar-importar-tasas/`, tras confirmar la fecha en T001, y registrar la evidencia sin ejecutar SQL en `specs/005-actualizar-importar-tasas/tasks.md`
- [X] T009 [P] Añadir etiqueta específica «Ámbito de presupuesto», placeholder obligatorio y mensajes de concepto/ámbito requerido e inválido en `app/backoffice/Presentation/Translations/messages.es.yaml` y `app/backoffice/Presentation/Translations/messages.en.yaml`

**Punto de control**: los catálogos son persistibles y los textos compartidos
están definidos; todavía no se ha ejecutado DDL.

---

## Fase 3: Historia de usuario 1 — Clasificar un lote al importarlo (P1)

**Objetivo**: importar tasas nuevas o sincronizables aplicando a todo el lote la
misma pareja elegida expresamente.

**Prueba independiente**: buscar un lote con tasas nuevas y sincronizables,
marcarlas, elegir concepto y ámbito, importar y comprobar que todas conservan
la misma pareja. La repetición idempotente se comprueba de forma automatizada
en el caso de uso porque las filas `UNCHANGED` no son seleccionables en la UI.

### Pruebas de US1

- [X] T010 [P] [US1] Ampliar las pruebas de dominio para pareja completa, cambio real, repetición idempotente y preservación durante sincronización en `app/tests/Backoffice/Unit/Domain/Presupuesto/TasaBudgetMetadataTest.php`
- [X] T011 [P] [US1] Añadir pruebas de comando y caso de uso para normalización, lote nuevo/sincronizable, misma pareja, contadores e idempotencia en `app/tests/Backoffice/Unit/Application/Tasa/ImportTasasFromUxxiUseCaseTest.php`
- [X] T012 [P] [US1] Ampliar la prueba del controlador para verificar `concepto_presupuesto` y `ambito_presupuesto` después de autorización y CSRF en `app/tests/Backoffice/Unit/Presentation/Controller/TasaImportFromUxxiControllerTest.php`
- [X] T013 [P] [US1] Crear la prueba de estructura del formulario con CSRF, nombres, `required`, opciones vacías y catálogos exactos en `app/tests/Backoffice/Integration/Presentation/Views/TasaImportViewTest.php`
- [X] T014 [P] [US1] Ampliar la regresión JavaScript para exigir fila, concepto y ámbito antes de habilitar el botón en `app/backoffice/wwwroot/tests/tests/tasaImportSelectionTest.js`

### Implementación de US1

- [X] T015 [US1] Hacer que la clasificación exija pareja completa, detecte cambios y preserve fecha en repeticiones idempotentes en `app/backoffice/Domain/Entity/Tasa.php`
- [X] T016 [US1] Incorporar concepto y ámbito normalizados con getters al contrato de entrada en `app/backoffice/Application/UseCase/Tasa/ImportFromUxxi/ImportTasasFromUxxiCommand.php`
- [X] T017 [US1] Aplicar la pareja del comando a altas y sincronizaciones dentro de la transacción única, guardando y contando solo cambios reales, en `app/backoffice/Application/UseCase/Tasa/ImportFromUxxi/ImportTasasFromUxxiUseCase.php`
- [X] T018 [US1] Extraer ambos parámetros POST y construir el comando ampliado sin alterar autorización, CSRF ni redirects en `app/backoffice/Presentation/Controller/Tasa/TasaImportFromUxxiController.php`
- [X] T019 [US1] Renderizar ambos selectores obligatorios, vacíos y junto a «Importar seleccionadas», usando la etiqueta específica «Ámbito de presupuesto» y las opciones traducidas, en `app/backoffice/Presentation/Views/pages/tasa/import/_table.html.twig`
- [X] T020 [US1] Condicionar el botón a selección más concepto y ámbito, conservando selección total e indeterminate, en `app/backoffice/wwwroot/js/pages/tasas/importSelection.js`
- [X] T021 [US1] Ejecutar las pruebas de US1 de `app/tests/Backoffice/Unit/Domain/Presupuesto/TasaBudgetMetadataTest.php`, `app/tests/Backoffice/Unit/Application/Tasa/ImportTasasFromUxxiUseCaseTest.php`, `app/tests/Backoffice/Unit/Presentation/Controller/TasaImportFromUxxiControllerTest.php`, `app/tests/Backoffice/Integration/Presentation/Views/TasaImportViewTest.php` y `app/backoffice/wwwroot/tests/tests/tasaImportSelectionTest.js`, completar la prueba independiente y registrar resultados en `specs/005-actualizar-importar-tasas/tasks.md`

**Punto de control**: US1 funciona de extremo a extremo con entradas válidas y
puede demostrarse independientemente de US2.

---

## Fase 4: Historia de usuario 2 — Impedir importaciones sin clasificación válida (P1)

**Objetivo**: rechazar entradas ausentes, parciales o manipuladas antes de
consultar o escribir y demostrar rollback después de una escritura intermedia.

**Prueba independiente**: intentar importar sin concepto, sin ámbito, con
pareja parcial y con cada valor fuera del catálogo; comprobar que UXXI y la
transacción no se invocan cuando no corresponde y que un fallo en la segunda
escritura restaura todo el lote.

### Pruebas de US2

- [X] T022 [US2] Añadir casos de concepto/ámbito ausente, parcial, `SECRETARIA`, `CURSO`, `TIPO_CURSO` y desconocido, verificando rechazo antes de fuente/transacción, en `app/tests/Backoffice/Unit/Application/Tasa/ImportTasasFromUxxiUseCaseTest.php`
- [X] T023 [US2] Reemplazar el doble de fallo previo al callback por una transacción con snapshot y fallo en la segunda escritura que demuestre rollback real en `app/tests/Backoffice/Unit/Application/Tasa/ImportTasasFromUxxiUseCaseTest.php`
- [X] T024 [P] [US2] Añadir pruebas de pareja parcial rechazada por el agregado y ausencia de mutación tras el error en `app/tests/Backoffice/Unit/Domain/Presupuesto/TasaBudgetMetadataTest.php`

### Implementación de US2

- [X] T025 [US2] Validar presencia y allowlists con `TasaConceptoPresupuesto` y `TasaAmbitoPresupuesto` antes de consultar UXXI o abrir transacción en `app/backoffice/Application/UseCase/Tasa/ImportFromUxxi/ImportTasasFromUxxiUseCase.php`
- [X] T026 [US2] Verificar que los errores específicos se propagan por flash/redirect sin preservar la clasificación ni relajar selección, autorización o CSRF en `app/backoffice/Presentation/Controller/Tasa/TasaImportFromUxxiController.php` y `app/backoffice/Presentation/Views/pages/tasa/import/_table.html.twig`
- [X] T027 [US2] Ejecutar las pruebas de US2 en `app/tests/Backoffice/Unit/Application/Tasa/ImportTasasFromUxxiUseCaseTest.php` y `app/tests/Backoffice/Unit/Domain/Presupuesto/TasaBudgetMetadataTest.php`, completar la matriz de errores de `specs/005-actualizar-importar-tasas/quickstart.md` y registrar resultados en `specs/005-actualizar-importar-tasas/tasks.md`

**Punto de control**: US2 rechaza entradas inválidas sin efectos laterales y
demuestra rollback del lote.

---

## Fase 5: Calidad, integración y cierre

**Objetivo**: validar conjuntamente ambas historias, aplicar el ajuste Oracle
con autorización y dejar evidencia reproducible.

- [X] T028 Ejecutar PHPUnit focalizado para `app/tests/Backoffice/Unit/Domain/Presupuesto/TasaBudgetMetadataTest.php`, `app/tests/Backoffice/Unit/Application/Tasa/ImportTasasFromUxxiUseCaseTest.php`, `app/tests/Backoffice/Unit/Presentation/Controller/TasaImportFromUxxiControllerTest.php` y `app/tests/Backoffice/Integration/Presentation/Views/TasaImportViewTest.php`, registrando el resultado en `specs/005-actualizar-importar-tasas/tasks.md`
- [X] T029 [P] Ejecutar la regresión Jest de `app/backoffice/wwwroot/tests/tests/tasaImportSelectionTest.js` y registrar resultado y fallos preexistentes ajenos en `specs/005-actualizar-importar-tasas/tasks.md`
- [X] T030 Ejecutar `composer lint:php`, `composer test:unit` y, por existir cambios JavaScript, el Jest focalizado de `app/backoffice/wwwroot/tests/tests/tasaImportSelectionTest.js`, registrando resultados en `specs/005-actualizar-importar-tasas/tasks.md`
- [ ] T031 Con autorización humana explícita, ejecutar la reparación de prerrequisito `00-reparar-clasificacion.sql` solo si el preflight demuestra su ausencia y después `01-preflight.sql`, `02-ambito-constraint.sql` y `03-validar.sql` de `support/database/Migrations/31-07-2026/005-actualizar-importar-tasas/`; en un clon no productivo probar restauración sin CEFE/CUCE, reaplicar el constraint final, probar el aborto con una fila CEFE/CUCE y registrar definiciones, conteos y resultados en `specs/005-actualizar-importar-tasas/tasks.md`
- [ ] T032 Completar el contrato HTTP, los escenarios UXXI y el smoke test de `specs/005-actualizar-importar-tasas/quickstart.md`, registrando resultados y limitaciones en `specs/005-actualizar-importar-tasas/tasks.md`
- [X] T033 Revisar trazabilidad RF/RN/VAL, confirmar que todos los archivos modificados aparecen en una tarea y actualizar validaciones y limitaciones finales en `specs/005-actualizar-importar-tasas/tasks.md`
- [ ] T034 Registrar la implementación y sus validaciones en `.control/changelog/2026-07-31.md` tras confirmar o actualizar la fecha en T001, comprobar que no quedan tareas pendientes y dejar preparada la transición constitucional de `specs/005-actualizar-importar-tasas/spec.md`

---

## Dependencias y orden de ejecución

### Dependencias de fases

```text
Fase 1: Preparación
    ↓
Fase 2: Fundamentos compartidos
    ↓
Fase 3: US1 — lote válido
    ↓
Fase 4: US2 — rechazos y rollback
    ↓
Fase 5: Calidad, Oracle autorizado y cierre
```

- T001 bloquea toda modificación de implementación.
- T002 y T003 dependen de T001.
- T004 y T009 pueden avanzar en paralelo; T005 depende de T004; T006 puede
  prepararse en paralelo con T005; T007 depende de T004–T005; T008 depende de
  T004–T007.
- US1 depende de T008 y T009.
- US2 depende de US1 porque amplía los mismos límites de dominio y aplicación.
- La Fase 5 requiere ambas historias completas.
- T031 requiere autorización humana explícita y los gates T028–T030 superados.
- T034 requiere T028–T033 y toda limitación documentada.

### Dependencias internas de US1

```text
T010–T014 (pruebas)
      ↓
T015 (dominio) → T016 (comando) → T017 (caso de uso)
                                      ↓
T018 (controlador) → T019 (Twig) → T020 (JavaScript)
                                      ↓
                                    T021
```

- T010–T014 son paralelizables porque modifican archivos distintos.
- T015 y T016 pueden avanzar en paralelo después de sus pruebas; T017 depende
  de ambos.
- T018 depende de T016; T019 depende de T009; T020 depende del contrato DOM
  definido por T019.

### Dependencias internas de US2

```text
T022 ─┐
T023 ─┼→ T025 → T026 → T027
T024 ─┘
```

- T024 puede avanzar en paralelo con T022–T023.
- T025 depende de las pruebas de aplicación; T026 depende de los mensajes
  compartidos de T009 y de la validación de T025.

## Oportunidades de paralelización

### Fundamentos

```text
T004  Preflight Oracle ───────────────┐
T009  Traducciones ES/EN ─────────────┴─ trabajo paralelo sin archivos comunes
```

### US1

```text
T010  Dominio
T011  Aplicación
T012  Controlador       ──en paralelo──> implementación de sus límites
T013  Twig
T014  JavaScript
```

Después, T015 y T016 pueden ejecutarse en paralelo. T018 puede avanzar cuando
T016 esté completo mientras T017 termina, siempre que no se cierre la historia
hasta integrar ambos.

### US2

```text
T022–T023  Casos de uso y rollback
T024       Invariante de dominio       ──en paralelo──> T025–T026
```

### Cierre

T029 puede ejecutar Jest en paralelo con la preparación de T028, siempre que el
código ya esté estabilizado y no haya ediciones concurrentes.

## Estrategia de implementación

### MVP

El MVP es US1 después de las Fases 1 y 2:

1. Preparar el constraint Oracle y traducciones.
2. Hacer change-aware la clasificación.
3. Transportar y aplicar una pareja válida.
4. Añadir selectores y gating.
5. Demostrar el lote válido e idempotente.

US1 entrega el valor principal, pero no debe desplegarse hasta completar US2,
porque la validación de entradas manipuladas es obligatoria para el contrato.

### Entrega incremental

1. **Fundamentos**: artefactos Oracle revisables y textos.
2. **US1**: camino feliz completo, probado e idempotente.
3. **US2**: validaciones defensivas y rollback demostrado.
4. **Cierre**: puertas completas, ejecución Oracle autorizada y smoke test.

## Evidencia de validación

| Fecha | Tarea | Comando o comprobación | Resultado |
|---|---|---|---|
| 2026-07-31 | T001 | Hook `speckit.spec-status.before-implement` y revisión de `.specify/feature.json` | `Aprobada -> En implementación`; feature 005 activa, 34 tareas y sin aclaraciones |
| 2026-07-31 | T002 | PHPUnit focalizado de caso de uso, dominio y controlador; Jest focalizado | Caso de uso 4/18 OK; controlador 3/6 OK; Jest 2/2 OK; dominio 1 fallo esperado de caracterización en pareja parcial |
| 2026-07-31 | T003 | Revisión de `plan.md`, código activo e ignores | Alcance coherente; se traza y crea `.dockerignore`; Docker disponible como `php735` |
| 2026-07-31 | T004–T008 | Revisión estática de los cuatro scripts Oracle con búsquedas de DDL/DML, esquemas, checks, abortos y validaciones | Preflight y validación cubren tabla, columnas, ambos checks, catálogos, pareja y paquete; cambio y rollback usan esquema explícito, `ENABLE VALIDATE`, no contienen DML de conversión y no se ejecutaron |
| 2026-07-31 | T009 | Revisión de claves ES/EN bajo `backoffice.tasas.import` y mensajes de validación | Etiqueta específica, placeholder y cuatro mensajes definidos sin alterar `form.ambito_presupuesto` |
| 2026-07-31 | T010–T027 | Ciclo TDD rojo/verde sobre dominio, comando, caso de uso, controlador, Twig y JavaScript | El rojo falló solo en los nuevos límites; verde final: dominio 7/21, aplicación 6/58, controlador 3/6, vista 1/19 y Jest 3/3; se demuestra idempotencia, compatibilidad de lectura legacy, allowlists antes de UXXI/transacción y rollback tras fallar la segunda escritura |
| 2026-07-31 | T028–T029 | Cuatro invocaciones PHPUnit focales y `npm.cmd test -- --runInBand tests/tasaImportSelectionTest.js` | PHPUnit 17 pruebas/104 aserciones OK; Jest 3 pruebas OK |
| 2026-07-31 | T030 | `composer lint:php`, `composer analyse`, `composer cs`, `composer test`, `composer check`, `vendor/bin/dep quality:check` y PHPStan focal | Lint 493 archivos OK, CS OK y PHPStan focal 4 archivos OK. Puertas globales bloqueadas por 23 errores PHPStan y un fatal de compatibilidad en `SolicitudRegistrationFlowTest.php`, todos fuera de archivos modificados por 005 |
| 2026-07-31 | T030 (política vigente) | Simplificación solicitada de la puerta ordinaria de desarrollo | En adelante T030 exige solo `composer lint:php`, `composer test:unit` y Jest focalizado cuando cambia JavaScript; la fila anterior se conserva como evidencia histórica de comandos ya ejecutados |
| 2026-07-31 | T031 (parcial) | SQL*Plus autorizado contra desarrollo (`UXXIACP/uxxiacp`, esquema `UIMPADM`): reparación, preflight, migración, validación, rollback abortado y revalidación | Creado `CK_TASAS_PRES_CLASIFICACION`; ambos checks quedan `ENABLED/VALIDATED`, paquete válido, ninguna pareja parcial y catálogo de ámbito final. El rollback abortó antes del DDL con ORA-20020 por 19 filas `CUCE`; la revalidación confirmó esquema intacto. Falta únicamente probar restauración/reaplicación en un clon sin CEFE/CUCE |
| 2026-07-31 | T032 (parcial) | Intento de smoke en `http://localhost:8080/` mediante el navegador integrado | No hay ningún navegador conectado disponible; contrato, formulario y escenarios están cubiertos automáticamente, pero el smoke con sesión de superadministrador y datos UXXI permanece pendiente |
| 2026-07-31 | T033 | Matriz RF-001–RF-012, RN-001–RN-005 y VAL-001–VAL-007 frente a implementación, pruebas y rutas de T003–T030 | Cobertura completa en código y pruebas focales; todos los archivos de 005 están trazados. Pendientes exclusivamente ejecución Oracle autorizada (T031), smoke con UXXI/usuario real (T032) y cierre condicionado (T034) |

## Estado de generación

- **Tareas totales**: 34.
- **US1**: 12 tareas (`T010`–`T021`).
- **US2**: 6 tareas (`T022`–`T027`).
- **Preparación y fundamentos**: 9 tareas (`T001`–`T009`).
- **Calidad y cierre**: 7 tareas (`T028`–`T034`).
- **Aclaraciones pendientes**: ninguna.
- **Estado de la spec**: En implementación desde el 2026-07-31; T031, T032 y
  T034 permanecen pendientes.
