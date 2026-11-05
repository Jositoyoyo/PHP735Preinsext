# Preinsext

Preinsext es la aplicación de la UIMP para gestionar preinscripciones en cursos de lengua. El repositorio reúne tres componentes: el portal público para solicitantes, el backoffice para personal autorizado y la consola para tareas de aplicación. Registrar una preinscripción no confirma la admisión ni la matrícula; la disponibilidad y las condiciones dependen de cada convocatoria.

Este directorio (`src/`) es la raíz Composer de la aplicación. La documentación general, las especificaciones y los recursos de soporte están en la raíz del repositorio, fuera de `src/`.

## Componentes

- **Portal público** (`app/preinsext`): permite iniciar o continuar solicitudes y consultar información mediante la referencia asignada.
- **Backoffice** (`app/backoffice`): gestiona periodos, cursos, solicitudes y procesos administrativos relacionados.
- **Consola** (`app/console`): ofrece comandos para tareas de aplicación sin interfaz web.
- **Pruebas** (`app/tests`): contiene suites de Backoffice, Preinsext, consola y componentes compartidos.

Los puntos de entrada web son `index.php` para el portal y `backoffice.php` para el backoffice. `console-app.php` es el punto de entrada de consola. La forma de ejecutar las aplicaciones web depende de la configuración del servidor del entorno.

## Requisitos y dependencias

- PHP compatible con `^7.3`; Composer fija PHP `7.3.10` como plataforma al resolver dependencias.
- Symfony 5.4 y las demás dependencias declaradas en `composer.json`.
- El paquete compartido `base/application`, declarado mediante un repositorio Composer local de tipo `path`.
- Oracle y los servicios externos configurados por entorno cuando los flujos o pruebas los requieran.

Consulta `composer.json` antes de cambiar versiones. No guardes credenciales ni archivos de entorno con secretos en el repositorio.

## Clonar los repositorios

La URL SSH del repositorio de Preinsext es:

```text
root@192.168.1.12:/datos/git/preinsext.git
```

Preinsext requiere también el paquete local `base/application`. Clona ambos repositorios como carpetas hermanas dentro de una carpeta de trabajo:

```bash
mkdir proyectos-uimp
cd proyectos-uimp
git clone root@192.168.1.12:/datos/git/preinsext.git preinsext
git clone root@192.168.1.12:/datos/git/base.git base
composer --working-dir=preinsext/src install
```

Necesitas acceso SSH autorizado a los repositorios. Si tu equipo proporciona un alias SSH o una URL distinta, utiliza los datos vigentes de Git.

## Preparación local

El proyecto usa el contenedor Docker `php735` como entorno estándar. Desde una terminal:

```bash
docker exec -it php735 bash
```

Dentro del contenedor, cambia al directorio montado de este checkout. Instala dependencias desde `src/`:

```bash
composer install
```

Si ejecutas el comando desde la raíz del repositorio, usa:

```bash
composer --working-dir=src install
```

La aplicación carga configuración por componente y entorno. Usa los archivos `.env.example` como referencia y configura valores autorizados localmente. Las pruebas de integración deben utilizar únicamente servicios y bases de datos de prueba.

## Estructura

```text
preinsext/
├── .proyecto/Documentacion/  Documentación funcional y operativa
├── .specs/                   Especificaciones de trabajo
├── .support/                 Soporte de despliegue y otros recursos
└── src/                      Raíz Composer de la aplicación
    ├── app/
    │   ├── backoffice/
    │   ├── console/
    │   ├── preinsext/
    │   └── tests/
    ├── deploy/                Configuración local de Deployer
    ├── index.php              Entrada del portal público
    ├── backoffice.php         Entrada del backoffice
    ├── console-app.php        Entrada de consola
    └── composer.json          Dependencias, autoload y scripts
```

## Pruebas y calidad

Ejecuta desde `src/`:

```bash
composer test
composer test:preinsext
composer test:backoffice
composer test:unit
composer test:integration
composer test:functional
composer quality
composer check
```

`test` ejecuta PHPUnit sobre `app/tests`; los demás scripts ejecutan las suites indicadas en `composer.json`. `quality` agrupa lint, PHPStan y PHP_CodeSniffer sobre los módulos configurados; `check` combina calidad y pruebas. Algunas pruebas de integración requieren OCI8 y servicios de prueba autorizados.

## Deployer

La receta principal es `deploy.php`. Las tareas específicas de Preinsext están en `deploy/config.php` y `deploy/quality.php`; `deploy/bootstrap.php` carga las clases y tareas compartidas desde el proyecto base.

Para consultar las tareas desde `src/`:

```bash
vendor/bin/dep --file=deploy.php list
```

Para ver los comandos de calidad y los flujos de despliegue disponibles, consulta el [catálogo de comandos](../.proyecto/Documentacion/902.%20UIMP%20-%20COMANDOS.md) y el [manual de despliegue](../.proyecto/Documentacion/401.%20UIMP%20-%20MANUAL%20DE%20DESPLIEGUE.md). Los despliegues y rollbacks son operaciones remotas y deben realizarse solo en el entorno autorizado.

## Documentación relacionada

- [Introducción y alcance](../.proyecto/Documentacion/000.%20UIMP%20-%20INTRODUCCION.md)
- [Guía de inicio](../.proyecto/Documentacion/050.%20UIMP%20-%20GUIA%20DE%20INICIO.md)
- [Análisis funcional](../.proyecto/Documentacion/101.%20UIMP%20-%20ANALISIS%20FUNCIONAL.md)
- [Descripción del entorno](../.proyecto/Documentacion/201.%20UIMP%20-%20DESCRIPCION%20DEL%20ENTORNO.md)
- [Manual de desarrollo](../.proyecto/Documentacion/501.%20UIMP%20-%20MANUAL%20DE%20DESARROLLO.md)
- [Plan de pruebas](../.proyecto/Documentacion/601.%20UIMP%20-%20PRUEBAS%20PLAN%20DE%20PRUEBAS.md)
- [Manual de despliegue](../.proyecto/Documentacion/401.%20UIMP%20-%20MANUAL%20DE%20DESPLIEGUE.md)
