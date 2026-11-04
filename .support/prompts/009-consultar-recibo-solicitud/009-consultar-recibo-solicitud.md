---
name: 009-consultar-recibo-solicitud
description: Recuperar 
agent: agent
---

Sigue íntegramente el proceso, las reglas y el flujo interactivo definidos en:

`.github/prompts/speckit-specify-prompt-interactive.prompt.md`

Utiliza ese prompt como procedimiento principal para realizar el descubrimiento funcional y generar posteriormente la especificación.

---

# Iniciativa

## Tipo de iniciativa

Añadir una funcionalidad: consulta del recibo de matrícula asociado a una solicitud.

## Contexto

Tras el envío del presupuesto, el alumno puede aceptarlo o rechazarlo.

Cuando el presupuesto ha sido aceptado, se genera en UXXI un recibo para que el alumno pueda abonar las tasas de matrícula. Los medios de pago contemplados son:

* Transferencia bancaria.
* Pago con tarjeta.

La información del recibo y de su cobro se registra inicialmente en UXXI. La aplicación `preinsext` debe consultarla mediante la vista:

```text
uimpadm.vprext_uxxi_recibos
```

La consulta se realiza para la solicitud/alumno y el curso académico correspondientes.

Para considerar un recibo como realmente cobrado, deben estar informados tanto la fecha de cobro como el importe cobrado. La mera existencia de un recibo, o la identificación del medio de pago, no implica que esté pagado.

## Objetivo funcional

En la pantalla **Ficha administrativa** de una preinscripción se debe incorporar un bloque de información sobre el pago de las tasas de matrícula.

Al visualizar la ficha, el sistema debe recuperar de forma asíncrona la información del recibo desde UXXI y mostrar al usuario un estado comprensible, sin recargar la página.

El bloque debe permitir distinguir claramente entre:

* Recibo no emitido o no localizado en UXXI.
* Recibo emitido pendiente de pago.
* Recibo pagado.

Cuando el recibo esté pagado, se debe mostrar un botón para generar y descargar la carta de confirmación de matrícula en formato PDF.

## Reglas funcionales

1. La consulta del recibo solo se realizará cuando la solicitud esté en un estado que permita tener presupuesto aceptado y recibo emitido.

2. No se realizará la consulta para solicitudes en estado:

   * Borrador.
   * Pendiente.
   * Rechazada.

3. Si UXXI no devuelve ningún recibo aplicable, el sistema mostrará el estado:

   ```text
   Recibo no emitido
   ```

   Este estado no debe presentarse como “Pendiente de pago”, ya que no existe evidencia de que el recibo haya sido emitido.

4. Si UXXI devuelve un recibo, pero no consta simultáneamente la fecha de cobro y el importe cobrado, el sistema mostrará:

   ```text
   Pendiente de pago
   ```

5. Si UXXI devuelve un recibo con fecha de cobro e importe cobrado informados, el sistema mostrará:

   ```text
   Pagada
   ```

6. Para un recibo pagado, se mostrará, como mínimo:

   * Número o referencia del recibo.
   * Fecha de emisión.
   * Importe del recibo.
   * Importe cobrado.
   * Fecha de cobro.
   * Medio de pago: tarjeta o transferencia bancaria, cuando UXXI permita identificarlo.

7. El botón de descarga de la carta de confirmación de matrícula solo estará visible y disponible cuando el recibo figure como pagado.

8. La carta se generará en formato PDF y se descargará para el usuario desde la ficha administrativa.

9. Si no es posible recuperar la información de UXXI, se mostrará un mensaje funcional de error, sin impedir la consulta del resto de datos de la ficha administrativa.

## Comportamiento esperado

1. El usuario accede a la pantalla **Ficha administrativa** de una preinscripción.

2. El sistema comprueba si el estado de la solicitud permite consultar el recibo.

3. Si no procede consultar el recibo, no se muestra información de pago o se muestra el mensaje funcional que se determine durante el descubrimiento.

4. Si procede, la pantalla muestra inicialmente un indicador de carga en el bloque de pago.

5. El sistema consulta UXXI de forma asíncrona.

6. Según el resultado, el sistema muestra uno de los siguientes casos:

   * **Recibo no emitido**: no se ha encontrado ningún recibo asociado.
   * **Pendiente de pago**: existe recibo, pero no consta un cobro completo.
   * **Pagada**: existe recibo y constan fecha e importe cobrados.

7. Cuando el estado sea **Pagada**, el usuario puede pulsar **Descargar carta de confirmación de matrícula**.

8. El sistema genera la carta y entrega el PDF para su descarga.

## Mensajes funcionales mínimos

* `No se ha emitido ningún recibo de matrícula para esta solicitud.`
* `El recibo de matrícula está pendiente de pago.`
* `La matrícula está pagada.`
* `No ha sido posible consultar la información de pago en este momento. Inténtelo de nuevo más tarde.`
* `No ha sido posible generar la carta de confirmación de matrícula.`

## Referencias visuales

Las capturas de UXXI se encuentran en:

```text
prompts/009-consultar-recibo-solicitud/*
```

Se utilizarán como referencia funcional para identificar los datos disponibles de recibo, cobro y medio de pago.

## Restricciones de alcance

La especificación debe centrarse exclusivamente en:

* El comportamiento visible para el usuario.
* Las reglas funcionales aplicables.
* Las validaciones y mensajes funcionales.
* Los escenarios principales, alternativos y casos límite.
* Los criterios de aceptación verificables.

No definir todavía clases, métodos, servicios, controladores, repositorios, consultas SQL, tablas, DTO, entidades, eventos, detalles del framework ni decisiones arquitectónicas. Estos aspectos corresponden a `plan.md`.

No ampliar el alcance a otras fases del ciclo de vida de la solicitud, del presupuesto ni de la matrícula.
