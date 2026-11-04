# Modelo de datos: selección de tasas en presupuestos

## Tasa seleccionable para presupuesto

Read model derivado de una tasa persistida que cumple todas estas condiciones:

- `id`: entero positivo, identidad interna estable.
- `origen`: `UXXI`.
- `conceptoPresupuesto`: código no vacío y válido en el catálogo vigente.
- `ambitoPresupuesto`: código no vacío; confirma la clasificación completa.
- `descripcion`: texto obligatorio, máximo vigente de la tasa.
- `importe`: decimal no negativo con dos posiciones; se usa como precio
  unitario al seleccionar.

No incluye tasas manuales, desclasificadas, inexistentes o eliminadas. El orden
de presentación es concepto, descripción e id.

## Línea de presupuesto

### Campos

- `id`: entero positivo nullable para una línea nueva.
- `orden`: entero positivo correlativo dentro del presupuesto.
- `tasaId`: entero positivo nullable únicamente para lectura legacy; obligatorio
  al guardar un borrador con esta feature.
- `conceptoPresupuesto`: código de la tasa copiado como instantánea; nullable
  para lectura legacy y obligatorio al guardar.
- `descripcion`: texto de la tasa copiado como instantánea, máximo 200.
- `cantidad`: entero positivo editable.
- `precioUnitario`: importe de la tasa copiado como instantánea.
- `importe`: `cantidad × precioUnitario`, normalizado a dos decimales.

### Invariantes al guardar un borrador

- Cada línea activa tiene una tasa seleccionable y un concepto no vacío.
- `tasaId` no se repite dentro del presupuesto.
- Descripción y precio no proceden del POST.
- Cantidad cumple la validación positiva vigente.
- Orden se recalcula según las líneas activas después de aplicar borrados.
- Si se conserva el mismo `tasaId` y la instantánea está completa, se mantienen
  concepto, descripción y precio anteriores.
- Si cambia la tasa o falta el concepto legacy, se copia la instantánea vigente.

### Estados de compatibilidad

```text
Línea legacy manual (sin tasa/concepto)
    -> abrir borrador: permitido
    -> guardar sin selección: rechazado
    -> seleccionar tasa: línea normalizada

Línea legacy vinculada (tasa, sin concepto)
    -> abrir borrador: permitido
    -> guardar con tasa aún disponible: completa snapshot

Línea normalizada
    -> misma tasa: conserva snapshot y admite cambiar cantidad
    -> otra tasa: sustituye snapshot
    -> tasa no disponible: guardado rechazado
```

## Presupuesto en borrador

### Relaciones

- Contiene cero o más líneas mientras se edita.
- Cada línea normalizada referencia una tasa seleccionable.
- Una tasa puede estar en muchos presupuestos, pero una sola vez en cada uno.

### Transición de guardado

1. Validar identidad y pertenencia de líneas persistidas.
2. Excluir las líneas marcadas para borrado.
3. Validar formato y unicidad de todos los `tasaId` activos.
4. Resolver en lote las tasas seleccionables.
5. Construir o conservar instantáneas según la selección.
6. Validar el agregado completo y recalcular importes y totales.
7. Reemplazar líneas y cabecera dentro de una única transacción con control de
   versión optimista.

Si falla cualquier paso, el presupuesto no se guarda parcialmente.

## Cambios Oracle

### `UIMPADM.PREXT_PRESUPUESTO_LINEAS`

Campo aditivo:

- `CONCEPTO_PRESUPUESTO VARCHAR2(20) NULL`.

Índice único funcional:

- Clave lógica: presupuesto y tasa solo cuando `CONCEPTO_PRESUPUESTO` no es
  nulo.
- Objetivo: impedir duplicados de líneas normalizadas sin invalidar históricos.

Se mantienen:

- FK de `TASA_CODNUM` a `PREXT_TASAS.CODNUM`.
- Nulabilidad legacy de `TASA_CODNUM`.
- Instantáneas existentes de descripción, precio e importe.
- Orden y restricciones de valores positivos.

### Contratos de inserción Oracle

- `UIMPADM.PKG_PREINSEXT.INSERTAR_LINEA` permanece sin cambios.
- El procedimiento autónomo `UIMPADM.INSERTAR_LINEA_TASA` añade el concepto al
  contrato de inserción de línea sin reemplazar el paquete compartido.

## Migración y reversión

- No hay backfill automático.
- El cambio de esquema es compatible con la aplicación anterior.
- La aplicación nueva se despliega después del procedimiento nuevo.
- El rollback de aplicación puede usar el procedimiento anterior y dejar el
  esquema aditivo.
- El rollback de esquema aborta si existe algún concepto guardado; solo en un
  estado sin datos nuevos puede retirar índice, procedimiento nuevo y columna.
