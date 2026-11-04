<!-- SPECKIT START -->
For additional context about technologies to be used, project structure,
shell commands, and other important information, read the current plan
at specs/009-consultar-recibo-solicitud/plan.md
<!-- SPECKIT END -->

# Instrucciones globales de Preinsext

Este repositorio aplica Spec-Driven Development. La constitución ubicada en
`.specify/memory/constitution.md` prevalece sobre el resto de instrucciones.

## Flujo obligatorio

Las especificaciones aprobadas de `specs/` son la fuente de verdad. El flujo
mínimo es:

```text
speckit.specify -> speckit.plan -> speckit.tasks -> speckit.implement
```

Antes de modificar código:

1. Lee `spec.md`, `plan.md` y `tasks.md` de la feature activa.
2. Identifica una tarea pendiente y su alcance exacto.
3. Cambia únicamente los archivos trazados por esa tarea.
4. Ejecuta las comprobaciones aplicables.
5. Marca la tarea como `[X]` solo después de verificarla.

No crees archivos vacíos para saltar fases. Si falta un artefacto obligatorio,
detén la implementación e indica cuál debe generarse.

## Contexto técnico

- Aplicación legacy compatible con PHP 7.3/7.4.
- Componentes Symfony 5.4, Twig y JavaScript.
- Oracle 19c mediante repositorios.
- PHPUnit 8, PHPStan, PHP_CodeSniffer y parallel-lint.
- Entradas web `index.php` y `backoffice.php`; consola `console-app.php`.
- Código principal bajo `src/preinsext`, `src/backoffice` y `src/console`.
- Pruebas PHP bajo `src/tests`; pruebas JavaScript bajo `public/**/tests`.

## Reglas de cambio

- Conserva compatibilidad con la plataforma PHP declarada en `composer.json`.
- Prioriza cambios pequeños, reversibles y fáciles de revisar.
- No introduzcas dependencias sin una necesidad aprobada en la spec.
- No cambies contratos públicos, esquema Oracle ni comportamiento observable
  sin criterios de aceptación y tareas explícitas.
- No expongas secretos ni credenciales.
- No mezcles refactorización cosmética con cambios funcionales.
- Mantén controladores ligeros, negocio en casos de uso o servicios y acceso a
  datos dentro de infraestructura/repositorios.
- Mantén la lógica compleja fuera de Twig.
- Centraliza los textos visibles en los catálogos de traducción existentes.

## Idioma y documentación

Los documentos Markdown propios del proyecto deben escribirse en español. Se
permiten términos técnicos, comandos, nombres de clases, APIs y herramientas en
inglés cuando sean nombres propios o identificadores.

Los agentes y prompts upstream de Spec Kit pueden conservar su idioma original.
Las instrucciones, skills y prompts específicos de Preinsext deben estar en
español.

## Validación

La puerta ordinaria durante el desarrollo es:

```bash
composer lint:php
composer test:unit
```

Si cambia JavaScript, ejecuta además únicamente el test Jest focalizado
correspondiente. No ejecutes por defecto PHPStan, PHPCS, suites PHPUnit
completas, integración, funcionales, `composer check` ni `quality:check`, salvo
que la spec o el usuario lo exijan expresamente.

La puerta completa `quality:check` permanece obligatoria antes de promocionar
código a producción, conforme a la constitución.

Si el entorno local no dispone de dependencias, registra el bloqueo y el comando
exacto que debe ejecutarse dentro del contenedor del proyecto.
