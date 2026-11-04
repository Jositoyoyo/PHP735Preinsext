# Especificación: presupuestos inicialmente vacíos

**Feature**: `002-presupuesto-lineas-tasas`
**Creada**: 2026-07-27
**Modificada**: 2026-07-28
**Estado**: Implementada
**Tipo**: Corrección funcional sobre módulo legacy

## Trazabilidad de estado

- 2026-07-27: creada en estado Borrador.
- 2026-07-28: el propietario sustituye el cálculo automático por creación
  vacía y aprueba expresamente la implementación.
- 2026-07-28: transición `Borrador -> Aprobada`.
- 2026-07-28: transición `Aprobada -> En implementación`.
- 2026-07-28: transición `En implementación -> Implementada` después de
  completar las tareas y registrar las validaciones en `tasks.md`.

## Objetivo

Crear todo presupuesto nuevo sin líneas, avisos ni importes calculados. Las
líneas se incorporarán exclusivamente mediante la edición del borrador.

Se elimina por completo el recálculo automático. Los presupuestos históricos
con líneas de origen `TASA` conservan sus datos, trazabilidad y reglas de
edición sin migraciones.

## Alcance

### Incluido

- Crear un borrador vacío para una solicitud admitida.
- Crear el borrador aunque no existan tasas para su año académico.
- Mantener la creación dentro de una transacción.
- Eliminar las rutas, interfaz, controlador, caso de uso e infraestructura
  exclusiva del cálculo y recálculo automáticos.
- Mantener el alta, edición y eliminación manual de líneas.
- Mantener la edición y eliminación de líneas históricas `TASA`.
- Mantener bloqueada la emisión mientras el borrador no tenga líneas.
- Actualizar contratos, pruebas y documentación SDD.

### Fuera de alcance

- Borrar, convertir o migrar líneas históricas.
- Cambiar el CRUD, clasificación, importación o esquema de tasas.
- Introducir DDL, migraciones o cambios de paquetes Oracle.
- Actualizar PHP, Symfony o dependencias.
- Modificar emisión, PDF, envío, revisión o historial salvo para conservar su
  comportamiento existente.

## Actores

- **Administrador de backoffice**: crea un borrador y añade sus líneas.
- **Revisor**: consulta la trazabilidad de líneas históricas.
- **Sistema**: valida solicitud, estado, concurrencia, CSRF y persistencia.

## Historias de usuario

### HU1 - Crear un borrador vacío (P1)

Como administrador, quiero que un presupuesto nuevo se abra vacío, para decidir
manualmente qué conceptos e importes contiene.

**Aceptación independiente**: crear un borrador para una solicitud admitida sin
tasas y comprobar líneas y avisos vacíos, `noches=null` y totales `0.00`.

### HU2 - Editar líneas manualmente (P1)

Como administrador, quiero añadir, modificar y eliminar líneas del borrador,
para construir el presupuesto sin generación automática.

**Aceptación independiente**: añadir varias líneas, guardar y verificar sus
totales; eliminar todas y comprobar que la emisión queda bloqueada.

### HU3 - Conservar líneas históricas (P1)

Como revisor, quiero conservar las líneas antiguas de origen `TASA`, para no
alterar presupuestos ya almacenados.

**Aceptación independiente**: consultar, ajustar con motivo y eliminar una
línea histórica sin cambiar su origen ni referencias mientras exista.

## Requisitos funcionales

- **RF-001**: la creación DEBE validar que la solicitud existe y está admitida.
- **RF-002**: si ya existe un borrador activo, DEBE devolverse sin crear otro.
- **RF-003**: un borrador nuevo DEBE tener `lineas=[]`, `avisos=[]`,
  `noches=null`, subtotal `0.00`, descuentos `0.00` y total `0.00`.
- **RF-004**: la creación NO DEBE consultar tasas ni depender de su existencia.
- **RF-005**: la persistencia del borrador DEBE ejecutarse en una transacción.
- **RF-006**: no DEBE existir ninguna acción o ruta de recálculo automático.
- **RF-007**: las líneas nuevas solo se incorporarán mediante edición manual.
- **RF-008**: un borrador sin líneas NO DEBE poder emitirse.
- **RF-009**: las líneas históricas `TASA` NO DEBEN migrarse, borrarse ni
  convertirse automáticamente.
- **RF-010**: una línea histórica `TASA` DEBE poder ajustarse con motivo,
  conservando origen e identificadores.
- **RF-011**: una línea histórica `TASA` DEBE poder eliminarse mediante el flujo
  normal de edición.
- **RF-012**: se mantienen CSRF, `rowVersion`, validaciones y atomicidad de la
  edición.

## Requisitos no funcionales

- **RNF-001**: compatibilidad con PHP 7.3/7.4 y Symfony 5.4.
- **RNF-002**: respetar las capas `Domain`, `Application`, `Infrastructure` y
  `Presentation`.
- **RNF-003**: no introducir dependencias, migraciones ni cambios de esquema.
- **RNF-004**: retirar registros y código huérfanos exclusivos del cálculo.
- **RNF-005**: conservar intacto el mantenimiento de tasas.
- **RNF-006**: superar PHPUnit dirigido, Jest, sintaxis PHP, PHPStan y PSR-12.

## Escenarios de aceptación

1. Una solicitud admitida crea un borrador vacío dentro de una transacción.
2. La creación funciona aunque no existan tasas clasificadas.
3. Una solicitud inexistente devuelve `request_not_found`.
4. Una solicitud no admitida devuelve `request_not_admitted`.
5. Un borrador existente se devuelve sin persistir otro.
6. Un borrador vacío no puede emitirse.
7. Las rutas de vista previa y aplicación del recálculo no existen.
8. La pantalla del borrador no muestra «Recalcular».
9. El contenedor no referencia servicios eliminados.
10. Una línea histórica `TASA` puede ajustarse con motivo y conserva su
    trazabilidad.
11. Una línea histórica `TASA` puede eliminarse.
12. El CRUD y la importación de tasas continúan sin cambios.

## Criterios de éxito

- **CE-001**: todos los borradores nuevos nacen vacíos y con totales cero.
- **CE-002**: crear un borrador no accede al repositorio de tasas.
- **CE-003**: no existe interfaz ni endpoint de recálculo.
- **CE-004**: no quedan servicios productivos huérfanos del cálculo.
- **CE-005**: los datos históricos permanecen compatibles.
- **CE-006**: las comprobaciones de calidad aplicables finalizan correctamente
  o sus bloqueos legacy ajenos quedan documentados.

## Supuestos fijados

- «No calcular nunca» elimina toda generación automática, también el recálculo.
- Las líneas se incorporan exclusivamente mediante edición manual.
- No se borran ni convierten líneas automáticas existentes.
- No habrá migraciones, DDL ni cambios en el mantenimiento de tasas.

## Riesgos

- Eliminar registros del contenedor de forma incompleta impediría arrancar la
  aplicación.
- Retirar código compartido con tasas dañaría su mantenimiento; por ello solo se
  elimina infraestructura exclusiva de presupuestos.
- Los documentos o enlaces antiguos podrían apuntar a rutas retiradas; las
  búsquedas de referencias forman parte de la validación.

## Decisiones pendientes

- Ninguna.
