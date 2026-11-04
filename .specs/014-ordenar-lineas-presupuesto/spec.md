# Ordenación arrastrable de líneas de presupuesto

## Contexto

Las líneas de un presupuesto en estado borrador se muestran en una tabla y se
pueden añadir o eliminar, pero actualmente no se puede cambiar su orden desde
la pantalla. El orden es relevante porque se muestra en el detalle y en el
documento generado.

## Objetivo

Permitir que un usuario reordene las líneas de un borrador desde la pantalla y
que el orden visible quede guardado al guardar el borrador.

## Actores

- Personal autorizado del backoffice que edita un presupuesto en borrador.

## Requisitos funcionales

- **RF-001**: cada línea visible del borrador DEBE mostrar un control dedicado
  para iniciar su reordenación.
- **RF-002**: el usuario DEBE poder mover una línea mediante arrastre con
  ratón o pantalla táctil.
- **RF-003**: el usuario DEBE poder mover una línea una posición arriba o abajo
  usando las flechas del teclado cuando el control tenga el foco.
- **RF-004**: el número visible de cada línea DEBE actualizarse después de cada
  movimiento.
- **RF-005**: los campos, tasa, identificador y acciones de una línea DEBEN
  permanecer asociados a ella al cambiar de posición.
- **RF-006**: las líneas marcadas para eliminar y ocultas NO DEBEN participar
  en la numeración ni ser destinos de reordenación.
- **RF-007**: al guardar el borrador, el orden mostrado DEBE enviarse y
  conservarse al volver a cargar el presupuesto.
- **RF-008**: la pantalla de presupuestos emitidos NO DEBE mostrar controles de
  reordenación.

## Escenarios de aceptación

### Reordenación mediante arrastre

- Dado un borrador con cuatro líneas ordenadas del 1 al 4.
- Cuando el usuario arrastra la línea 2 antes de la línea 1.
- Entonces la línea arrastrada aparece como línea 1 y las restantes se
  renumeran consecutivamente.

### Reordenación mediante teclado

- Dado que el asa de la línea 2 tiene el foco.
- Cuando el usuario pulsa `ArrowUp`.
- Entonces la línea 2 pasa a la posición 1 y el foco permanece en su asa.

### Persistencia

- Dado un borrador cuya línea 2 se ha movido a la posición 1.
- Cuando el usuario guarda el borrador y vuelve a abrirlo.
- Entonces las líneas se muestran en el mismo orden.

### Eliminación durante la edición

- Dado un borrador con una línea visible y otra marcada para eliminar.
- Cuando el usuario reordena las líneas visibles.
- Entonces la línea oculta no recibe número visible ni se ofrece como destino.

## Fuera de alcance

- Guardado automático durante el arrastre.
- Reordenación de presupuestos emitidos.
- Cambios de tablas, paquetes Oracle, rutas HTTP o contratos públicos.

## Criterios de éxito

- La línea arrastrada aparece en la nueva posición sin perder sus valores.
- El guardado y la recarga conservan el orden seleccionado.
- Las acciones de añadir y eliminar continúan funcionando junto con la
  reordenación.
- Las pruebas JavaScript y las regresiones PHP de orden pasan.
