# Investigación: eliminación del cálculo automático

## Decisión

Los presupuestos nuevos se crean vacíos y nunca generan líneas automáticamente.
No se mantiene recálculo manual ni programático.

## Motivo

El propietario fija que las líneas se incorporan exclusivamente mediante
edición manual. Mantener el calculador o un endpoint oculto introduciría dos
fuentes de comportamiento y contradiría «no calcular nunca».

## Impacto técnico

- La creación deja de depender de tasas.
- El puerto de tasas específico de presupuestos queda huérfano y se elimina.
- Las políticas de semanas y alojamiento solo consumidas por el calculador se
  eliminan.
- El CRUD y la importación de tasas permanecen intactos.
- No se altera el esquema ni se migran presupuestos históricos.

## Alternativas rechazadas

- Mantener el recálculo solo para administradores: contradice el requisito.
- Crear una línea manual vacía por defecto: el presupuesto dejaría de estar
  realmente vacío.
- Convertir líneas históricas `TASA` a `MANUAL`: rompe trazabilidad y exige
  migración.
