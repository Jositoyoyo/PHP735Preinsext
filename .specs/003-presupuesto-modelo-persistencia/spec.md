# Especificación: modelo y persistencia de presupuestos

**Feature**: `003-presupuesto-modelo-persistencia`
**Creada**: 2026-07-28
**Estado**: Implementada
**Entrada**: `.github/prompts/fix/001-presupuesto-modelo-persistencia.prompt.md`

## Trazabilidad de estado

- 2026-07-28: creación en estado Borrador mediante `speckit.specify`.
- 2026-07-28: aclaración funcional completada mediante `speckit.clarify`;
  `DESCUENTOS` será siempre `0.00`.
- 2026-07-28: transición de Aprobada a En implementación mediante el hook
  obligatorio `speckit.spec-status.before-implement`; motivo: inicio autorizado
  de las tareas de implementación.
- 2026-07-28: el hook obligatorio
  `speckit.spec-status.after-implement` retuvo el estado En implementación;
  existe evidencia, pero T015, T022, T040 y T043 siguen pendientes porque el
  entorno no dispone de ejecutable PHP ni aplicación web ejecutable.
- 2026-07-28: transición de En implementación a Implementada mediante una
  segunda ejecución del hook `speckit.spec-status.after-implement`, tras
  completar las 46 tareas y validar la implementación con el runtime PHP local
  disponible en Docker.

## Objetivo

Adaptar el modelo de presupuestos y su persistencia al esquema físico vigente,
eliminando conceptos que ya no tienen representación en los datos y evitando
que la aplicación consulte o escriba tablas y columnas inexistentes.

El cambio debe conservar los flujos válidos de creación, edición, emisión,
cancelación, revisión, documentos, envío e historial, con guardados atómicos y
protección frente a ediciones concurrentes.

## Clarifications

### Session 2026-07-28

- Q: ¿Cuál será la fuente de `DESCUENTOS` al eliminar el tipo de línea? → A: No se aplican descuentos; `DESCUENTOS` será siempre `0.00`.

## Contexto y alcance

El esquema vigente contiene únicamente:

- `PREXT_PRESUPUESTOS`;
- `PREXT_PRESUPUESTO_LINEAS`;
- `PREXT_PRESUPUESTO_DOCUMENTOS`;
- `PREXT_PRESUPUESTO_ENVIOS`.

No existe `PREXT_PRESUPUESTO_AVISOS`. Las líneas de presupuesto tampoco
contienen tipo, origen, identificador UXXI, código, observaciones ni metadatos
de ajuste.

La feature 002 está actualmente ubicada en
`specs/002-presupuesto-lineas-tasas/`. Esta iniciativa conserva su
decisión de crear borradores inicialmente vacíos, pero sustituye expresamente
los requisitos que dependen de avisos, tipos u orígenes de línea, ajustes con
motivo o referencias sin columna física.

### Incluido

- Alinear las entidades y contratos de presupuestos con las columnas vigentes.
- Eliminar completamente los avisos de presupuesto.
- Reducir las líneas a los ocho datos persistidos.
- Mantener cálculo decimal exacto de importes.
- Adaptar creación, detalle, edición, emisión, cancelación, revisión, PDF,
  envío e historial.
- Sustituir las mutaciones directas de actualización y borrado por operaciones
  almacenadas versionadas.
- Mantener concurrencia optimista y atomicidad al reemplazar líneas.
- Adaptar formularios, vistas, JavaScript, traducciones, contratos y pruebas.
- Registrar la futura implementación en `.control/changelog/YYYY-MM-DD.md`.

### Fuera de alcance

- Recuperar la tabla de avisos.
- Añadir columnas eliminadas para simular el modelo anterior.
- Ejecutar o desplegar cambios Oracle durante especificación o planificación.
- Cambiar versiones de PHP, Symfony o dependencias.
- Rediseñar módulos ajenos a presupuestos.
- Realizar cambios cosméticos no relacionados.
- Crear `plan.md`, `tasks.md` o scripts SQL durante esta fase.

## Actores

- **Administrador de backoffice**: crea y edita presupuestos con líneas
  compatibles con el esquema vigente.
- **Responsable de emisión**: emite, revisa y envía presupuestos sin depender de
  avisos eliminados.
- **Revisor técnico**: verifica que las operaciones sean atómicas, trazables y
  compatibles con concurrencia optimista.
- **Operador Oracle**: revisa y despliega posteriormente los procedimientos
  versionados; no interviene durante `speckit.specify`.

## Historias de usuario

### HU1 - Gestionar líneas compatibles con el esquema (P1)

Como administrador, quiero crear y editar líneas que solo contengan datos
persistibles, para que el presupuesto pueda guardarse sin depender de columnas
inexistentes.

**Prueba independiente**: crear un borrador vacío, añadir varias líneas,
modificarlas, ordenarlas y eliminar una, y comprobar que el detalle conserva
exactamente identificador, orden, tasa opcional, descripción, cantidad, precio
unitario e importe.

**Escenarios de aceptación**:

1. **Dado** un borrador vacío, **cuando** se añaden líneas válidas, **entonces**
   se guardan con importes decimales iguales a cantidad por precio unitario.
2. **Dada** una línea existente, **cuando** se modifica o elimina, **entonces**
   el resultado queda ordenado y no se leen ni escriben atributos eliminados.

### HU2 - Operar sin avisos de presupuesto (P1)

Como responsable de emisión, quiero que los presupuestos no dependan de avisos
eliminados, para poder completar su ciclo de vida usando únicamente datos
vigentes.

**Prueba independiente**: crear, consultar y emitir un presupuesto con líneas
válidas comprobando que no se consulta una tabla de avisos ni se exige resolver
incidencias inexistentes.

**Escenarios de aceptación**:

1. **Dado** un presupuesto con al menos una línea válida, **cuando** se emite,
   **entonces** la ausencia del concepto de avisos no bloquea la operación.
2. **Dado** un presupuesto sin líneas, **cuando** se intenta emitir, **entonces**
   la emisión sigue siendo rechazada.

### HU3 - Guardar con atomicidad y concurrencia (P1)

Como revisor técnico, quiero que cabecera y líneas se actualicen como una sola
operación protegida por versión, para evitar estados parciales y sobrescrituras.

**Prueba independiente**: provocar un conflicto de versión y un fallo durante
el reemplazo de líneas, verificando respectivamente que no se sobrescriben
datos y que no queda ningún cambio parcial.

**Escenarios de aceptación**:

1. **Dada** una versión esperada vigente, **cuando** se guarda la cabecera y se
   reemplazan sus líneas, **entonces** todos los cambios se aplican dentro de la
   misma transacción.
2. **Dada** una versión obsoleta, **cuando** se intenta guardar, **entonces** se
   informa del conflicto sin actualizar cabecera ni líneas.
3. **Dado** un fallo después de actualizar la cabecera, **cuando** falla el
   reemplazo de líneas, **entonces** la transacción se revierte completamente.

### HU4 - Conservar el ciclo de vida del presupuesto (P2)

Como administrador, quiero mantener emisión, cancelación, revisión, PDF, envío
e historial, para que la adaptación física no elimine capacidades válidas.

**Prueba independiente**: completar el ciclo de un presupuesto con el nuevo
modelo y comprobar que una revisión copia sus líneas sin atributos obsoletos.

**Escenarios de aceptación**:

1. **Dado** un presupuesto emitido, **cuando** se crea una revisión, **entonces**
   las líneas copiadas contienen únicamente los datos vigentes y reciben nueva
   identidad cuando corresponda.
2. **Dado** un presupuesto emitido, **cuando** se genera, descarga o envía su
   documento, **entonces** los importes y datos mostrados coinciden con el
   modelo persistido.

## Flujos alternativos y casos límite

- Una línea con cantidad no positiva, descripción vacía o precio inválido se
  rechaza antes de persistir.
- El importe de una línea nunca se calcula mediante coma flotante binaria.
- Una tasa asociada puede ser nula; si existe, debe conservar su identidad.
- Un presupuesto inexistente y un conflicto de versión producen resultados
  distinguibles.
- Un fallo en cualquier paso del reemplazo de líneas no deja cambios parciales.
- Una consulta no puede hacer referencia a tablas o columnas retiradas.
- La ausencia de líneas sigue bloqueando la emisión.
- La eliminación total de avisos no debe dejar parciales, traducciones,
  contratos, servicios o pruebas huérfanos.
- Ningún formulario, línea ni regla permite introducir o calcular descuentos.

## Requisitos

### Requisitos funcionales

- **RF-001**: un borrador nuevo DEBE crearse con líneas vacías y valores
  monetarios iniciales `0.00`, sin crear ni consultar avisos.
- **RF-002**: `Presupuesto` NO DEBE mantener una colección de avisos ni
  comportamientos de resolución o bloqueo asociados a ella.
- **RF-003**: `PresupuestoLinea` DEBE representar exclusivamente `id`, `orden`,
  `tasaId`, `descripcion`, `cantidad`, `precioUnitario` e `importe`.
- **RF-004**: el importe de línea DEBE ser cantidad por precio unitario con
  precisión decimal exacta.
- **RF-005**: el alta, edición, ordenación y eliminación de líneas DEBEN
  funcionar sin tipo, origen, código, identificador UXXI, observaciones de
  línea, marca de ajuste ni motivo.
- **RF-006**: una línea con tasa DEBE conservar únicamente la referencia
  `TASA_CODNUM`; una línea manual se representa mediante una referencia nula.
- **RF-007**: la emisión DEBE seguir bloqueada si no existen líneas.
- **RF-008**: la emisión NO DEBE depender de avisos.
- **RF-009**: una revisión DEBE copiar las líneas usando exclusivamente el nuevo
  modelo y sin reutilizar su identidad persistida.
- **RF-010**: detalle, PDF, envío e historial DEBEN presentar importes
  coherentes con la cabecera y las líneas vigentes.
- **RF-011**: el guardado de un borrador DEBE comprobar `ROW_VERSION` antes de
  reemplazar datos.
- **RF-012**: la actualización de cabecera y el reemplazo de líneas DEBEN ser
  atómicos y gobernados por la transacción de la aplicación.
- **RF-013**: presupuesto inexistente y conflicto de versión DEBEN producir
  errores diferenciables.
- **RF-014**: ninguna operación almacenada utilizada por el módulo DEBE
  confirmar o revertir internamente la transacción.
- **RF-015**: la implementación DEBE eliminar toda consulta, mapeo, vista,
  formulario, traducción, servicio, contrato, prueba y documentación exclusivos
  de avisos o columnas de línea retiradas.
- **RF-016**: la cabecera DEBE conservar `DESCUENTOS` con valor invariable
  `0.00`.
- **RF-017**: el sistema NO DEBE mostrar un campo de descuentos ni aceptar,
  generar o inferir descuentos desde las líneas u otra fuente.
- **RF-018**: `SUBTOTAL` DEBE ser la suma de los importes de todas las líneas y
  `TOTAL` DEBE ser igual a `SUBTOTAL`.

### Requisitos no funcionales

- **RNF-001**: el cambio DEBE conservar compatibilidad con PHP 7.3/7.4,
  Symfony 5.4 y Oracle 19c.
- **RNF-002**: las operaciones monetarias DEBEN conservar dos decimales sin
  pérdida de precisión.
- **RNF-003**: las consultas DEBEN usar parámetros enlazados y no concatenar
  datos externos.
- **RNF-004**: cada consulta de lectura DEBE declarar localmente su SQL
  explícito, incluyendo esquema, tabla, alias y columnas necesarias.
- **RNF-005**: las clases PHP de persistencia de presupuestos NO DEBEN contener
  sentencias directas `UPDATE` o `DELETE`.
- **RNF-006**: las mutaciones equivalentes DEBEN delegarse en procedimientos
  Oracle versionados que respeten la transacción de la aplicación.
- **RNF-007**: no se ejecutará DDL, DML destructivo ni despliegue de paquetes sin
  autorización humana explícita.
- **RNF-008**: la futura implementación DEBE superar PHPUnit dirigido, pruebas
  JavaScript afectadas, sintaxis PHP, PHPStan y PSR-12.
- **RNF-009**: los scripts Oracle DEBEN admitir validación no destructiva de
  declaración, cuerpo, parámetros y sintaxis antes de cualquier despliegue.
- **RNF-010**: la implementación DEBE registrar resultado, validaciones y
  limitaciones en `.control/changelog/YYYY-MM-DD.md`.

## Reglas y validaciones

- **RN-001**: `PREXT_PRESUPUESTOS` y `PREXT_PRESUPUESTO_LINEAS` son la fuente
  de verdad para el agregado y sus líneas.
- **RN-002**: `PREXT_PRESUPUESTO_AVISOS` no existe y no puede recrearse.
- **RN-003**: una línea contiene exactamente los ocho atributos definidos en
  RF-003.
- **RN-004**: `importe = cantidad × precioUnitario`.
- **RN-005**: el orden de las líneas es positivo, único dentro del presupuesto
  y consecutivo después de guardar.
- **RN-006**: el presupuesto vacío tiene subtotal, descuentos y total `0.00`.
- **RN-007**: todos los presupuestos mantienen descuentos `0.00`; subtotal y
  total son iguales y corresponden a la suma decimal de los importes de línea.
- **VAL-001**: cantidad debe ser un entero mayor que cero.
- **VAL-002**: descripción debe ser no vacía y no superar 200 caracteres.
- **VAL-003**: precio unitario e importe deben ser decimales no negativos con
  un máximo de dos decimales.
- **VAL-004**: tasa, cuando exista, debe ser una identidad válida.
- **VAL-005**: una versión esperada distinta de la persistida debe rechazar el
  guardado completo.

## Contratos

- **Creación**: recibe una solicitud admitida y crea una cabecera de borrador
  sin líneas ni avisos.
- **Detalle**: devuelve cabecera y líneas con los atributos vigentes; no expone
  avisos ni metadatos retirados.
- **Edición**: recibe versión esperada y colección ordenada de líneas con tasa
  opcional, descripción, cantidad y precio unitario.
- **Guardado correcto**: devuelve el presupuesto con versión incrementada,
  líneas reemplazadas, descuentos `0.00` y total igual al subtotal.
- **Errores observables**: presupuesto inexistente, estado no editable, línea
  inválida, conflicto de versión o fallo transaccional.
- **Emisión**: requiere al menos una línea y no contempla avisos.
- **Revisión**: crea una nueva versión copiando exclusivamente las columnas
  vigentes.
- **Compatibilidad**: se conservan las rutas funcionales de la feature 002,
  excepto campos y comportamientos expresamente sustituidos por esta spec.

## Entidades y datos

### Presupuesto

Representa exclusivamente las columnas vigentes de `PREXT_PRESUPUESTOS`:

- identidad y solicitud;
- número, versión, estado, moneda y año académico;
- snapshot de destinatario, curso y alojamiento;
- noches y observaciones de cabecera;
- subtotal, descuentos y total;
- versión optimista;
- usuarios y fechas de creación, actualización, emisión y envío;
- colección de líneas.

No contiene avisos.
`descuentos` se conserva por correspondencia física, pero su único valor válido
es `0.00`.

### PresupuestoLinea

Representa exclusivamente:

- `id`;
- `orden`;
- `tasaId`, nullable;
- `descripcion`;
- `cantidad`;
- `precioUnitario`;
- `importe`.

La referencia al presupuesto se mantiene en persistencia o mapeo cuando sea
necesaria, sin añadir atributos no existentes a la entidad.

### Impacto Oracle

La futura implementación deberá versionar los procedimientos necesarios para:

- actualizar cabecera comprobando la versión esperada;
- distinguir inexistencia de conflicto de versión;
- eliminar o sustituir líneas sin `DELETE` directo desde PHP;
- permitir la reinserción de la colección resultante;
- actualizar envíos mediante procedimiento si actualmente contienen
  mutaciones directas.

Los procedimientos recibirán todos los datos mediante parámetros y no
ejecutarán `COMMIT` ni `ROLLBACK`. Las consultas `SELECT` permanecerán locales,
explícitas y parametrizadas en cada método de acceso.

## Criterios de éxito

- **CE-001**: el 100 % de las rutas de presupuesto incluidas funciona sin
  consultar una tabla de avisos.
- **CE-002**: ninguna referencia ejecutable a `PresupuestoAviso`,
  `PREXT_PRESUPUESTO_AVISOS` o atributos de línea eliminados permanece después
  de la implementación.
- **CE-003**: el 100 % de las líneas reconstituidas y guardadas contiene
  únicamente los ocho atributos vigentes.
- **CE-004**: todos los casos de cantidad por precio incluidos en pruebas
  producen importes exactos a dos decimales.
- **CE-004A**: el 100 % de los presupuestos creados o actualizados conserva
  descuentos `0.00` y total igual al subtotal.
- **CE-005**: ningún `UPDATE` o `DELETE` directo permanece en las clases PHP de
  persistencia de presupuestos.
- **CE-006**: todos los conflictos de versión probados dejan cabecera y líneas
  sin cambios.
- **CE-007**: todos los fallos simulados durante el reemplazo de líneas revierten
  la operación completa.
- **CE-008**: creación vacía, edición, emisión, cancelación, revisión, PDF,
  envío e historial superan sus pruebas dirigidas.
- **CE-009**: los scripts Oracle superan la estrategia de validación no
  destructiva definida en planificación.
- **CE-010**: el registro de la feature y sus validaciones queda incorporado a
  `.control/changelog/YYYY-MM-DD.md` antes de marcarla Implementada.

## Riesgos

- **Incompatibilidad de datos anteriores**: registros creados con el modelo
  antiguo podrían contener información sin equivalente; planificación deberá
  verificar el estado real sin inventar columnas de compatibilidad.
- **Atomicidad incompleta**: separar actualización de cabecera y reemplazo de
  líneas puede dejar estados parciales si los procedimientos confirman por su
  cuenta.
- **Errores Oracle indistinguibles**: un contrato insuficiente puede confundir
  inexistencia con concurrencia.
- **Referencias huérfanas**: avisos y atributos eliminados atraviesan dominio,
  aplicación, persistencia, presentación, documentos y pruebas.
- **Cambios locales concurrentes**: existen modificaciones no confirmadas en
  persistencia y presentación; la futura implementación deberá preservarlas y
  reconciliarlas mediante tareas explícitas.

## Supuestos

- El esquema suministrado en el prompt es la fuente de verdad y ya está
  desplegado o será desplegado por un proceso externo autorizado.
- No se requiere migrar ni recuperar datos de avisos.
- Las inserciones parametrizadas desde PHP siguen permitidas.
- La aplicación continúa gobernando la transacción completa.
- `TASA_CODNUM` es la única trazabilidad de tasa disponible en una línea.
- No se aplican descuentos; la columna de cabecera se conserva siempre en
  `0.00`.
- El mantenimiento de tasas no forma parte de esta iniciativa.
- La feature 002 conserva creación inicialmente vacía y eliminación total del
  recálculo automático.

## Dependencias

- Esquema físico Oracle descrito por el propietario.
- Repositorios, mapeadores y casos de uso existentes de presupuestos.
- Paquete Oracle de presupuestos y scripts versionados bajo
  `database/Migrations`.
- Infraestructura compartida de transacciones, documentos, correo y CSRF.
- Feature 002 ubicada en `specs/002-presupuesto-lineas-tasas/`.

## Decisiones pendientes

- Ninguna.
