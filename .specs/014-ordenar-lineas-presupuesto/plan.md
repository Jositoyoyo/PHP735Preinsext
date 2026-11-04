# Plan técnico: ordenar líneas de presupuesto

## Diseño

- La plantilla de líneas añadirá una columna con un botón asa por fila. El
  mismo marcado se usará para líneas persistidas y nuevas.
- `draftLines.js` gestionará eventos delegados sobre el contenedor de filas.
  Pointer Events permitirán arrastre con ratón y táctil sin añadir dependencias.
- Las teclas `ArrowUp` y `ArrowDown` moverán la fila activa una posición y
  mantendrán el foco en el asa.
- La reordenación moverá directamente los nodos `<tr>` del formulario. Así, la
  serialización conserva el orden de las filas sin crear un endpoint ni un
  campo de persistencia adicional.
- Las filas ocultas se excluirán de los destinos y de la renumeración, pero se
  conservarán en el formulario para que el flujo actual de borrado no cambie.

## Cambios de presentación

- Añadir textos de accesibilidad para español e inglés.
- Añadir estilos acotados para el asa, la fila en movimiento y el destino
  visual.
- No mostrar el componente en la vista de presupuestos emitidos, que no usa la
  plantilla de borrador.

## Persistencia y compatibilidad

El caso de uso existente ya recorre las filas recibidas, las renumera desde 1 y
construye `PresupuestoLinea` con ese orden. El repositorio existente escribe el
orden en `ORDEN` y la lectura ya usa `ORDER BY l.orden`; no se modifica SQL,
Oracle, rutas ni interfaces públicas.

## Validación

- Jest sobre `presupuestoDraftLinesTest.js` para teclado, Pointer Events,
  límites, filas nuevas, campos asociados y filas ocultas.
- PHPUnit sobre el caso de uso para comprobar que el orden recibido se conserva
  y se renumera.
- PHPUnit sobre la vista para comprobar el asa y la sintaxis Twig.
