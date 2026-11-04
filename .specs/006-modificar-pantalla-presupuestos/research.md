# Investigación: selección de tasas en presupuestos

## 1. Definición técnica de tasa disponible

**Decisión**: considerar seleccionable una tasa existente con origen `UXXI` y
con concepto y ámbito presupuestarios informados.

**Justificación**: el modelo no dispone de un estado activo. El origen separa
las tasas importadas de las manuales y la pareja concepto/ámbito confirma que
la tasa fue clasificada por el flujo de la feature 005. Descripción e importe
ya son obligatorios en `PREXT_TASAS`.

**Alternativas consideradas**:

- Reutilizar el listado administrativo: descartado porque incluye tasas
  manuales, filtros y paginación.
- Considerar cualquier tasa UXXI, aunque no esté clasificada: descartado porque
  no podría completar el concepto requerido.
- Añadir un estado activo: descartado por no existir requisito funcional.

## 2. Fuente autoritativa de valores derivados

**Decisión**: el POST transporta únicamente el id de tasa y la cantidad; la
aplicación resuelve concepto, descripción y precio desde Oracle.

**Justificación**: los campos HTML son manipulables y la spec prohíbe su edición
manual. Resolver por ids también permite comprobar origen, clasificación y
existencia en el instante del guardado.

**Alternativas consideradas**:

- Confiar en campos readonly: descartado porque `readonly` no garantiza
  integridad.
- Firmar los valores del navegador: descartado por complejidad innecesaria y
  porque aun así habría que comprobar disponibilidad.
- Consultar una tasa por fila: descartado para evitar N+1; se resolverá el lote.

## 3. Conservación de instantáneas

**Decisión**: guardar concepto, descripción y precio en la línea. Si una línea
persiste con la misma tasa y su snapshot está completo, cambiar cantidad no
refresca esos valores; una selección distinta o una línea legacy incompleta sí
copia los valores actuales.

**Justificación**: preserva el comportamiento vigente de presupuestos y evita
que una sincronización posterior cambie silenciosamente un borrador. Al mismo
tiempo permite regularizar líneas anteriores a la feature.

**Alternativas consideradas**:

- Resolver siempre desde la tasa al leer: descartado porque mutaría históricos.
- Refrescar en cada guardado: descartado porque el usuario no habría cambiado la
  selección.
- Guardar solo `tasaId`: descartado porque el concepto no tendría snapshot y la
  descripción/precio actuales ya siguen el modelo de copia.

## 4. Compatibilidad con líneas antiguas

**Decisión**: mantener nullable tanto `TASA_CODNUM` como el nuevo concepto en
Oracle y exigir completitud desde `replaceDraft()` únicamente para la versión
que se guarda.

**Justificación**: presupuestos históricos y borradores no editados no deben
transformarse. La reconstitución debe admitirlos, pero una edición confirmada
debe cumplir la nueva regla.

**Alternativas consideradas**:

- `NOT NULL` y backfill global: descartado porque inventaría asociaciones para
  líneas manuales.
- Bloquear la apertura del borrador: descartado porque impediría regularizarlo.
- Permitir seguir guardando líneas manuales: descartado por decisión funcional
  explícita.

## 5. Unicidad por presupuesto

**Decisión**: validar ids duplicados en aplicación y dominio, y añadir un índice
único funcional solo para líneas con concepto no nulo.

**Justificación**: las dos capas dan mensajes funcionales y protegen otros
consumidores; Oracle evita carreras o escrituras inconsistentes. La condición
preserva líneas legacy sin normalizar.

**Alternativas consideradas**:

- Solo JavaScript: descartado porque puede eludirse.
- Constraint global `(presupuesto_codnum, tasa_codnum)`: descartado porque puede
  invalidar históricos.
- Solo aplicación: descartado porque no protege frente a concurrencia o futuros
  consumidores.

## 6. Contrato de inserción Oracle

**Decisión**: añadir el procedimiento autónomo `UIMPADM.INSERTAR_LINEA_TASA` y
conservar sin cambios `UIMPADM.PKG_PREINSEXT.INSERTAR_LINEA`.

**Justificación**: permite escribir el nuevo snapshot sin romper consumidores
ni impedir el rollback de aplicación. Evita reemplazar un paquete compartido y
reduce la superficie operativa de la migración.

**Alternativas consideradas**:

- Cambiar la firma de `insertar_linea`: descartado por incompatibilidad.
- Insertar SQL directo desde PHP: descartado porque rompe el patrón operativo
  del módulo y duplica manejo de secuencia.
- Sobrecargar con el mismo nombre: descartado para evitar resolución ambigua en
  OCI y facilitar diagnóstico.

**Inventario de solo lectura (2026-07-31)**:

- `UIMPADM.PKG_PREINSEXT` y su cuerpo están `VALID`.
- `INSERTAR_LINEA` conserva siete argumentos de entrada: presupuesto y tasa
  `NUMBER`; orden, descripción, cantidad, precio e importe `VARCHAR2`.
- No existe todavía el procedimiento autónomo `UIMPADM.INSERTAR_LINEA_TASA`.
- La nueva firma añade `P_CONCEPTO_PRESUPUESTO` entre orden y descripción y
  conserva el resto del contrato observado.

## 7. Interacción en navegador

**Decisión**: usar opciones con atributos de datos para completar campos de
solo lectura y JavaScript focalizado para detectar duplicados, manteniendo
validación HTML y de servidor.

**Justificación**: ofrece respuesta inmediata sin endpoint adicional y conserva
el módulo ES5 existente. El catálogo se carga una vez, como exige la ausencia
de filtros.

**Alternativas consideradas**:

- Endpoint de detalle por tasa: descartado porque añade red y contrato sin
  necesidad.
- Componente frontend nuevo: descartado por alcance y stack legacy.
- Deshabilitar opciones como única defensa: descartado porque el DOM se puede
  manipular.

## 8. Puerta de validación

**Decisión**: usar `composer lint:php`, `composer test:unit` y el Jest focalizado
de `presupuestoDraftLinesTest.js`.

**Justificación**: es la política ordinaria de desarrollo vigente. La migración
Oracle requiere una comprobación separada y autorizada por su naturaleza, no
una suite completa añadida a la puerta cotidiana.

**Alternativas consideradas**:

- `quality:check`, PHPStan, PHPCS o suites completas: reservadas para promoción
  o producción.
- Omitir Jest: descartado porque se modifica comportamiento JavaScript.
- Sustituir `composer test:unit` por comandos ad hoc: descartado. El script
  canónico selecciona conjuntamente `Backoffice Unit` y `Preinsext Unit` y
  cualquier fallo real debe permanecer visible.
