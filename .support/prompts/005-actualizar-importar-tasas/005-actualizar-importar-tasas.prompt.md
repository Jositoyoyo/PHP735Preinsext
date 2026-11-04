---
name: 005-actualizar-importar-tasas
description: Actualizar de funcionalidad importación de tasas
agent: agent
---

Sigue íntegramente el proceso, las reglas y el flujo interactivo definidos en:

`.github/prompts/speckit-specify-prompt-interactive.prompt.md`

Utiliza ese prompt como procedimiento principal para realizar el descubrimiento funcional y generar posteriormente la especificación.

---

# Iniciativa

## Tipo de iniciativa

Modificación de una funcionalidad existente.

## Contexto funcional

El Backoffice dispone de una pantalla para importar tasas procedentes de UXXI.

La pantalla muestra una tabla con las tasas disponibles. El usuario puede:

1. Marcar una o varias tasas.
2. Pulsar el botón inferior **«Importar seleccionadas»**.
3. Importar las tasas elegidas al sistema.

Cada fila contiene, entre otros datos:

- Identificador UXXI.
- Código de curso.
- Año académico.
- Descripción.
- Descripción en inglés.
- Importe.
- Estado de importación.

La referencia visual de la pantalla se encuentra en:

`prompts/005-actualizar-importar-tasas/005-01.png`

---

# Objetivo funcional

Actualizar la operación de importación de tasas para añadir, junto al botón inferior **«Importar seleccionadas»**, un selector llamado:

**«Concepto de presupuesto»**

El selector debe formar parte de la operación de importación y su cumplimentación debe ser obligatoria.

El concepto seleccionado se utilizará al importar las tasas marcadas.

---

# Comportamiento esperado inicialmente conocido

La interfaz debe permitir que el usuario:

1. Seleccione una o varias tasas de la tabla.
2. Seleccione un valor en **«Concepto de presupuesto»**.
3. Pulse **«Importar seleccionadas»**.
4. Importe las tasas seleccionadas asociándolas al concepto de presupuesto elegido.

El mismo concepto seleccionado se aplicará inicialmente a todas las tasas incluidas en una misma operación de importación, salvo que durante el descubrimiento funcional el usuario indique otra regla.

No debe permitirse completar la importación sin haber seleccionado un concepto de presupuesto válido.

---

# Referencias del sistema existente

Puedes consultar las siguientes referencias para comprender el comportamiento actual:

## Referencia visual

`prompts/005-actualizar-importar-tasas/005-01.png`

## Referencia funcional existente

`Backoffice\Presentation\Form\Tasa\TasaFormFactory`

Existe en el formulario un campo relacionado con:

`conceptoPresupuesto`

Esta referencia puede utilizarse para comprender el vocabulario y las opciones existentes, pero no debe provocar que la especificación incluya detalles internos de implementación.

---