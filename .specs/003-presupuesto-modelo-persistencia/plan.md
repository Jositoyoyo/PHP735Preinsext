# Plan de implementación: modelo y persistencia de presupuestos

**Feature**: `003-presupuesto-modelo-persistencia` | **Fecha**: 2026-07-28 |
**Spec**: [spec.md](./spec.md)

## Resumen

Adaptar el agregado y todos sus consumidores al esquema Oracle vigente:
eliminar avisos y metadatos de línea inexistentes, fijar descuentos a cero,
mantener la edición manual y conservar el ciclo de vida. La persistencia se
corregirá de forma incremental: primero dominio y contratos, después
aplicación/presentación y por último adaptadores Oracle y paquete versionado.

Las actualizaciones de cabecera y la eliminación de líneas se delegarán en
procedimientos sin control transaccional interno. El repositorio continuará
usando `OracleTransactionManager` para hacer atómicos el control de versión, la
cabecera, el reemplazo de líneas y sus inserciones.

## Contexto técnico

- **Lenguaje**: PHP 7.3/7.4.
- **Framework**: componentes Symfony 5.4 y Twig.
- **Persistencia**: Oracle 19c mediante OCI y repositorios.
- **Pruebas**: PHPUnit 8 y Jest 30 en el backoffice.
- **Calidad**: parallel-lint, PHPStan nivel 4 y PHP_CodeSniffer.
- **Ejecución**: entorno legacy local o contenedor del proyecto.
- **Paquete Oracle**: `uimpadm.pkg_prext_presupuestos`, llamado mediante
  `OracleQuery::callProcedure()` con `OCI_NO_AUTO_COMMIT`.
- **Interfaces**: formularios HTTP del backoffice, Twig/PDF/correo y
  procedimientos PL/SQL documentados en `contracts/`.
- **Restricciones monetarias**: valores decimales como cadenas normalizadas;
  `DESCUENTOS=0.00` y `TOTAL=SUBTOTAL`.
- **Migración de datos**: ninguna; el esquema descrito por la spec ya es la
  fuente de verdad.
- **Aclaraciones pendientes**: ninguna.

## Comprobación constitucional

- [x] El alcance procede de `spec.md`.
- [x] `tasks.md` deberá citar cada archivo creado, modificado o eliminado antes
  de implementar.
- [x] El diseño conserva PHP 7.3/7.4 y Symfony 5.4 y no añade dependencias.
- [x] Dominio no depende de Oracle/Symfony; aplicación coordina; infraestructura
  adapta OCI; presentación solo transforma HTTP/Twig.
- [x] Los cambios Oracle incluyen parámetros enlazados, transacción externa,
  orden de despliegue, validación autorizada y reversión.
- [x] Las pruebas cubren dominio, aplicación, persistencia, presentación,
  JavaScript, concurrencia y rollback.
- [x] No se ejecutará DDL, DML destructivo ni despliegue durante planificación
  o implementación sin autorización humana.
- [x] La implementación actualizará `.control/changelog/YYYY-MM-DD.md` con evidencia real.

**Resultado del gate previo**: aprobado. No existen aclaraciones pendientes ni
excepciones constitucionales.

## Análisis del sistema existente

### Dominio y aplicación

- `Presupuesto` conserva una colección de `PresupuestoAviso`, bloquea emisión
  por avisos y clasifica descuentos mediante `PresupuestoLineaTipo`.
- `PresupuestoLinea` tiene catorce propiedades, seis más que el esquema vigente.
- La revisión copia todos esos atributos obsoletos.
- `UpdateDraftPresupuestoUseCase` valida tipo/origen, exige motivo para ajustes
  automáticos y procesa resoluciones de avisos.
- `PresupuestoDetail` expone avisos.
- La creación vacía de la feature 002 ya funciona, pero todavía construye y
  prueba `avisos=[]`.

### Persistencia

- `PrextPresupuestos` usa `SELECT *`, consulta la tabla inexistente de avisos y
  escribe columnas de línea retiradas.
- `OraclePresupuestoRepository::save()` tiene comentada la actualización de
  cabecera y siempre llama a `replaceChildren()`. Por tanto, un agregado
  existente no persiste correctamente su cabecera.
- `updateHeader()` contiene `SELECT ... FOR UPDATE` y `UPDATE` directos;
  `replaceChildren()` contiene `DELETE` directos de líneas y avisos.
- La llamada de alta apunta a `pkg_preinsext.crear_cabecera`, mientras el script
  versionado declara `pkg_prext_presupuestos.crear_cabecera`.
- `PrextPresupuestoSends::finish()` contiene un `UPDATE` directo y reutiliza un
  helper privado para construir `SELECT`, contrario al patrón aprobado.
- `PrextPresupuestoDocuments` ya usa `INSERT` permitido, pero su lectura debe
  declarar alias y proyección local coherente.
- `OracleQuery::callProcedure()` admite entradas y salidas y ejecuta con
  `OCI_NO_AUTO_COMMIT`; `OracleTransactionManager` hace el único commit/rollback.

### Presentación y pruebas

- Twig muestra tipo, origen, motivo de ajuste, avisos y descuentos.
- El botón de emisión se deshabilita por avisos.
- `PresupuestoUpdateController` envía resoluciones y contiene un `exit` de
  depuración que impide la redirección.
- El JavaScript de líneas ya resuelve índices y borrado diferido, pero debe
  generar únicamente campos vigentes.
- Las pruebas existentes contienen constructores, expectativas y fixtures del
  modelo anterior. Faltan pruebas de resultado Oracle diferenciado y atomicidad
  del flujo real del repositorio.

### Scripts

- `database/Migrations/24-07-2026/presupuestos/schema.sql` describe tablas y
  columnas incompatibles con la fuente de verdad, incluida la tabla de avisos.
- El paquete existente solo crea cabeceras. La evolución debe publicarse en una
  ruta fechada nueva y conservar compatibilidad de despliegue.

## Diseño propuesto

### 1. Dominio

- Reducir `PresupuestoLinea` a los ocho atributos de
  [data-model.md](./data-model.md); calcular `importe` con `Decimal`.
- Eliminar `PresupuestoAviso`, `PresupuestoLineaTipo` y
  `PresupuestoLineaOrigen` una vez eliminados sus consumidores.
- Simplificar `Presupuesto::createDraft`, `reconstitute` y `replaceDraft` para
  no recibir avisos.
- Recalcular todos los importes como subtotal, fijar descuentos a `0.00` y
  total igual a subtotal.
- Emitir solo si existe al menos una línea; copiar revisiones con nueva identidad
  y únicamente campos vigentes.
- Introducir excepciones tipadas de ausencia persistente y concurrencia para que
  infraestructura no comunique decisiones mediante cadenas.

### 2. Aplicación

- Reducir `UpdateDraftCommand` a versión, líneas y usuario.
- Validar identidad, borrado, descripción, cantidad y precio; renumerar en el
  servidor y conservar la tasa válida de líneas persistidas.
- Eliminar toda resolución de avisos y adaptar DTOs.
- Traducir de forma consistente las excepciones tipadas a `not_found`,
  `concurrent_change` o error transaccional en edición, emisión, cancelación,
  revisión y envío.
- Mantener la transacción existente alrededor de cada `save()`.

### 3. Persistencia Oracle

- Proyectar columnas explícitas en cada lectura con `$sql` local, alias,
  esquema y parámetros enlazados. No compartir fragmentos SQL.
- Mapear solo cabecera y líneas vigentes.
- Corregir `save()`:
  - nueva cabecera: `crear_cabecera` seguido de inserciones;
  - existente: `actualizar_cabecera`, traducir resultado, `eliminar_lineas` e
    insertar las líneas vigentes.
- Mantener `INSERT` parametrizados para líneas, documentos y reserva de envío.
- Reemplazar `finish()` por `finalizar_envio`.
- Crear la evolución versionada del paquete según
  [oracle-procedures.md](./contracts/oracle-procedures.md), sin
  `COMMIT`/`ROLLBACK`.
- Revisar el script anterior incompatible para que no quede una fuente
  ejecutable que recree avisos o columnas retiradas; documentar expresamente su
  sustitución y no ejecutarlo contra entornos ya desplegados.

### 4. Presentación

- Formularios y JavaScript manejarán solo descripción, cantidad, precio,
  identidad y borrado; la referencia de tasa se preservará en servidor.
- Eliminar parciales e inclusiones de avisos y resoluciones.
- Eliminar columnas de tipo/origen/ajuste y la fila visible de descuentos.
- Deshabilitar emisión únicamente cuando no haya líneas, manteniendo validación
  autoritativa en dominio.
- Eliminar el `exit` de depuración y conservar CSRF, escape Twig y redirecciones.
- Depurar traducciones exclusivas del modelo eliminado en español e inglés.

### 5. Compatibilidad de despliegue

El paquete ampliado conservará `crear_cabecera`, por lo que puede desplegarse
antes del PHP sin romper la versión actual. El PHP nuevo solo se activará tras
validar declaración, cuerpo y argumentos del paquete.

## Estructura afectada

```text
database/Migrations/
├── 24-07-2026/presupuestos/
│   ├── schema.sql                         # reconciliar artefacto obsoleto
│   └── package.sql                        # corregir referencia base si procede
└── 28-07-2026/presupuestos/
    ├── package.sql                        # nueva declaración y cuerpo
    └── rollback-package.sql               # versión anterior del paquete

src/backoffice/
├── Domain/
│   ├── Entity/
│   │   ├── Presupuesto.php
│   │   ├── PresupuestoLinea.php
│   │   ├── PresupuestoAviso.php           # eliminar
│   │   ├── PresupuestoLineaOrigen.php     # eliminar
│   │   └── PresupuestoLineaTipo.php       # eliminar
│   └── Exception/                         # errores tipados de persistencia
├── Application/UseCase/Presupuesto/
│   ├── CreateDraft/
│   ├── Get/
│   ├── UpdateDraft/
│   ├── Issue/
│   ├── CancelDraft/
│   ├── CreateRevision/
│   └── Send/
├── Infrastructure/Persistence/
│   ├── Mapper/Presupuesto/PresupuestoMapper.php
│   └── Oracle/
│       ├── Database/
│       │   ├── PrextPresupuestos.php
│       │   ├── PrextPresupuestoDocuments.php
│       │   └── PrextPresupuestoSends.php
│       └── Repository/Presupuesto/
│           ├── OraclePresupuestoRepository.php
│           └── OraclePresupuestoEnvioRepository.php
└── Presentation/
    ├── Controller/Presupuesto/
    ├── Translations/messages.{es,en}.yaml
    └── Views/pages/presupuesto/
        ├── detail/
        └── pdf/

public/backoffice/
├── js/pages/presupuestos/detail/draftLines.js
└── tests/tests/presupuestoDraftLinesTest.js

src/tests/Backoffice/
├── Unit/Domain/Presupuesto/
├── Unit/Application/Presupuesto/
├── Unit/Infrastructure/Persistence/Oracle/Database/
├── Unit/Presentation/Controller/Presupuesto/
└── Integration/Presentation/

specs/003-presupuesto-modelo-persistencia/
├── plan.md
├── research.md
├── data-model.md
├── quickstart.md
└── contracts/

.control/changelog/YYYY-MM-DD.md
```

`tasks.md` deberá convertir los directorios resumidos en rutas concretas y
añadir cualquier consumidor descubierto antes de modificarlo.

## Estrategia de datos

- No se añade, elimina ni transforma ninguna tabla o dato en producción.
- La única evolución desplegable es `CREATE OR REPLACE PACKAGE` con
  procedimientos compatibles. No se ejecutará desde el agente sin autorización.
- `actualizar_cabecera` filtra por identidad y versión, devuelve un resultado
  cerrado y no toca líneas.
- `eliminar_lineas` se llama solo tras `ACTUALIZADO`; las reinserciones
  parametrizadas ocurren en la misma transacción OCI.
- `finalizar_envio` sustituye el `UPDATE` PHP.
- Las lecturas mantienen filtros por claves/indexación existente:
  `CODNUM`, `SOLICITUD_CODNUM + ESTADO`,
  `PRESUPUESTO_CODNUM + ORDEN`,
  `IDEMPOTENCY_KEY` y `PRESUPUESTO_CODNUM + FECHA_SOLICITUD`.
- No se aplican funciones a esas columnas filtradas; `TO_CHAR` queda solo en
  proyecciones de fecha.
- Los scripts de la feature 002 incompatibles se marcan como sustituidos para
  evitar uso en instalaciones nuevas; no se convierten en DDL correctivo sobre
  instalaciones existentes.
- La reversión del paquete restaura su versión anterior; la reversión de PHP se
  realiza antes para no dejar llamadas a procedimientos ausentes.

## Estrategia de pruebas

- **Unitarias de dominio**: constructor y reconstitución de los ocho atributos,
  validaciones, multiplicación decimal, suma, descuentos cero, total, emisión
  vacía y copia de revisión.
- **Unitarias de aplicación**: creación vacía; edición combinada
  alta/modificación/borrado; identidades desconocidas/duplicadas; versión
  obsoleta; ausencia; rollback simulado; ciclo de emisión, cancelación,
  revisión y envío.
- **Persistencia con dobles OCI**: SQL local y columnas explícitas; parámetros
  de procedimientos; resultados `ACTUALIZADO/NO_EXISTE/CONFLICTO`; orden
  update-delete-insert; ausencia de mutaciones directas; finalización de envío.
- **Integración de presentación**: rutas, CSRF, ausencia de avisos/campos
  retirados/descuentos, emisión condicionada por líneas, DTO y render de PDF.
- **JavaScript**: índices monotónicos, borrado confirmado, campos generados
  vigentes y ejecución segura fuera de la pantalla de borrador.
- **Oracle autorizada**: compilación en esquema desechable, `USER_ERRORS` vacío,
  firma en `USER_ARGUMENTS`, concurrencia y rollback real.
- **Regresión manual**: recorrido completo definido en
  [quickstart.md](./quickstart.md).

## Validación

```bash
vendor/bin/phpunit src/tests/Backoffice/Unit/Domain/Presupuesto
vendor/bin/phpunit src/tests/Backoffice/Unit/Application/Presupuesto
vendor/bin/phpunit src/tests/Backoffice/Unit/Infrastructure/Persistence/Oracle/Database
vendor/bin/phpunit src/tests/Backoffice/Unit/Presentation/Controller/Presupuesto
vendor/bin/phpunit src/tests/Backoffice/Integration/Presentation
npm --prefix public/backoffice/tests test
composer lint:php
composer analyse
composer cs
composer test
```

Además se ejecutarán las búsquedas negativas de `quickstart.md`. La compilación
Oracle queda separada y condicionada a entorno desechable y autorización.

## Despliegue y reversión

### Despliegue

1. Crear copia/versionado de la especificación y cuerpo actualmente desplegados.
2. Revisar que el script nuevo conserva `crear_cabecera` y no contiene
   `COMMIT`, `ROLLBACK`, avisos ni columnas retiradas.
3. Compilar y probar en un esquema Oracle 19c desechable.
4. Con autorización humana, desplegar el paquete en el entorno objetivo.
5. Verificar `ALL_ERRORS`, `ALL_ARGUMENTS` y una llamada transaccional controlada.
6. Desplegar PHP/Twig/JavaScript.
7. Ejecutar smoke test: crear, editar, emitir y registrar un envío.

### Reversión

1. Detener temporalmente escrituras del módulo.
2. Restaurar la versión PHP anterior.
3. Restaurar el paquete anterior con `rollback-package.sql`.
4. Verificar compilación y reanudar.

No hay rollback de datos ni DDL. Si una transacción de guardado falla durante
operación normal, `OracleTransactionManager` revierte cabecera y líneas.

## Riesgos y mitigaciones

| Riesgo | Impacto | Mitigación |
|---|---|---|
| Modelo real diferente de la fuente entregada | Fallo de mapeo o SQL | Validar `ALL_TAB_COLUMNS` en entorno autorizado antes del despliegue; no inventar compatibilidad |
| Conflicto no distinguido de ausencia | Mensaje incorrecto o sobrescritura | Resultado cerrado del procedimiento y excepciones tipadas |
| Fallo tras borrar líneas | Presupuesto parcial | Misma transacción OCI, procedimientos sin commit y prueba de rollback |
| Paquete nuevo no desplegado antes del PHP | Todos los guardados fallan | Desplegar/validar paquete primero y conservar firma anterior |
| Script histórico incompatible usado en instalación nueva | Recreación de avisos/columnas retiradas | Reconciliarlo o marcarlo inequívocamente sustituido; prueba negativa sobre SQL ejecutable |
| Referencias huérfanas en Twig, traducciones o pruebas | Fallos de render/autoload | Búsqueda negativa global y tareas por consumidor |
| Manipulación de identidad/tasa en formulario | Asociación o borrado indebido | Validar IDs contra líneas cargadas y preservar `tasaId` en servidor |
| Precisión/NLS Oracle | Totales incorrectos | `Decimal`, cadenas normalizadas y conversiones con NLS explícito |
| Cambios locales simultáneos | Pérdida de trabajo ajeno | Inspección previa, parches pequeños y no reformatear archivos no relacionados |

## Excepciones constitucionales

Ninguna.

## Comprobación constitucional posterior al diseño

- [x] `research.md` resuelve todas las decisiones técnicas pendientes.
- [x] `data-model.md` conserva exclusivamente el esquema aprobado.
- [x] Los contratos HTTP y Oracle separan presentación, aplicación e
  infraestructura.
- [x] La estrategia Oracle es versionada, parametrizada, reversible y no se
  ejecuta sin autorización.
- [x] `quickstart.md` incluye calidad, seguridad, concurrencia y rollback.
- [x] No se introducen dependencias ni sintaxis posteriores a PHP 7.4.

**Resultado del gate posterior**: aprobado.
