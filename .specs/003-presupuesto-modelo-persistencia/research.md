# Investigación: modelo y persistencia de presupuestos

**Feature**: `003-presupuesto-modelo-persistencia`  
**Fecha**: 2026-07-28

## Decisión 1: tratar el esquema descrito por la feature como fuente de verdad

**Decisión**: adaptar dominio, aplicación, presentación, pruebas y SQL a las
columnas enumeradas en `spec.md`. Los scripts de la feature 002 que crean
`PREXT_PRESUPUESTO_AVISOS` o columnas retiradas de línea se consideran
incompatibles y deberán quedar sustituidos o neutralizados documentalmente por
la implementación de la feature 003.

**Justificación**: el código actual todavía consulta la tabla de avisos y usa
columnas como `TIPO`, `ORIGEN` o `MOTIVO_AJUSTE`, mientras que la fuente de
verdad declara que no existen. Conservar una capa de compatibilidad ficticia
mantendría fallos de ejecución y contradiría RF-002, RF-003 y RN-002.

**Alternativas consideradas**:

- Recrear avisos y columnas antiguas: descartado expresamente por la spec.
- Mantener propiedades no persistidas en memoria: descartado porque prolonga
  contratos y reglas que deben desaparecer.
- Reescribir migraciones históricas sin una nueva versión: descartado como
  única estrategia; la evolución del paquete se publicará en una ruta fechada
  nueva y se documentará qué artefactos anteriores quedan sustituidos.

## Decisión 2: mantener `DESCUENTOS` como invariante física igual a cero

**Decisión**: `Presupuesto` recalculará `SUBTOTAL` sumando todos los importes,
fijará `DESCUENTOS` a `0.00` y hará `TOTAL = SUBTOTAL`. La presentación no
mostrará ni aceptará un campo de descuentos.

**Justificación**: la aclaración de 2026-07-28 resolvió la única ambigüedad
funcional. Al desaparecer `TIPO`, ninguna línea puede representar un descuento.

**Alternativas consideradas**:

- Campo editable en cabecera: rechazado por la decisión del usuario.
- Inferir descuentos por descripción, tasa u otra regla: rechazado porque no
  existe una fuente aprobada.
- Eliminar la columna: rechazado porque forma parte del esquema vigente.

## Decisión 3: concurrencia mediante resultado explícito del procedimiento

**Decisión**: `uimpadm.pkg_prext_presupuestos.actualizar_cabecera` recibirá
`p_row_version_esperada` y devolverá `p_resultado` con uno de estos valores:
`ACTUALIZADO`, `NO_EXISTE` o `CONFLICTO`. La actualización se hará con un
predicado por identidad y versión; si no afecta filas, el procedimiento
distinguirá ausencia de cabecera y versión obsoleta.

La infraestructura traducirá esos resultados a excepciones tipadas distintas.
Los casos de uso convertirán la ausencia en resultado 404 y el conflicto en el
resultado de concurrencia existente, sin analizar texto libre de Oracle.

**Justificación**: `OracleQuery::callProcedure()` ya admite parámetros `OUT` y
ejecuta con `OCI_NO_AUTO_COMMIT`. Un resultado explícito es estable y testeable,
y evita depender del texto localizado incluido en una excepción `ORA-20xxx`.

**Alternativas consideradas**:

- `RAISE_APPLICATION_ERROR` y analizar el código incluido en el mensaje:
  viable, pero más acoplado a la representación de errores del adaptador OCI.
- `SELECT ... FOR UPDATE` en PHP seguido de un `UPDATE`: descartado porque deja
  un `UPDATE` directo y divide la comprobación de la mutación.
- Actualización sin versión y validación solo en dominio: descartado porque no
  protege contra cambios entre lectura y escritura.

## Decisión 4: reemplazar líneas dentro de la transacción de aplicación

**Decisión**: para una cabecera existente, `save()` ejecutará en este orden:

1. `actualizar_cabecera`;
2. comprobar `p_resultado`;
3. `eliminar_lineas` mediante el paquete;
4. insertar la colección vigente con sentencias `INSERT` parametrizadas.

Para una cabecera nueva, se ejecutará `crear_cabecera` y se insertarán sus
líneas sin un borrado previo. Ningún procedimiento contendrá `COMMIT` o
`ROLLBACK`; `OracleTransactionManager` seguirá siendo el único propietario de
la confirmación o reversión.

**Justificación**: los casos de uso ya envuelven `save()` en
`TransactionManagerInterface`. Por tanto, cualquier error de borrado o
reinserción revierte también la actualización de cabecera.

**Alternativas consideradas**:

- Un único procedimiento con colecciones Oracle: descartado por complejidad y
  por introducir tipos Oracle nuevos sin necesidad.
- Borrado directo desde PHP: prohibido por RNF-005.
- Actualizar cada línea de manera diferencial: descartado porque el contrato
  actual reemplaza la colección completa y aumentaría los casos de
  concurrencia.

## Decisión 5: conservar inserciones directas parametrizadas

**Decisión**: las inserciones de líneas, documentos y reservas de envío
seguirán siendo SQL local parametrizado. La creación de cabecera continuará
mediante `crear_cabecera`. La finalización de un envío, que actualmente usa
`UPDATE`, pasará a `finalizar_envio` en el paquete.

**Justificación**: la spec permite expresamente `INSERT`; trasladar todas las
altas a procedimientos ampliaría el cambio sin mejorar el objetivo de seguridad.

**Alternativas consideradas**:

- Mover todo `INSERT` al paquete: descartado por alcance y riesgo.
- Mantener el `UPDATE` de envíos: descartado por la prohibición global de
  mutaciones directas dentro del módulo.

## Decisión 6: SQL de lectura local, explícito y sin helpers

**Decisión**: cada método de lectura en `PrextPresupuestos`,
`PrextPresupuestoDocuments` y `PrextPresupuestoSends` declarará su propia
variable `$sql`, proyección de columnas, esquema, tabla, alias, filtros,
ordenación y parámetros. Se eliminará el helper `select()` de envíos y el uso de
`SELECT *`.

**Justificación**: es un requisito explícito y evita que una ampliación física
de la tabla cambie silenciosamente el contrato del mapeador.

**Alternativas consideradas**:

- Lista de columnas compartida: descartada porque el prompt prohíbe helpers y
  fragmentos SQL reutilizables.
- `SELECT p.*`: descartado en favor de una proyección realmente explícita.

## Decisión 7: simplificar la edición sin trazabilidad ficticia

**Decisión**: el formulario y `UpdateDraftCommand` manejarán únicamente
identidad de línea, marca de eliminación, referencia de tasa opcional,
descripción, cantidad y precio unitario. El servidor recalculará orden e
importe. Desaparecerán resoluciones, tipos, origen y motivos de ajuste.

Para una línea existente, la implementación preservará su `tasaId` si el
formulario no ofrece un selector que autorice cambiarlo. Las líneas creadas
manualmente tendrán `tasaId=null`.

**Justificación**: conserva la referencia física válida sin permitir que un
campo oculto alterado invente trazabilidad. La identidad y el orden se validan
en el servidor como en el flujo existente.

**Alternativas consideradas**:

- Mantener `ORIGEN` solo en la UI: descartado porque no existe en dominio ni
  persistencia.
- Exigir motivo para líneas con tasa: descartado porque no hay columna donde
  persistirlo.

## Decisión 8: validar Oracle sin desplegarlo durante la implementación

**Decisión**: los scripts versionados contendrán especificación y cuerpo
coherentes, sin control transaccional interno. Las comprobaciones automatizadas
locales validarán por inspección los nombres, parámetros, ausencia de
`COMMIT`/`ROLLBACK` y correspondencia de llamadas PHP. La compilación real se
hará únicamente en un esquema Oracle 19c desechable o de validación, previa
autorización humana, consultando después `ALL_ERRORS`/`USER_ERRORS`.

**Justificación**: Oracle no ofrece una compilación completa de PL/SQL sin crear
o reemplazar el objeto. Ejecutarlo en el esquema compartido sería un despliegue,
prohibido durante planificación y sin autorización.

**Alternativas consideradas**:

- Ejecutar `CREATE OR REPLACE` directamente en el entorno compartido:
  descartado por la constitución.
- Dar por válida la sintaxis solo con revisión manual: insuficiente como
  validación final; queda aceptada únicamente como comprobación previa local.

## Decisión 9: despliegue paquete primero, aplicación después

**Decisión**: el paquete nuevo se desplegará y validará antes del PHP. Durante
la ventana de compatibilidad conservará `crear_cabecera` y añadirá los nuevos
procedimientos. La reversión será: detener escrituras, restaurar PHP anterior y
después restaurar la versión anterior del paquete. No hay migración de datos ni
DDL de tablas.

**Justificación**: el paquete ampliado es compatible con el código anterior,
mientras que el PHP nuevo no funciona si los procedimientos aún no existen.

**Alternativas consideradas**:

- Aplicación antes que paquete: descartado porque provocaría fallos inmediatos
  al guardar.
- Despliegue simultáneo sin ventana compatible: descartado por mayor riesgo
  operativo.
