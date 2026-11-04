# Investigación: actualización del módulo de tasas

## Decisión 1: identidad UXXI persistida

**Decisión**: usar únicamente `codnum` de `vprext_uxxi_tasas` como `uxxiId` y
localizar tasas importadas mediante `findByUxxiId`.

**Motivo**: la aclaración funcional confirma que `codnum` identifica la tasa y
que curso/año son contexto de búsqueda y validación, no componentes de la
identidad persistida. El código actual usa erróneamente `cim_codnum` y una clave
compuesta con datos que se eliminan.

**Alternativas consideradas**:

- Mantener `cim_codnum`: descartada por contradecir la consulta confirmada.
- Mantener una clave `uxxiId + curso + año`: descartada porque permitiría
  duplicar el mismo id cuando cambie el contexto.

## Decisión 2: validación de la selección

**Decisión**: construir el identificador seleccionable con un hash determinista
de `uxxiId + cursoCodigo + anyoAcademico`, volver a consultar la fuente y
resolver la selección contra los resultados actuales.

**Motivo**: prueba que el identificador seleccionado pertenece a la búsqueda
vigente sin confiar en descripciones, importes o datos auxiliares enviados por
el cliente.

**Alternativas consideradas**:

- Enviar todos los campos UXXI en el POST: descartada por manipulación y
  duplicación del contrato.
- Seleccionar solo por `uxxiId`: descartada porque omite la validación
  contextual confirmada.

## Decisión 3: contrato de `UxxiTasaRow`

**Decisión**: representar `codnum`, `pla_codalf`, `desid1`, `desid3`, `impeco`,
`ace_codnum`, `cim_tipcim`, `cim_codnum` y `any_anyaca`. `desid3` será nullable
y `cim_codnum` auxiliar.

**Motivo**: coincide exactamente con la proyección SQL proporcionada y separa
la identidad de los datos auxiliares.

**Alternativas consideradas**:

- Conservar `tma_codnum`: descartada porque ya no está en la consulta aprobada.
- Omitir auxiliares: descartada porque la spec pide que el candidato refleje la
  fuente aunque no los persista.

## Decisión 4: agrupación y ambigüedad

**Decisión**: agrupar por la terna seleccionable y comparar dentro del grupo
curso, año, importe normalizado, `desid1` normalizado y `desid3` normalizado.
Ignorar diferencias limitadas a `ace_codnum`, `cim_tipcim` o `cim_codnum`.

**Motivo**: implementa las respuestas de aclaración finales y evita elegir
arbitrariamente una descripción o un importe.

**Alternativas consideradas**:

- Comparar todos los campos: descartada porque bloquearía diferencias
  auxiliares sin impacto en `Tasa`.
- Elegir la primera fila: descartada por no ser una regla funcional
  determinista ante descripciones incompatibles.

## Decisión 5: descripción inglesa

**Decisión**: añadir `descripcionIngles` nullable, con máximo de 75 caracteres,
normalización `trim` y conversión de vacío a `null`. En UXXI procede de
`desid3`; en CRUD manual puede informarse o dejarse vacía.

**Motivo**: la longitud mantiene simetría con `descripcion` y cabe en un
`VARCHAR2(75)` sin ampliar arbitrariamente el contrato. La nulabilidad preserva
tasas históricas y candidatos sin traducción.

**Alternativas consideradas**:

- Hacerla obligatoria: descartada por la aclaración explícita.
- Concatenarla con la principal: descartada porque son campos funcionales
  distintos.

## Decisión 6: tratamiento de curso y año

**Decisión**: buscar la tasa existente por `uxxiId`; si curso o año no coincide
con lo almacenado, devolver inconsistencia no seleccionable y rechazar también
la importación si se intenta con una selección caducada.

**Motivo**: impide la reasignación silenciosa confirmada como inválida y mantiene
la defensa tanto en consulta como en escritura.

**Alternativas consideradas**:

- Actualizar curso/año: descartada por la aclaración.
- Crear otra tasa: descartada por la unicidad de `uxxiId`.

## Decisión 7: atomicidad del lote

**Decisión**: validar todas las selecciones antes de escribir y ejecutar todas
las operaciones de persistencia dentro de una única llamada a
`TransactionManagerInterface::transactional`.

**Motivo**: el gestor Oracle existente ya hace commit o rollback sobre la
conexión compartida, pero el caso de uso de tasas no lo invoca actualmente.

**Alternativas consideradas**:

- Una transacción por fila: descartada porque permite resultados parciales.
- Compensación manual: descartada por ser menos fiable que la abstracción
  transaccional existente.

## Decisión 8: consolidación de duplicados Oracle

**Decisión**: para cada `uxxi_id` no nulo conservar la fila con
`fecha_actualizacion` más reciente y, en empate, mayor `codnum`. Reasignar
`prext_presupuesto_lineas.tasa_codnum` al ganador antes de borrar perdedores.

**Motivo**: coincide con RF-018 y protege la única FK activa encontrada hacia
`prext_tasas`.

**Alternativas consideradas**:

- Borrar sin reasignar: descartada por violar la FK y perder trazabilidad.
- Fusionar por curso/año: descartada porque la identidad confirmada es
  `uxxiId`.

## Decisión 9: esquema y restricciones

**Decisión**: añadir `descripcion_ingles VARCHAR2(75)`, sustituir unicidad
compuesta por unicidad de `uxxi_id`, simplificar checks de origen y
clasificación, y eliminar las seis columnas y el índice obsoleto.

**Motivo**: el esquema final debe expresar el dominio confirmado y evitar que
las columnas retiradas continúen condicionando inserciones.

**Alternativas consideradas**:

- Dejar columnas sin consumidores: descartada por RF-004.
- Mantener la unicidad compuesta: imposible después de retirar columnas y
  contraria a la identidad.

## Decisión 10: paquete Oracle objetivo

**Decisión**: usar `uimpadm.pkg_preinsext`, pero preparar su declaración y
cuerpo completos a partir de una exportación del objeto desplegado. Solo se
modificarán las firmas y cuerpos de tasas; todos los procedimientos ajenos al
módulo deben conservarse literalmente salvo ajustes técnicos imprescindibles y
revisados.

**Motivo**: el adaptador ejecutable llama a ese paquete y numerosos adaptadores
de otros módulos comparten el mismo objeto. Las migraciones históricas de tasas
contienen además `pkg_prext_tasas`, pero la constitución prohíbe reescribirlas y
no son el contrato invocado por el código actual. Un `CREATE OR REPLACE PACKAGE`
parcial eliminaría contratos públicos ajenos.

**Alternativas consideradas**:

- Modificar migraciones antiguas: descartada por la política Oracle.
- Cambiar PHP para usar `pkg_prext_tasas`: descartada porque ampliaría el cambio
  de contrato sin evidencia de que sea el objeto productivo.
- Regenerar un paquete que contenga solo tasas: descartada porque eliminaría
  procedimientos utilizados por otros módulos.

## Decisión 11: reversibilidad Oracle

**Decisión**: declarar la migración no reversible automáticamente y exigir una
copia recuperable previa de tasas, referencias y paquete, con restauración
humana dentro de una ventana.

**Motivo**: eliminar columnas y consolidar filas destruye valores que no pueden
reconstruirse desde el esquema final.

**Alternativas consideradas**:

- Crear un rollback vacío o solo recrear columnas: descartada porque no
  recuperaría datos ni referencias originales.
- Mantener una tabla de respaldo permanente desde la migración: descartada
  porque la política de backup y retención corresponde al operador Oracle.

## Decisión 12: calidad y estilo

**Decisión**: alinear Composer, PHPUnit, PHPCS y Deployer con `app/` y usar
módulos mantenidos de solicitudes, cursos y administración como referencia de
estilo.

**Motivo**: las rutas actuales `src/` impiden una puerta de calidad real y la
constitución excluye expresamente tasas y presupuestos como ejemplos de estilo.

**Alternativas consideradas**:

- Ejecutar comandos ad hoc sin corregir Deployer: descartada porque duplicaría
  la automatización canónica.
- Formatear todo el módulo: descartada por mezclar cambios cosméticos.
