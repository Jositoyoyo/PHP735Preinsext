<!--
Sync Impact Report
- Cambio de versión: 2.4.0 → 2.4.1 (PATCH: actualización de las rutas de los registros de gestión).
- Secciones actualizadas:
  - VIII. Registro obligatorio de cambios: los registros diarios pasan a
    `.control/changelog`.
  - Método de trabajo: actualizado el destino de los registros.
- Rutas canónicas de gestión:
  - `.control/changelog/YYYY-MM-DD.md`.
  - `.control/deployments/`.
  - `.control/quality/`.
- Se mantienen las rutas de migraciones `support/database/Migrations/` y
  despliegue `support/deploy/`.
-->

# Constitución del proyecto Preinsext

## Principios fundamentales

### I. La especificación es la fuente de verdad

Toda modificación funcional, corrección, refactorización, migración o cambio de
configuración DEBE estar descrito en una feature bajo `specs/`.

El núcleo obligatorio de cada feature es:

```text
specs/NNN-nombre/
├── spec.md
├── plan.md
└── tasks.md
```

Spec Kit PUEDE añadir `research.md`, `data-model.md`, `quickstart.md`,
`contracts/` y `checklists/` cuando aporten información verificable. Estos
artefactos complementan el núcleo y no lo sustituyen.

### II. Secuencia y trazabilidad obligatorias

El flujo mínimo es:

```text
speckit.specify -> speckit.plan -> speckit.tasks -> speckit.implement
```

`speckit.clarify`, `speckit.analyze` y `speckit.checklist` se usan cuando el
riesgo o la ambigüedad lo justifiquen.

No se puede ejecutar:

- `speckit.plan` sin `spec.md`;
- `speckit.tasks` sin `plan.md`;
- `speckit.implement` sin `tasks.md`.

Todo archivo modificado DEBE estar citado por una tarea concreta. Las tareas
solo se marcan `[X]` después de completar y verificar su resultado.

### III. Evolución segura de un sistema legacy

Preinsext es una aplicación existente. Se DEBE preservar su comportamiento salvo
que la spec apruebe expresamente un cambio. Las refactorizaciones serán pequeñas,
incrementales y compatibles con PHP 7.3/7.4 y Symfony 5.4.

No se DEBE:

- introducir sintaxis posterior a PHP 7.4;
- actualizar el framework o dependencias como efecto colateral;
- renombrar contratos públicos sin plan de compatibilidad;
- reescribir módulos completos cuando baste un cambio localizado;
- mezclar cambios funcionales y cosméticos no relacionados.

### IV. Arquitectura y dependencias

El código de cada proyecto reside en `app/{proyecto}` y mantiene las capas
existentes `Domain`, `Application`, `Infrastructure` y `Presentation`. Los
namespaces, el autoload y las rutas de configuración DEBEN corresponder a esta
estructura.

Los recursos accesibles directamente por HTTP de cada proyecto web residen
exclusivamente en `app/{proyecto}/wwwroot`. El código PHP de aplicación, las
plantillas y la configuración no se ubicarán en `wwwroot`. Las pruebas PHP
residen en `app/tests` y reflejan el proyecto y la capa que verifican. Scripts,
documentación y configuración DEBEN usar estas rutas canónicas.

- `Domain` no depende de Symfony, Oracle ni de la presentación.
- `Application` coordina casos de uso y define abstracciones necesarias.
- `Infrastructure` implementa persistencia, seguridad e integraciones.
- `Presentation` adapta HTTP, consola, formularios, Twig y sesión.
- Los controladores orquestan; no contienen reglas de negocio.
- Los repositorios encapsulan OCI/SQL; no contienen reglas de negocio.
- El código compartido solo se extrae cuando existe reutilización real.

### V. Persistencia Oracle segura

Las consultas DEBEN usar parámetros enlazados cuando reciban datos externos.
Está prohibido introducir concatenación insegura de SQL.

Las sentencias SQL existentes, sus contratos y su estilo se preservan salvo que
el alcance aprobado exija modificarlos. No se harán reescrituras, cambios de
formato, renombrados de alias o parámetros, ni sustituciones de vistas, tablas,
paquetes o procedimientos como mejoras colaterales.

El SQL nuevo o modificado DEBE seguir el patrón del adaptador y de los
repositorios Oracle actuales: sentencias encapsuladas en `Infrastructure`,
esquemas y objetos Oracle explícitos, parámetros con nombre y uso de la
abstracción `OracleDatabase`. Las consultas usan la secuencia establecida
`prepare`, `bindParam`, `execute` y el método de obtención apropiado; las
operaciones PL/SQL usan `callProcedure` y las estructuras existentes de
parámetros de entrada y salida. La capitalización, indentación, alias y
organización de una sentencia seguirán las del código vecino válido.

Todo cambio de esquema o paquete Oracle requiere:

- scripts versionados en
  `support/database/Migrations/<DD-MM-YYYY>/<feature>/`, donde la fecha
  corresponde a la creación de la migración y la carpeta de feature identifica
  inequívocamente su alcance;
- agrupación en la misma carpeta de los scripts de esquema, declaración y cuerpo
  de paquetes que formen parte del mismo cambio;
- script de reversión cuando el cambio sea reversible o una explicación
  explícita en `plan.md` cuando no pueda ofrecerse rollback automático;
- impacto, compatibilidad y reversibilidad descritos en `plan.md`;
- tarea de validación específica;
- revisión de índices, filtros, joins y funciones sobre columnas indexadas.

Los nombres y el orden de los scripts DEBEN permitir identificar su secuencia de
ejecución. Una migración existente no se reescribirá después de haber sido
aplicada; cualquier corrección posterior DEBE crearse en una nueva carpeta
fechada.

Los agentes PUEDEN realizar consultas Oracle estrictamente de solo lectura cuando
sean necesarias para analizar el sistema, verificar el esquema, comprender el
modelo de datos o completar una tarea aprobada.

Se consideran operaciones permitidas de solo lectura, entre otras:

- sentencias `SELECT`;
- consultas sobre vistas del diccionario Oracle y metadatos accesibles;
- inspección de tablas, vistas, columnas, índices, restricciones, secuencias,
  sinónimos y paquetes;
- uso de herramientas de descripción del esquema que no modifiquen datos ni
  estructura;
- reutilización de las conexiones Oracle ya configuradas por el proyecto.

Estas operaciones DEBEN cumplir todas las condiciones siguientes:

- limitarse a la información estrictamente necesaria;
- no ejecutar DDL;
- no ejecutar DML;
- no ejecutar bloques PL/SQL con efectos laterales;
- no ejecutar migraciones ni scripts SQL de mantenimiento;
- no mostrar ni registrar credenciales, cadenas de conexión o secretos;
- no exportar datos personales o información sensible fuera del contexto de la
  tarea.

Las consultas de solo lectura no requieren autorización humana adicional cuando
formen parte de una tarea aprobada.

Ningún agente ejecutará DDL, DML, bloques PL/SQL con efectos laterales,
migraciones, despliegues o cualquier otra operación que modifique datos,
estructura o configuración sin autorización humana explícita.

### VI. Calidad, pruebas y seguridad

Todo cambio debe aplicar las comprobaciones proporcionales a su riesgo:
parallel-lint, PHPUnit y pruebas JavaScript cuando corresponda.

Todo PHP y JavaScript nuevo o modificado DEBE respetar el estilo de código limpio
vigente en el proyecto y en el módulo afectado: nombres expresivos, funciones y
métodos con una responsabilidad clara, flujo legible, retornos tempranos cuando
aclaren el comportamiento, dependencias explícitas, reutilización sin
duplicación y separación entre presentación, aplicación, dominio e
infraestructura. También se conservarán las convenciones locales de formato,
llaves, organización de clases o módulos, eventos, selectores y manejo de
resultados.

El código vecino mantenido es la referencia para integrar un cambio, pero no se
copiarán defectos evidentes ni se ampliará deuda técnica. Ante convenciones
inconsistentes se elegirá la opción más clara y coherente con la mayoría del
módulo, documentando cualquier decisión relevante. Los features y módulos de
tasas y presupuestos NO son referencias válidas de estilo PHP, JavaScript o SQL,
ni pueden justificar la introducción de una convención nueva.

Una corrección de bug DEBE incluir una prueba de regresión cuando sea viable.
Se validarán entradas, escape de salida Twig, autorización, CSRF y manejo de
errores en los límites afectados. Nunca se modificarán ni publicarán secretos.

### VII. Idioma y documentación

Los documentos Markdown propios del proyecto se redactan en español. Se
permiten nombres técnicos, comandos e identificadores en su grafía original.
Las decisiones, supuestos, riesgos y limitaciones deben quedar explícitos.
Los agentes y prompts upstream distribuidos por Spec Kit pueden conservar su
idioma original para facilitar actualizaciones sin divergencias locales.

### VIII. Registro obligatorio de cambios

Toda implementación de una feature y todo cambio material realizado mediante un
prompt directo DEBE quedar registrado antes de dar el trabajo por finalizado.

Los registros residen exclusivamente en `.control/changelog`. Cada archivo DEBE
denominarse `YYYY-MM-DD.md` según su fecha de creación. Para un cambio material:

- si existe el archivo correspondiente a la fecha de trabajo, el registro se
  añade a ese archivo;
- si no existe, se crea `.control/changelog/YYYY-MM-DD.md`;
- no se añade un cambio nuevo a un archivo de una fecha anterior;
- la fecha indicada dentro del registro DEBE coincidir con la del nombre del
  archivo;
- los cambios relacionados de una misma fecha se agrupan sin duplicar entradas.

Cada registro DEBE indicar, como mínimo:

- la fecha del cambio;
- su origen, mediante la ruta de la spec o la indicación `Prompt directo`;
- una descripción breve orientada al usuario o al mantenimiento;
- el tipo de cambio, usando `Añadido`, `Cambiado`, `Corregido` o `Eliminado`;
- las validaciones ejecutadas y cualquier limitación conocida.

Los cambios relacionados se agrupan bajo una misma entrada y no se registrarán
acciones que no modifiquen el proyecto, como consultas, análisis o inspecciones
de solo lectura.

## IX. Calidad, Alcance y Verificabilidad de las Especificaciones

Toda iniciativa DEBE contar con un `spec.md` que describa de manera suficiente, clara y verificable el comportamiento funcional esperado.

El `spec.md` DEBE concentrarse en definir qué necesita hacer el sistema, qué problema resuelve, quién se beneficia y cómo se comprobará que la iniciativa funciona correctamente.

### Contenido funcional obligatorio

Toda especificación DEBE incluir, cuando aplique:

* El contexto o problema actual.
* El objetivo de la iniciativa.
* Los usuarios, actores o sistemas involucrados.
* Los flujos principales de usuario.
* Los requisitos funcionales.
* Las reglas de negocio.
* Las validaciones funcionales.
* Los escenarios de aceptación.
* Los casos límite relevantes.
* El alcance incluido.
* Los elementos fuera de alcance.
* Los criterios objetivos de éxito.
* Las dependencias y supuestos funcionales conocidos.

Una sección PUEDE omitirse únicamente cuando no sea aplicable a la iniciativa. No se deben crear secciones con contenido artificial solo para completar una plantilla.

### Separación entre especificación e implementación

El `spec.md` DEBE describir comportamientos, resultados y restricciones observables, sin convertir la especificación en un documento de diseño técnico.

Salvo que formen parte explícita de un contrato funcional externo, el `spec.md` NO DEBE definir:

* Clases, interfaces, métodos o namespaces.
* Frameworks, librerías o paquetes.
* Patrones de arquitectura o diseño.
* Endpoints, rutas HTTP o métodos HTTP concretos.
* Tablas, columnas, migraciones o esquemas de base de datos.
* Componentes internos de frontend.
* Estructuras de carpetas o nombres de archivos de implementación.
* Estrategias de persistencia.
* Configuraciones específicas de infraestructura.
* Fragmentos de código como solución propuesta.

Las decisiones técnicas y de implementación DEBEN documentarse posteriormente en `plan.md`.

Las restricciones globales ya definidas por esta constitución, incluido el stack tecnológico obligatorio, se consideran heredadas y NO DEBEN repetirse innecesariamente en cada `spec.md`.

### Requisitos observables y verificables

Todo requisito funcional DEBE expresar un comportamiento que pueda comprobarse mediante revisión, prueba automatizada o validación manual.

Se DEBEN evitar requisitos ambiguos o subjetivos como:

* El sistema debe ser rápido.
* La interfaz debe ser moderna.
* La experiencia debe ser intuitiva.
* La solución debe ser escalable.
* El proceso debe ser sencillo.

Cuando una característica de calidad sea necesaria, DEBE expresarse mediante una condición verificable, un límite medible o un resultado observable.

Cada requisito DEBE permitir determinar objetivamente si fue cumplido o no.

### Escenarios de aceptación

Los escenarios de aceptación DEBEN describirse utilizando una estructura equivalente a:

* Dado un estado inicial.
* Cuando un usuario, actor o sistema realiza una acción.
* Entonces ocurre un resultado observable.

Cada iniciativa DEBE cubrir como mínimo, cuando sean aplicables:

1. El flujo principal exitoso.
2. Las validaciones funcionales relevantes.
3. Los recursos inexistentes o estados inválidos.
4. Los errores funcionales esperados.
5. Los casos límite con impacto en el usuario o el negocio.

No se deben agregar escenarios que describan detalles internos de implementación sin relevancia funcional.

### Manejo de ambigüedades

Está prohibido inventar requisitos, reglas de negocio, datos, actores, restricciones o comportamientos que no estén respaldados por:

1. El input proporcionado por el humano.
2. Una decisión respondida durante el modo interactivo.
3. Una especificación vigente y aprobada.
4. Esta constitución.
5. Evidencia verificable del repositorio, únicamente cuando se trate de una iniciativa retrospectiva regulada por el Principio VIII.

Cuando falte una decisión funcional material, `speckit.specify` DEBE solicitarla mediante el Modo Interactivo de Preguntas.

Si la decisión no puede resolverse durante la generación inicial, se DEBE registrar temporalmente utilizando el formato:

`[NEEDS CLARIFICATION: pregunta concreta que debe resolverse]`

La pregunta DEBE indicar exactamente qué decisión falta y por qué afecta el comportamiento esperado.

Una especificación NO PUEDE pasar al estado Aprobada mientras contenga una aclaración pendiente que afecte:

* El objetivo.
* El alcance.
* Las reglas de negocio.
* Los datos requeridos.
* El flujo principal.
* Los escenarios de aceptación.
* Los criterios de éxito.

Las aclaraciones sin impacto material PUEDEN documentarse como supuestos explícitos, siempre que no contradigan el input, otra spec aprobada o esta constitución.

### Control de alcance

Toda especificación DEBE identificar explícitamente:

* Qué comportamiento está incluido.
* Qué comportamiento está fuera de alcance.
* Qué capacidades se reservan para iniciativas futuras.

Está prohibido incorporar funcionalidades adicionales por conveniencia técnica, interpretación del agente o anticipación de necesidades futuras.

Un requisito adicional solo PUEDE incorporarse cuando:

* Sea indispensable para completar el flujo solicitado.
* Derive directamente de una regla de negocio confirmada.
* Sea requerido por una spec aprobada.
* Sea aceptado explícitamente por el humano durante el modo interactivo.

Las oportunidades de mejora que no pertenezcan al alcance actual DEBEN registrarse como recomendaciones futuras y no como requisitos obligatorios.

### Criterios de éxito

Los criterios de éxito DEBEN describir las condiciones objetivas que permitirán considerar completada la iniciativa.

Un criterio de éxito NO DEBE limitarse a indicar que:

* El código fue escrito.
* El endpoint fue creado.
* El componente fue implementado.
* La tarea fue cerrada.
* La aplicación compila.

Los criterios DEBEN reflejar resultados funcionales o evidencia verificable de que el comportamiento solicitado está disponible y funciona correctamente.

Para iniciativas retrospectivas, los criterios de éxito DEBEN alinearse también con las reglas de evidencia establecidas en el Principio VIII.

### Revisión previa a la aprobación

Antes de cambiar una especificación de Borrador a Aprobada, el agente DEBE verificar que:

* El problema y el objetivo estén claramente definidos.
* Los requisitos sean observables y verificables.
* Las reglas de negocio estén respaldadas por información confirmada.
* Los escenarios de aceptación cubran los comportamientos principales.
* El alcance y los elementos fuera de alcance estén identificados.
* No existan contradicciones con esta constitución.
* No existan contradicciones no resueltas con specs aprobadas.
* No existan aclaraciones materiales pendientes.
* No se hayan introducido decisiones técnicas que correspondan a `plan.md`.

Si alguna condición no se cumple, la especificación DEBE permanecer en estado Borrador y el agente DEBE reportar el motivo concreto.

## X. Operación centralizada con Deployer

`deploy.php` es el punto de entrada operativo del proyecto. La configuración y
las tareas reutilizables de despliegue, promoción, rollback, Git, diagnóstico,
pruebas y calidad residen en `support/deploy`.

Deployer es la fuente canónica para estas automatizaciones:

- `deploy:*` valida, prepara y ejecuta despliegues y promociones;
- `rollback:*` restaura las copias de seguridad previstas por el flujo;
- `git:*` comprueba ramas, limpieza del repositorio, tags y promoción;
- `quality:*` ejecuta PHPUnit, parallel-lint, PHPStan y PHP_CodeSniffer;
- `utils:*` obtiene la información necesaria del servidor y del entorno.

No se duplicarán estos flujos en scripts alternativos. Cualquier integración,
agente o automatización externa DEBE invocar las tareas públicas de Deployer o
justificar en `plan.md` por qué necesita un mecanismo distinto.

Las tareas de calidad y pruebas DEBEN usar las rutas canónicas bajo `app/` y
mantener separados los conjuntos unitarios, de integración y funcionales.
`quality:check` DEBE representar la puerta completa de calidad del proyecto y
ejecutarse antes de promocionar código a producción.

Todo flujo de despliegue DEBE:

1. comprobar la rama y que el repositorio esté limpio;
2. solicitar confirmación humana para el entorno objetivo;
3. validar herramientas remotas y la seguridad de la ruta de destino;
4. preservar una copia recuperable antes de sustituir código en producción;
5. instalar dependencias con las opciones aprobadas;
6. preparar los directorios y permisos de ejecución necesarios;
7. mostrar un resumen con versión, rama, entorno y fecha;
8. disponer de un rollback verificable.

Está prohibido ejecutar despliegues, promociones, rollback o tareas Git
destructivas sin autorización humana explícita. Los comandos internos sensibles
que el flujo marque como no invocables directamente solo PUEDEN ejecutarse como
parte de una tarea compuesta autorizada.

Todo cambio en `deploy.php` o `support/deploy` DEBE incluir validación de sintaxis
PHP, revisión del grafo de tareas afectado y una comprobación no destructiva
proporcional. Las credenciales, hosts y secretos no se documentarán en specs,
logs ni salidas de validación.

## Modo Interactivo de Preguntas

Durante `speckit.specify`, las preguntas DEBEN limitarse a decisiones que afecten el problema, el objetivo, los actores, el alcance, las reglas de negocio, las validaciones, los comportamientos observables, los escenarios de aceptación o los criterios de éxito.

Está prohibido utilizar `speckit.specify` para preguntar por frameworks, librerías, patrones de arquitectura, clases, endpoints, tablas, carpetas u otras decisiones de implementación que correspondan a `speckit.plan`.

El agente NO DEBE preguntar por decisiones que ya estén resueltas explícitamente en esta constitución, en el input del humano o en una spec aprobada aplicable.

Cuando una respuesta ya pueda deducirse inequívocamente de una fuente normativa, el agente DEBE utilizarla y registrar la fuente correspondiente, en lugar de volver a preguntarla.

Toda pregunta DEBE redactarse e imprimirse de forma visible, completa, clara, directa y entendible por el humano antes de mostrar cualquier opción, recomendación o control interactivo. El usuario nunca DEBE tener que deducir el enunciado a partir de las respuestas disponibles.

Cuando un comando opera en modo interactivo, DEBE seguir este protocolo sin excepción.

### Visibilidad obligatoria del enunciado

Antes de presentar opciones o solicitar una respuesta, el agente DEBE imprimir de forma visible y completa el enunciado de la pregunta.

Cada interacción DEBE mostrar, en este orden:

1. El número y el tema de la pregunta.
2. El enunciado completo de la pregunta.
3. La explicación de por qué la decisión es importante.
4. Las opciones disponibles, cuando corresponda.
5. Las instrucciones para responder.

Está prohibido mostrar únicamente:

* Las opciones disponibles.
* La opción recomendada.
* Una tabla de alternativas sin el enunciado.
* Un selector, widget o control interactivo sin texto visible que explique la pregunta.
* Recomendaciones sin indicar claramente qué decisión debe tomar el usuario.

El enunciado DEBE aparecer como texto legible en la salida principal del agente. No es suficiente incluirlo únicamente en:

* Metadatos internos.
* Parámetros de una herramienta.
* Texto oculto.
* El título de un componente interactivo.
* Un placeholder.
* Una descripción que solo aparece al colocar el cursor.
* Una interfaz que pueda no renderizarse en todos los clientes.

Las opciones A, B, C y D NO DEBEN mostrarse hasta que el enunciado completo de la pregunta haya sido impreso.

#### Formato visible obligatorio

Toda pregunta con opciones DEBE renderizarse de forma equivalente al siguiente formato:

**Pregunta [N de TOTAL] — [tema corto]**

**Pregunta:**
[Enunciado completo, claro y concreto de la decisión que debe tomar el usuario]

**Por qué importa:**
[Explicación breve del impacto de esta decisión]

**Opciones:**

A) [opción concreta]
B) [opción concreta] — Recomendada
C) [opción concreta]
D) Otro — escribe tu respuesta

**Cómo responder:**
Responde con A, B, C o D, o escribe directamente tu decisión.

La palabra **“Pregunta:”** y el enunciado correspondiente DEBEN aparecer siempre, aunque el título `Pregunta [N de TOTAL]` ya proporcione contexto.

#### Uso de controles o componentes interactivos

Cuando el agente utilice un widget, selector, formulario, herramienta interactiva o componente visual para presentar las opciones, también DEBE imprimir el enunciado completo como texto visible antes del componente.

El control interactivo PUEDE complementar la pregunta, pero NO PUEDE reemplazar su enunciado.

Cuando el entorno no garantice que el componente interactivo será visible, el agente DEBE utilizar Markdown o texto plano como mecanismo principal y considerar el componente interactivo únicamente como apoyo opcional.

#### Verificación antes de esperar respuesta

Antes de detenerse para esperar la respuesta del usuario, el agente DEBE comprobar que la salida visible contiene:

* El identificador de la pregunta.
* La palabra `Pregunta:`.
* El enunciado completo.
* La explicación `Por qué importa:`.
* Todas las opciones disponibles.
* La instrucción para responder.

Si alguno de estos elementos no fue mostrado, quedó truncado o no pudo renderizarse, el agente NO DEBE esperar la respuesta.

En ese caso, DEBE volver a imprimir inmediatamente la pregunta completa utilizando Markdown o texto plano.

#### Prohibición de preguntas implícitas

Está prohibido obligar al usuario a deducir la pregunta a partir de las opciones.

Ejemplo prohibido:

A) 768px
B) 1024px — Recomendado
C) 1280px
D) Otro

Ejemplo obligatorio:

**Pregunta 2 de 4 — Ancho para tablet**

**Pregunta:**
¿A partir de qué ancho debe activarse el diseño para tablet?

**Por qué importa:**
Esta decisión determina cuándo cambia la distribución de los componentes.

**Opciones:**

A) 768px
B) 1024px — Recomendada
C) 1280px
D) Otro — escribe tu respuesta

**Cómo responder:**
Responde con A, B, C o D, o escribe directamente el ancho deseado.

### Formato de pregunta con opciones

**Pregunta [N de TOTAL] — [tema corto]**

**Pregunta:**
[Enunciado completo, claro, concreto y entendible de la pregunta]

**Por qué importa:**
[Una línea que explique el impacto funcional de la decisión]

**Opciones:**

A) [opción concreta con valor específico]
B) [opción concreta con valor específico] — Recomendada
C) [opción concreta con valor específico]
D) Otro — escribe tu respuesta

**Cómo responder:**
Responde con A, B, C o D, o escribe directamente tu decisión.

El enunciado completo DEBE estar presente y visible antes de las opciones. El título, las opciones y la recomendación NO sustituyen el enunciado de la pregunta.

### Formato de pregunta Sí/No

**Pregunta [N de TOTAL] — [tema corto]**

**Pregunta:**
[Enunciado completo, claro y entendible de la pregunta]

**Por qué importa:**
[Una línea que explique el impacto funcional de la decisión]

**Opciones:**

S) Sí — Recomendado
N) No

**Cómo responder:**
Responde S o N.

El enunciado completo DEBE estar presente y visible antes de las opciones. Las opciones `S` y `N` nunca DEBEN mostrarse de manera aislada.

## Ciclo de estado

Estados canónicos:

- **Borrador**
- **Aprobada**
- **En implementación**
- **Implementada**

Transiciones permitidas:

```text
Borrador -> Aprobada -> En implementación -> Implementada
```

No se puede marcar una feature como Implementada si queda alguna tarea pendiente
o si `tasks.md` no contiene evidencia de las validaciones ejecutadas y sus
resultados. Los cambios de estado registrarán fecha, origen, destino y motivo.

## Método de trabajo

Antes de implementar:

1. Leer la constitución y la feature activa.
2. Confirmar que `spec.md`, `plan.md` y `tasks.md` existen.
3. Seleccionar una tarea pendiente.
4. Implementar solo su alcance.
5. Verificar con las herramientas indicadas en el plan.
6. Registrar evidencia y marcar la tarea.
7. Documentar el resultado y sus validaciones en el archivo diario
   `.control/changelog/YYYY-MM-DD.md`.

Ante una divergencia entre esta constitución y scripts upstream de Spec Kit, el
agente se detendrá, describirá el conflicto y solicitará una decisión humana. No
parcheará silenciosamente scripts upstream.

## Gobierno

Esta constitución prevalece sobre instrucciones particulares. Las enmiendas
usan versión semántica:

- **MAJOR**: eliminación o redefinición incompatible de principios.
- **MINOR**: principio o sección normativa nueva.
- **PATCH**: aclaración sin cambio de significado.

**Versión**: 2.4.1 | **Ratificada**: 2026-07-24 | **Última enmienda**: 2026-10-29
