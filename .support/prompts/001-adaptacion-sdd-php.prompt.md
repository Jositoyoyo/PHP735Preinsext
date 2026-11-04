---
name: 001-adaptacion-sdd-php
description: Documenta retrospectivamente la adaptación de Spec-Driven Development al proyecto PHP legacy Preinsext
agent: speckit.specify
---

# Adaptar Spec-Driven Development a Preinsext

Crea la especificación para la iniciativa `001-adaptacion-sdd-php`.

## Instrucción principal

Sigue estrictamente:

- `.specify/memory/constitution.md`.
- El flujo `speckit.specify -> speckit.plan -> speckit.tasks ->
  speckit.implement`.
- La arquitectura y el stack legacy vigentes de Preinsext.
- La separación entre requisitos funcionales de `spec.md` y decisiones técnicas
  de `plan.md`.

Si existe un conflicto entre este prompt y la constitución, prevalece la
constitución.

## Tipo de iniciativa

Iniciativa retrospectiva de gobernanza y configuración de desarrollo.

La especificación debe documentar una adaptación ya realizada. No debe proponer
funcionalidad nueva ni iniciar otra implementación.

## Objetivo

Disponer de un entorno GitHub Copilot y Spec Kit coherente con Preinsext que
obligue a especificar, planificar y desglosar tareas antes de cambiar la
aplicación PHP.

El resultado debe proporcionar a desarrolladores, revisores y agentes de IA un
flujo único, repetible y verificable para realizar cambios seguros sobre el
sistema legacy.

## Problema que debe documentarse

La configuración SDD de referencia pertenecía a un ejemplo Realtor basado en
.NET y contenía reglas incompatibles con Preinsext.

La iniciativa debe describir cómo queda adaptado el entorno documental y de
asistencia al contexto real:

- PHP 7.3/7.4.
- Symfony 5.4.
- Oracle.
- Twig y JavaScript existente.
- PHPUnit y las herramientas de calidad disponibles.
- Arquitectura por capas de Preinsext.

## Actores

- **Desarrollador**: necesita un flujo repetible para ejecutar cambios seguros.
- **Revisor**: necesita trazabilidad desde el requisito hasta los archivos y las
  pruebas.
- **Agente de IA**: necesita límites técnicos, normativos y de autorización
  inequívocos.

## Alcance incluido

La especificación debe incluir:

1. Sustituir las referencias activas al ejemplo Realtor/.NET por el stack real
   de Preinsext.
2. Conservar los agentes y scripts upstream de Spec Kit.
3. Adaptar la constitución, las instrucciones y las plantillas al proyecto.
4. Incorporar ayuda especializada para PHP, Symfony, Oracle, Twig, JavaScript y
   PHPUnit.
5. Mantener un único sistema SDD activo bajo `.github`, `.specify` y `specs`.
6. Retirar `.github-old`, configuraciones antiguas o ejemplos funcionales ajenos
   que puedan competir con el sistema vigente.
7. Mantener la trazabilidad del estado de la iniciativa y de sus validaciones.

## Fuera de alcance

La especificación debe excluir expresamente:

- Cambios en el código funcional de la aplicación.
- Cambios de comportamiento del backoffice, la aplicación pública o la consola.
- Cambios funcionales o estructurales en la base de datos Oracle.
- Cambios de despliegue.
- Actualizaciones de PHP, Symfony o dependencias Composer.
- Reescrituras de agentes o scripts upstream sin una necesidad demostrada.

## Requisitos funcionales

La especificación debe recoger, como mínimo:

- **RF-001**: `.specify/memory/constitution.md` DEBE describir Preinsext y sus
  restricciones reales.
- **RF-002**: `.github/copilot-instructions.md` DEBE exigir el flujo SDD
  obligatorio.
- **RF-003**: las plantillas DEBEN usar el stack y las rutas reales del
  repositorio.
- **RF-004**: `.specify/feature.json` DEBE apuntar a una feature existente.
- **RF-005**: no DEBE quedar una configuración activa exclusiva de .NET.
- **RF-006**: los artefactos obligatorios de cada feature DEBEN ser `spec.md`,
  `plan.md` y `tasks.md`.
- **RF-007**: la ayuda especializada DEBE expresar las restricciones legacy de
  PHP, Symfony, Oracle, Twig, JavaScript y PHPUnit.

## Requisitos no funcionales

- Los documentos específicos de Preinsext DEBEN estar redactados en español.
- Los agentes y scripts upstream PUEDEN conservar su idioma original para
  facilitar su actualización.
- La adaptación NO DEBE modificar el código de la aplicación.
- La adaptación NO DEBE introducir una segunda estructura SDD paralela.
- Toda conclusión retrospectiva DEBE apoyarse en evidencia verificable del
  repositorio.

## Comportamiento esperado

### Gobernanza adaptada

La constitución debe describir el stack y la arquitectura de Preinsext para
evitar propuestas incompatibles con el sistema legacy.

### Flujo Spec Kit utilizable

Los comandos y artefactos canónicos de Spec Kit deben permanecer disponibles,
sin mantener dos sistemas de especificación paralelos.

### Ayuda especializada

Las instrucciones y ayudas del repositorio deben orientar las revisiones y
futuras implementaciones conforme a las restricciones reales del proyecto.

## Escenarios de aceptación mínimos

### Escenario 1. Gobernanza del proyecto

Dada la constitución activa, cuando un desarrollador o agente la consulta,
entonces identifica Preinsext, su stack legacy y el flujo SDD obligatorio.

### Escenario 2. Ausencia de reglas .NET activas

Dada la configuración adaptada, cuando se buscan referencias activas al ejemplo
Realtor/.NET, entonces solo aparecen en evidencias históricas o activos upstream
que deban conservarse.

### Escenario 3. Feature activa válida

Dada la configuración de Spec Kit, cuando se resuelve la feature activa,
entonces la ruta existe y contiene como mínimo `spec.md`, `plan.md` y
`tasks.md`.

### Escenario 4. Instrucciones especializadas

Dadas las instrucciones del repositorio, cuando se inspeccionan sus ámbitos y
reglas, entonces cubren el stack de Preinsext y contienen metadatos válidos.

### Escenario 5. Aplicación sin cambios

Dado el diff de la iniciativa, cuando se revisan los archivos modificados,
entonces no existen cambios funcionales en el código de aplicación, la base de
datos, el despliegue o las dependencias.

### Escenario 6. Sistema SDD único

Dada la estructura final, cuando se inspeccionan `.github`, `.specify` y
`specs`, entonces existe un único conjunto vigente de reglas, plantillas,
agentes y artefactos SDD.

## Criterios de éxito

- **CE-001**: existe un único sistema SDD vigente bajo `.github`, `.specify` y
  `specs`.
- **CE-002**: la estructura de la feature activa es válida y verificable.
- **CE-003**: las búsquedas de referencias ajenas no detectan reglas activas
  heredadas del ejemplo Realtor/.NET.
- **CE-004**: la constitución, las instrucciones y las plantillas describen el
  stack y el flujo de Preinsext.
- **CE-005**: la evidencia confirma que no se modificó el comportamiento de la
  aplicación ni sus dependencias.

## Evidencias que debe revisar `speckit.specify`

Antes de redactar la especificación:

1. Leer la constitución vigente.
2. Inspeccionar `.github`, `.specify` y `specs`.
3. Revisar la configuración de la feature activa.
4. Comprobar la existencia de los agentes y scripts upstream.
5. Buscar referencias activas a Realtor, .NET, C# y otros elementos del ejemplo
   sustituido.
6. Revisar el historial o el diff disponible de la iniciativa.
7. No modificar ni revertir cambios locales durante esta inspección.

Si una afirmación no puede verificarse mediante el repositorio o la información
proporcionada, debe registrarse como aclaración o limitación; está prohibido
inventar evidencia.

## Riesgos y supuestos

- Los agentes upstream deben mantenerse reconocibles para facilitar futuras
  actualizaciones.
- Los artefactos opcionales generados por Spec Kit pueden conservarse cuando
  aporten trazabilidad y no sustituyan `spec.md`, `plan.md` y `tasks.md`.
- La disponibilidad de historial Git puede variar entre entornos; si no está
  disponible, la validación debe limitarse a la evidencia observable del sistema
  de archivos y registrar esta limitación.

## Resultado esperado

Crear o actualizar exclusivamente:

- `specs/001-adaptacion-sdd-php/spec.md`

La especificación debe:

- Estar redactada en español.
- Declarar explícitamente su carácter retrospectivo.
- Describir el objetivo, el contexto, los actores, el alcance incluido y
  excluido, los requisitos, los escenarios de aceptación, los criterios de
  éxito, los riesgos, los supuestos y las dependencias.
- Separar los comportamientos esperados de las decisiones técnicas propias de
  `plan.md`.
- Mantener en Borrador cualquier aclaración material pendiente.
- Basar sus conclusiones en evidencia verificable.

No crear ni modificar:

- `plan.md`.
- `tasks.md`.
- Código de aplicación.
- Scripts SQL.
- Dependencias.
- Configuración de despliegue.

No iniciar `speckit.plan`, `speckit.tasks` ni `speckit.implement` durante esta
ejecución.
