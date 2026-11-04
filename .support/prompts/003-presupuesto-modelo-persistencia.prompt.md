---
name: 003-presupuesto-modelo-persistencia
description: Crea la especificación para adaptar las entidades y la persistencia de presupuestos al nuevo esquema Oracle, eliminando PresupuestoAviso y sustituyendo UPDATE y DELETE directos por procedimientos almacenados
agent: speckit.specify
---

# Refactorizar el modelo y la persistencia de presupuestos

Crea la especificación para la iniciativa `003-presupuesto-modelo-persistencia`.

## Instrucción principal

Seguir estrictamente:

- `.specify/memory/constitution.md`
- La arquitectura legacy existente con capas `Domain`, `Application`, `Infrastructure` y `Presentation`.
- Compatibilidad con PHP 7.3/7.4, Symfony 5.4 y Oracle 19c.
- La feature implementada `specs/002-presupuesto-lineas-tasas/`, identificando expresamente qué requisitos quedan sustituidos por esta iniciativa.

Si existe conflicto entre cualquier instrucción y la constitución, prevalece la constitución.

## Objetivo

Refactorizar las entidades, casos de uso, contratos, presentación, pruebas y persistencia Oracle del módulo de presupuestos para adaptarlos al nuevo esquema físico.

La tabla y la entidad de avisos han sido eliminadas completamente.

Las entidades de dominio no deben contener propiedades, comportamientos o dependencias correspondientes a columnas que ya no existen.

## Tipo de iniciativa

Refactorización incompatible del modelo de presupuestos y de su persistencia Oracle.

## Fuente de verdad del esquema

La especificación debe utilizar exclusivamente las siguientes columnas.

### Tabla `uimpadm.prext_presupuestos`

| Columna | Tipo | Nullable | Valor por defecto |
|---|---|---:|---|
| `CODNUM` | `NUMBER(10,0)` | No | |
| `SOLICITUD_CODNUM` | `NUMBER(10,0)` | No | |
| `NUMERO` | `VARCHAR2(30 BYTE)` | Sí | |
| `VERSION` | `NUMBER(5,0)` | No | `1` |
| `ESTADO` | `VARCHAR2(12 BYTE)` | No | |
| `MONEDA` | `VARCHAR2(3 BYTE)` | No | `'EUR'` |
| `ANYO_ACADEMICO` | `VARCHAR2(7 BYTE)` | No | |
| `DESTINATARIO_NOMBRE` | `VARCHAR2(200 BYTE)` | No | |
| `DESTINATARIO_EMAIL` | `VARCHAR2(254 BYTE)` | No | |
| `IDIOMA` | `VARCHAR2(2 BYTE)` | No | `'es'` |
| `CURSO_CODIGO` | `VARCHAR2(20 BYTE)` | Sí | |
| `CURSO_NOMBRE` | `VARCHAR2(250 BYTE)` | Sí | |
| `TIPO_CURSO_CODIGO` | `VARCHAR2(20 BYTE)` | Sí | |
| `FECHA_INICIO_CURSO` | `DATE` | Sí | |
| `FECHA_FIN_CURSO` | `DATE` | Sí | |
| `ALOJAMIENTO_TIPO` | `VARCHAR2(30 BYTE)` | Sí | |
| `FECHA_ENTRADA_ALOJ` | `DATE` | Sí | |
| `FECHA_SALIDA_ALOJ` | `DATE` | Sí | |
| `NOCHES` | `NUMBER(5,0)` | Sí | |
| `OBSERVACIONES` | `VARCHAR2(1000 BYTE)` | Sí | |
| `SUBTOTAL` | `NUMBER(12,2)` | No | `0` |
| `DESCUENTOS` | `NUMBER(12,2)` | No | `0` |
| `TOTAL` | `NUMBER(12,2)` | No | `0` |
| `ROW_VERSION` | `NUMBER(10,0)` | No | `1` |
| `CREADO_POR` | `NUMBER(10,0)` | No | |
| `ACTUALIZADO_POR` | `NUMBER(10,0)` | Sí | |
| `EMITIDO_POR` | `NUMBER(10,0)` | Sí | |
| `ENVIADO_POR` | `NUMBER(10,0)` | Sí | |
| `FECHA_CREACION` | `DATE` | No | `SYSDATE` |
| `FECHA_ACTUALIZACION` | `DATE` | No | `SYSDATE` |
| `FECHA_EMISION` | `DATE` | Sí | |
| `FECHA_ENVIO` | `DATE` | Sí | |

### Tabla `uimpadm.prext_presupuesto_lineas`

| Columna | Tipo | Nullable |
|---|---|---:|
| `CODNUM` | `NUMBER(10,0)` | No |
| `PRESUPUESTO_CODNUM` | `NUMBER(10,0)` | No |
| `ORDEN` | `NUMBER(5,0)` | No |
| `TASA_CODNUM` | `NUMBER(10,0)` | Sí |
| `DESCRIPCION` | `VARCHAR2(200 BYTE)` | No |
| `CANTIDAD` | `NUMBER(8,0)` | No |
| `PRECIO_UNITARIO` | `NUMBER(12,2)` | No |
| `IMPORTE` | `NUMBER(12,2)` | No |

### Tablas de presupuestos existentes

El modelo físico contiene únicamente:

- `PREXT_PRESUPUESTOS`
- `PREXT_PRESUPUESTO_LINEAS`
- `PREXT_PRESUPUESTO_DOCUMENTOS`
- `PREXT_PRESUPUESTO_ENVIOS`

No existe `PREXT_PRESUPUESTO_AVISOS`.

## Eliminación obligatoria de avisos

Eliminar completamente `PresupuestoAviso.php` y todo lo relacionado con avisos de presupuesto:

- propiedades y colecciones `avisos`;
- parámetros `array $avisos`;
- métodos `getAvisos()` y `hasActiveWarnings()`;
- creación, reconstitución, sustitución y copia de avisos;
- consultas a `prext_presupuesto_avisos`;
- inserción, actualización o eliminación de avisos;
- mapeadores de avisos;
- resolución de avisos;
- comandos y datos de resolución;
- vistas y parciales Twig de avisos;
- campos de formularios;
- traducciones exclusivas;
- servicios;
- contratos HTTP;
- pruebas;
- documentación obsoleta.

La emisión de un presupuesto no debe depender de avisos, porque este concepto deja de existir.

## Refactorización de `PresupuestoLinea`

`PresupuestoLinea` debe representar exclusivamente las columnas actuales de `PREXT_PRESUPUESTO_LINEAS`.

Conservar:

- `id`, correspondiente a `CODNUM`;
- referencia al presupuesto cuando corresponda a la responsabilidad de la entidad o del mapeador;
- `orden`;
- `tasaId`, correspondiente a `TASA_CODNUM`, nullable;
- `descripcion`;
- `cantidad`;
- `precioUnitario`;
- `importe`.

Eliminar del dominio y de todos sus consumidores:

- `tipo`;
- `tasaUxxiId`;
- `codigo`;
- `origen`;
- `observaciones` de línea;
- `ajustadaManual`;
- `motivoAjuste`.

Eliminar `PresupuestoLineaOrigen.php` y `PresupuestoLineaTipo.php` cuando el análisis confirme que quedan sin consumidores válidos.

Actualizar constructores, getters, reglas de validación, copia de revisiones, casos de uso, mapeadores, formularios, Twig, JavaScript, traducciones y pruebas.

`IMPORTE` debe mantener precisión decimal y corresponder a `CANTIDAD × PRECIO_UNITARIO`, sin usar aritmética binaria de coma flotante.

## Persistencia Oracle

Refactorizar como mínimo:

- `src/backoffice/Infrastructure/Persistence/Oracle/Database/PrextPresupuestos.php`
- repositorio Oracle de presupuestos;
- `PresupuestoMapper`;
- persistencia de envíos si contiene mutaciones directas;
- paquete Oracle de presupuestos;
- scripts versionados en `database/Migrations`.

### Patrón obligatorio para consultas SELECT

Cada consulta debe declararse de forma explícita y local dentro del método que la ejecuta, siguiendo este patrón:

```php
$sql = "SELECT p.* FROM uimpadm.prext_presupuestos p WHERE p.codnum = :id";
$this->query->prepare($sql)->bindParam(':id', $id);

return $this->query->execute(true)->fetchObject();
```

Requisitos:

- usar nombres de esquema, tabla, alias y columnas explícitos;
- usar parámetros enlazados;
- declarar una variable local `$sql`;
- preparar, enlazar y ejecutar dentro del mismo método;
- no concatenar datos externos;
- no crear métodos auxiliares que construyan, devuelvan, compongan o reutilicen SQL;
- no crear helpers para listas de columnas, cláusulas o fragmentos compartidos;
- eliminar consultas a tablas o columnas que ya no existen.

Los mapeadores de dominio pueden mantenerse separados de la clase de acceso a datos, pero no deben construir ni ejecutar SQL.

### Prohibición de UPDATE y DELETE directos

No debe quedar ninguna sentencia SQL directa `UPDATE` o `DELETE` en las clases PHP de persistencia del módulo de presupuestos.

Esta prohibición incluye como mínimo:

- actualización de la cabecera;
- actualización de estado, emisión, envío o cancelación;
- control de `ROW_VERSION`;
- borrado o reemplazo de líneas;
- actualización de registros de envío;
- cualquier otra mutación equivalente dentro del módulo.

Cada operación `UPDATE` o `DELETE` debe ejecutarse mediante un procedimiento almacenado Oracle versionado.

Los procedimientos deben:

- pertenecer preferentemente a `uimpadm.pkg_prext_presupuestos`, salvo que la separación existente de documentos o envíos justifique otro paquete;
- recibir todos los datos mediante parámetros;
- aplicar concurrencia optimista con `ROW_VERSION` cuando corresponda;
- distinguir presupuesto inexistente de conflicto de versión;
- mantener las operaciones de cabecera y líneas dentro de la transacción existente;
- propagar errores de forma que puedan transformarse en los resultados de aplicación actuales;
- no ejecutar `COMMIT` ni `ROLLBACK` internamente si la transacción la gobierna la aplicación;
- quedar definidos en scripts versionados bajo `database/Migrations`;
- incluir declaración y cuerpo coherentes.

Las sentencias `INSERT` no quedan prohibidas por esta iniciativa, aunque deben conservar parámetros enlazados y respetar el esquema indicado.

No ejecutar los scripts Oracle durante `speckit.specify`.

## Concurrencia y reemplazo de líneas

La especificación debe definir el contrato del procedimiento que actualiza la cabecera y comprueba `ROW_VERSION`.

También debe definir cómo se reemplazan o eliminan líneas mediante procedimientos almacenados, sin `DELETE` directo desde PHP.

El guardado debe ser atómico:

1. comprobar la versión esperada;
2. actualizar la cabecera;
3. eliminar o sustituir las líneas mediante procedimiento;
4. insertar las líneas actuales;
5. confirmar la transacción solamente desde la capa responsable actual.

Un conflicto de versión no debe sobrescribir datos.

## Impacto funcional

Actualizar todo el flujo de presupuestos afectado:

- creación de borrador vacío;
- consulta de detalle;
- edición, alta y eliminación de líneas;
- cálculo de importes y totales;
- emisión;
- cancelación;
- revisión;
- generación de PDF;
- envío;
- historial;
- contratos HTTP;
- vistas Twig y JavaScript.

Mantener el comportamiento funcional de la feature 002 que siga siendo compatible con el nuevo esquema.

Eliminar o sustituir expresamente los requisitos de la feature 002 relativos a:

- avisos;
- tipo de línea;
- origen de línea;
- ajuste manual con motivo;
- conservación de referencias que ya no tienen columna física.

No crear compatibilidad ficticia con columnas eliminadas.

## Aclaración funcional obligatoria

La columna de cabecera `DESCUENTOS` continúa existiendo, pero las líneas ya no tienen una columna `TIPO` que permita identificar líneas de descuento.

Antes de aprobar la especificación debe aclararse cuál será la fuente de `DESCUENTOS`:

- siempre `0.00`;
- campo manual de cabecera;
- cálculo procedente de otra fuente o regla.

No inventar esta decisión.

Si no puede resolverse con información existente en el repositorio:

- marcarla como `[NEEDS CLARIFICATION]`;
- mantener la feature en estado `Borrador`;
- no asumir una regla de cálculo;
- no continuar con `speckit.plan` hasta recibir una decisión humana.

## Pruebas y criterios de aceptación

La especificación debe exigir pruebas para verificar:

- reconstitución de `Presupuesto` con todas las columnas actuales;
- creación y reconstitución de `PresupuestoLinea` con sus ocho columnas;
- ausencia completa de `PresupuestoAviso`;
- ausencia de referencias a avisos en código, vistas, servicios, traducciones y pruebas;
- ausencia de referencias a columnas eliminadas de líneas;
- eliminación de `PresupuestoLineaOrigen` y `PresupuestoLineaTipo` si quedan huérfanos;
- creación de presupuestos inicialmente vacíos;
- alta, edición, ordenación y eliminación de líneas;
- cálculo decimal correcto de `IMPORTE`;
- cálculo de cabecera según la decisión aprobada para descuentos;
- emisión bloqueada cuando no existan líneas;
- emisión no bloqueada por avisos;
- revisión y copia de líneas con el nuevo modelo;
- consultas SELECT con SQL local explícito y parámetros enlazados;
- ausencia de sentencias directas `UPDATE` y `DELETE` en la persistencia PHP de presupuestos;
- llamadas correctas a los nuevos procedimientos almacenados;
- concurrencia optimista correcta;
- rollback completo ante un fallo al guardar cabecera o líneas;
- sintaxis y compilación de los scripts Oracle mediante una estrategia de validación no destructiva;
- PHPUnit dirigido;
- pruebas JavaScript afectadas;
- sintaxis PHP;
- PHPStan;
- PHP_CodeSniffer/PSR-12;
- actualización de `.control/changelog/YYYY-MM-DD.md` durante la futura implementación.

## Fuera de alcance

- Ejecutar DDL o desplegar paquetes Oracle.
- Modificar PHP, Symfony o dependencias.
- Rediseñar módulos ajenos a presupuestos.
- Recuperar o recrear la tabla de avisos.
- Añadir de nuevo columnas eliminadas para conservar el modelo anterior.
- Realizar cambios cosméticos no relacionados.

## Resultado esperado

Generar únicamente la especificación:

- `specs/fix/001-presupuesto-modelo-persistencia/spec.md`

La especificación debe:

- estar redactada en español;
- permanecer en estado `Borrador`;
- contener objetivo, alcance, exclusiones, actores, historias de usuario, requisitos funcionales, requisitos no funcionales, criterios de aceptación, riesgos, dependencias y supuestos;
- documentar que sustituye las partes incompatibles de la feature 002;
- registrar la aclaración pendiente sobre `DESCUENTOS` si todavía no está resuelta;
- no crear `plan.md` ni `tasks.md`;
- no modificar código PHP;
- no crear ni modificar todavía scripts SQL;
- no iniciar implementación.