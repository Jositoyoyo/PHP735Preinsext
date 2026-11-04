# Descripción de las carpetas del proyecto

Este documento resume la finalidad de las carpetas del repositorio `preinsext`. El proyecto contiene el portal público de preinscripción, un backoffice administrativo, una aplicación de consola y sus pruebas.

> Alcance: se describen las carpetas mantenidas por el proyecto. Las carpetas generadas, como `node_modules`, y la estructura interna de `.git` se agrupan porque pertenecen a herramientas externas.

## Carpetas de la raíz

| Carpeta | Descripción |
|---|---|
| `.git/` | Metadatos internos del repositorio Git: historial, referencias, objetos y configuración local. No contiene código de la aplicación. |
| `.github/` | Configuración y recursos de asistencia al desarrollo usados desde GitHub y herramientas compatibles. |
| `.support/` | Registros internos, despliegues, calidad, base de datos y recursos auxiliares. |
| `.proyecto/` | Documentación interna del proyecto: arquitectura, procedimientos, diagramas, comandos y guías de trabajo. |
| `.specify/` | Configuración y recursos del flujo Spec-Driven Development (SDD): plantillas, scripts, memoria y automatizaciones. |
| `.vscode/` | Configuración compartida del editor Visual Studio Code. |
| `src/` | Código de la aplicación, dependencias Composer, configuración y archivos de entrada. |
| `.specs/` | Especificaciones funcionales y técnicas de los cambios desarrollados mediante SDD. |

## `.support/`

| Carpeta | Descripción |
|---|---|
| `.support/changelog/` | Registro diario de cambios del proyecto. |
| `.support/deployments/` | Historial de despliegues por entorno. |
| `.support/quality/` | Resultados diarios de las tareas de calidad. |

## `.github/`

| Carpeta | Descripción |
|---|---|
| `.github/agents/` | Definiciones de agentes especializados para tareas de desarrollo. |
| `.github/instructions/` | Instrucciones que guían el análisis y la modificación del repositorio. |
| `.github/prompts/` | Prompts reutilizables para operaciones frecuentes. |
| `.github/skills/` | Capacidades especializadas disponibles para los asistentes del proyecto. |
| `.github/skills/deploy-development/` | Procedimiento especializado para despliegues en desarrollo. |
| `.github/skills/oracle-review/` | Reglas para revisar código y cambios relacionados con Oracle. |
| `.github/skills/phpunit-tests/` | Guía para crear y ejecutar pruebas PHPUnit. |
| `.github/skills/spec-driven-workflow/` | Flujo de trabajo basado en especificaciones. |
| `.github/skills/symfony-legacy-review/` | Criterios para revisar la aplicación legacy Symfony. |
| `.github/skills/twig-i18n/` | Convenciones para vistas Twig e internacionalización. |

## `.specify/`

| Carpeta | Descripción |
|---|---|
| `.specify/bugs/` | Registro estructurado de errores investigados o pendientes. |
| `.specify/bugs/property-update-render-error/` | Información del error de renderizado al actualizar una propiedad. |
| `.specify/extensions/` | Extensiones del sistema de especificaciones. |
| `.specify/extensions/agent-context/` | Extensión encargada de preparar contexto para agentes. |
| `.specify/extensions/agent-context/commands/` | Definiciones de comandos de la extensión de contexto. |
| `.specify/extensions/agent-context/scripts/` | Scripts auxiliares de esa extensión. |
| `.specify/extensions/agent-context/scripts/bash/` | Versiones de los scripts para Bash. |
| `.specify/extensions/agent-context/scripts/powershell/` | Versiones de los scripts para PowerShell. |
| `.specify/integrations/` | Puntos de integración con otras herramientas. |
| `.specify/memory/` | Contexto persistente y principios usados durante el desarrollo por especificaciones. |
| `.specify/scripts/` | Automatizaciones generales del flujo SDD. |
| `.specify/scripts/powershell/` | Automatizaciones preparadas para PowerShell. |
| `.specify/templates/` | Plantillas para crear especificaciones, planes y tareas. |
| `.specify/workflows/` | Definiciones de los flujos de trabajo disponibles. |
| `.specify/workflows/speckit/` | Flujo específico de Spec Kit usado por el repositorio. |

## `src/app/`: aplicaciones y código fuente

| Carpeta | Descripción |
|---|---|
| `src/app/backoffice/` | Aplicación web privada para administrar solicitudes, periodos, cursos, tasas, presupuestos y usuarios. |
| `src/app/console/` | Aplicación de línea de comandos para ejecutar procesos administrativos y tareas auxiliares. |
| `src/app/preinsext/` | Aplicación web pública en la que el usuario realiza y consulta su preinscripción. |
| `src/app/tests/` | Pruebas automatizadas de los tres módulos y de componentes compartidos. |

### Estructura común de `backoffice` y `preinsext`

Ambas aplicaciones web siguen una separación por capas similar a Clean Architecture.

| Carpeta | Descripción |
|---|---|
| `Application/` | Orquesta la lógica de aplicación y los casos de uso. |
| `Application/Abstractions/` | Contratos que la aplicación necesita para documentos, correo, persistencia, seguridad u otros servicios. |
| `Application/ReadModel/` | Modelos de datos optimizados para consultas y presentación. |
| `Application/Service/` | Servicios que coordinan procesos de aplicación. |
| `Application/UseCase/` | Casos de uso agrupados por área funcional y acción, como crear, consultar, actualizar, listar o eliminar. |
| `Domain/` | Núcleo de negocio independiente de la interfaz y de la infraestructura. |
| `Domain/Entity/` | Entidades que representan conceptos y reglas del negocio. |
| `Domain/Exception/` | Excepciones propias del dominio; actualmente aparece en el backoffice. |
| `Domain/Repository/` | Interfaces de repositorio definidas por el dominio. |
| `Domain/ValueObject/` | Objetos de valor del dominio; actualmente aparece en el backoffice. |
| `Infrastructure/` | Implementaciones técnicas de los contratos definidos por las capas internas. |
| `Infrastructure/Persistence/` | Acceso y adaptación de los datos persistidos. |
| `Infrastructure/Persistence/Mapper/` | Conversión entre registros de base de datos, entidades y modelos de aplicación. |
| `Infrastructure/Persistence/Oracle/` | Implementaciones específicas para Oracle. |
| `Infrastructure/Persistence/Oracle/Database/` | Conexión y utilidades de acceso a la base de datos Oracle. |
| `Infrastructure/Persistence/Oracle/Repository/` | Implementaciones Oracle de los repositorios, agrupadas por entidad o área funcional. |
| `Infrastructure/Persistence/Oracle/Transaction/` | Gestión de transacciones Oracle; presente en el backoffice. |
| `Presentation/` | Capa de entrada y salida web: peticiones, formularios, sesiones y renderizado. |
| `Presentation/Abstractions/` | Contratos propios de la capa de presentación. |
| `Presentation/Bootstrap/` | Arranque de la aplicación y construcción del contenedor de servicios. |
| `Presentation/Bootstrap/Services/` | Registro de servicios de presentación; presente en el backoffice. |
| `Presentation/Config/` | Configuración específica de la interfaz web. |
| `Presentation/Controller/` | Controladores HTTP, normalmente agrupados por funcionalidad. |
| `Presentation/EventListener/` | Oyentes que reaccionan a eventos de la aplicación o del framework. |
| `Presentation/EventSubscriber/` | Suscriptores que atienden varios eventos del framework. |
| `Presentation/Form/` | Formularios Symfony organizados por área funcional. |
| `Presentation/Pdf/` | Componentes para generar documentos PDF; presente en el portal público. |
| `Presentation/Routes/` | Definición de rutas y asociación con controladores. |
| `Presentation/Session/` | Gestión y abstracciones del estado de sesión. |
| `Presentation/Translations/` | Catálogos y recursos de traducción. |
| `Presentation/TwigExtensions/` | Funciones y filtros personalizados para Twig. |
| `Presentation/Views/` | Plantillas Twig de páginas, componentes, temas y errores. |
| `Presentation/Wizard/` | Control del flujo multipaso de la preinscripción; presente en el portal público. |
| `wwwroot/` | Recursos públicos servidos al navegador. |
| `wwwroot/css/` | Hojas de estilo. |
| `wwwroot/documents/` | Documentos públicos o descargables; presente en el portal público. |
| `wwwroot/img/` | Imágenes de la interfaz. |
| `wwwroot/js/` | JavaScript del navegador, con módulos adicionales agrupados por página. |
| `wwwroot/tests/` | Pruebas del código JavaScript del módulo. |
| `wwwroot/tests/tests/` | Casos de prueba JavaScript. |
| `wwwroot/tests/node_modules/` y `wwwroot/node_modules/` | Dependencias JavaScript instaladas automáticamente; no deben editarse manualmente. |

Las subcarpetas funcionales que aparecen dentro de `UseCase`, `Controller`, `Form`, `Views` y `Repository` separan áreas de negocio. En el backoffice incluyen, entre otras, `Administrador`, `Curso`, `Panel`, `Periodo`, `Presupuesto`, `Security`, `Solicitud`, `Tasa` y `TipoCurso`. En el portal público incluyen el acceso, la solicitud, las referencias, el periodo académico, la documentación y la página de inicio. Las carpetas de acciones (`Create`, `Get`, `Listing`, `Update`, etc.) contienen una operación concreta de esa área.

### `src/app/console/`

| Carpeta | Descripción |
|---|---|
| `src/app/console/Backoffice/` | Comandos relacionados con procesos del backoffice. |
| `src/app/console/Common/` | Código reutilizable por los distintos comandos. |
| `src/app/console/Infrastructure/` | Implementaciones técnicas requeridas por la consola. |
| `src/app/console/Infrastructure/FileSystem/` | Operaciones de lectura, escritura y gestión de archivos. |
| `src/app/console/Preinsext/` | Comandos relacionados con el portal de preinscripción. |
| `src/app/console/Presentation/` | Entrada de la aplicación de consola y presentación de resultados. |
| `src/app/console/Presentation/Bootstrap/` | Inicialización y registro de servicios de consola. |
| `src/app/console/Presentation/Config/` | Configuración de los comandos. |
| `src/app/console/Presentation/Translations/` | Mensajes traducibles mostrados por la consola. |
| `src/app/console/Presentation/Views/` | Plantillas o formatos de salida de los comandos. |

### `src/app/tests/`

| Carpeta | Descripción |
|---|---|
| `src/app/tests/Backoffice/` | Pruebas del backoffice. |
| `src/app/tests/Console/` | Pruebas de la aplicación de consola. |
| `src/app/tests/Preinsext/` | Pruebas del portal público. |
| `src/app/tests/Shared/` | Pruebas de utilidades y componentes compartidos. |
| `Unit/` | Pruebas unitarias de clases aisladas. Replican las capas y áreas del código probado. |
| `Integration/` | Pruebas de colaboración entre componentes, configuración, persistencia y repositorios. |
| `Functional/` | Pruebas de comportamiento completo desde la capa de presentación, principalmente controladores. |

## `.specs/`

Cada carpeta numerada representa una iniciativa o cambio y conserva sus requisitos, diseño, plan y tareas.

| Carpeta | Descripción |
|---|---|
| `.specs/001-adaptacion-sdd-php/` | Adaptación inicial del repositorio PHP al flujo SDD. |
| `.specs/002-presupuesto-lineas-tasas/` | Especificación de líneas y tasas de presupuestos. |
| `.specs/003-presupuesto-modelo-persistencia/` | Especificación del modelo de persistencia de presupuestos. |
| `.specs/004-actualizar-modulo-tasas/` | Actualización del módulo de tasas. |
| `.specs/005-actualizar-importar-tasas/` | Actualización del proceso de importación de tasas. |
| `contracts/` | Contratos técnicos o de interfaz asociados a una especificación. |
| `checklists/` | Listas de comprobación para validar que la especificación está completa. |

## `.support/`

| Carpeta | Descripción |
|---|---|
| `.support/database/` | Recursos de base de datos utilizados para mantenimiento y evolución. |
| `.support/database/Migrations/` | Scripts de migración organizados por fecha. |
| `.support/database/Migrations/<fecha>/` | Cambios SQL de una entrega concreta; las subcarpetas internas agrupan el módulo afectado, como `tasas`, `presupuestos` o `pkg_preinsext`. |
| `.support/deploy/` | Archivos de apoyo para preparar y ejecutar despliegues. |
| `.support/prompts/` | Prompts conservados para cambios o tareas específicas. |
| `.support/prompts/005-actualizar-importar-tasas/` | Prompts relacionados con la mejora de la importación de tasas. |
| `.support/scripts/` | Scripts auxiliares de operación, desarrollo o mantenimiento. |
| `.support/templates/` | Plantillas reutilizables para tareas de soporte. |

## Criterio rápido para localizar código

- Si cambia una regla de negocio, se revisa primero `Domain/` y después `Application/`.
- Si cambia una operación de usuario, se busca en `Application/UseCase/`.
- Si cambia una página, formulario o ruta, se busca en `Presentation/`.
- Si cambia el acceso a Oracle, se busca en `Infrastructure/Persistence/Oracle/`.
- Si cambia CSS, JavaScript, imágenes o documentos públicos, se busca en `wwwroot/`.
- Si se añade una prueba, debe ubicarse en `src/app/tests/` dentro del módulo y tipo de prueba correspondientes.
- Si el cambio nace de una especificación, su documentación se encuentra en `.specs/` y sus recursos operativos pueden estar en `.support/`.
