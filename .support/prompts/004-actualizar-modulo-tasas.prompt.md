---
name: 004-actualizar-modulo-tasas
agent: agent
---
Sigue exactamente el proceso, las reglas y el flujo interactivo definidos en:

.github\prompts\speckit-specify-prompt-interactive.prompt.md

Utiliza ese prompt como procedimiento principal para generar la nueva especificación.

La solicitud que debes procesar mediante ese flujo es la siguiente:

Quiero actualizar el modulo tasas de la aplicacion backoffice. El nombre de la spec sera 004-actualizar-modulo-tasas.prompt

las columnas aceCodigo, tipoTasaCodigo, tipoImporteCodigo, alojamientoTipo y numSemanas se van a eliminar del todo el aplicativo y tambien las columnas de la base de datos.

Hay que escanear todos los controladores, casos de uso, persistencia, vistas etc donde sea necesario modifcar tambien estas cololumnas.

No añadas logica nueva al no ser que sea estrictamente necesaria

La especificación debe enfocarse en el comportamiento esperado y en los criterios de aceptación, sin definir todavía detalles internos de implementación.