# Modelo de datos: presupuestos inicialmente vacíos

## Presupuesto

Un presupuesto nuevo se inicializa con:

```text
estado = BORRADOR
lineas = []
avisos = []
noches = null
subtotal = 0.00
descuentos = 0.00
total = 0.00
rowVersion = 1
```

La creación no añade referencias a tasas.

## Línea de presupuesto

Las líneas nuevas se crean mediante edición y tienen origen `MANUAL`.

Las líneas históricas pueden conservar:

- origen `TASA`;
- `tasaId`;
- `tasaUxxiId`;
- código;
- marca y motivo de ajuste.

No se transforma ningún registro existente. Al ajustar una línea histórica se
mantienen origen y referencias; al eliminarla desaparece del agregado mediante
el flujo de edición normal.

## Estados relevantes

```text
sin presupuesto --crear--> BORRADOR vacío
BORRADOR --guardar líneas--> BORRADOR (rowVersion + 1)
BORRADOR vacío --emitir--> rechazo issue_blocked
BORRADOR con líneas válidas --emitir--> EMITIDO
```

No existe transición de recálculo.

## Persistencia

No hay cambios de esquema, migraciones, DDL ni paquetes Oracle. Se reutiliza la
persistencia existente de cabecera, líneas, avisos, totales y versión.
