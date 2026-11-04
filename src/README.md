# Preinsext

Preinsext es la aplicación de la UIMP para gestionar la preinscripción en cursos de lengua para extranjeros. Este directorio contiene el código ejecutable, la configuración de Composer y las dependencias PHP del proyecto.

El sistema se compone de:

- **Portal público** (`app/preinsext`): permite iniciar o continuar solicitudes, consultar una solicitud mediante su referencia y completar los pasos habilitados para cada periodo.
- **Backoffice** (`app/backoffice`): ofrece herramientas administrativas para gestionar periodos, cursos, solicitudes, tasas, presupuestos y procesos relacionados.
- **Consola** (`app/console`): ejecuta comandos de mantenimiento y procesos de aplicación sin interfaz web.

Una preinscripción registrada no equivale a una matrícula confirmada. La disponibilidad de cursos y opciones depende de la convocatoria y de la configuración vigente.

## Requisitos

- PHP **7.3 o superior**, compatible con las dependencias declaradas en `composer.json`.
- Composer.
- El paquete local `base/application` disponible en `../base`, tal como declara el repositorio Composer de tipo `path`.
- Para ejecutar la aplicación completa: configuración autorizada de Oracle y de los servicios que utilice el entorno (por ejemplo, correo y almacenamiento de documentos). Las pruebas de integración pueden requerir además OCI8.

Las versiones de Symfony se basan en la rama 5.4. Comprueba `composer.json` antes de actualizar PHP, Symfony o cualquier otra dependencia.

## Clonar el repositorio e instalarlo en local

1. Instala Git, PHP y Composer en tu equipo. Necesitarás acceso SSH al servidor Git del proyecto y permiso para clonar también el repositorio `base`.
2. Abre una terminal en la carpeta donde quieras guardar los proyectos y clona ambos repositorios como carpetas hermanas:

   ```bash
   git clone root@192.168.1.12:/datos/git/preinsext.git preinsext
   git clone root@192.168.1.12:/datos/git/base.git base
   ```

   Si el servidor Git no está disponible desde tu red, usa la URL Git autorizada que te haya proporcionado el equipo. Composer espera encontrar `base/` junto a `preinsext/`, porque `src/composer.json` declara esa dependencia local mediante `../base`.

3. Entra en el proyecto e instala sus dependencias:

   ```bash
   cd preinsext
   composer --working-dir=src install
   ```

4. Configura las variables locales necesarias para la aplicación y los servicios a los que tengas acceso. Usa los archivos de ejemplo como referencia y no reutilices credenciales de producción.
5. Configura un servidor web local para que pueda ejecutar los puntos de entrada indicados abajo. El repositorio no define un servidor web de desarrollo propio.

La estructura esperada queda así:

```text
carpeta-de-trabajo/
├── base/
└── preinsext/
    └── src/
```

### Entorno local con Docker

El repositorio `base` incluye un paquete del entorno Docker en [`base/.files/docker-compose.zip`](../../base/.files/docker-compose.zip). El ZIP contiene `docker-compose.yml` y la carpeta `.docker/` con los archivos de construcción del contenedor y recursos de Oracle. Para usarlo, extrae el contenido en la carpeta de trabajo que contiene los repositorios y revisa las rutas de volúmenes: el `docker-compose.yml` incluido está configurado para `D:/php/php735` y monta varios proyectos de ese entorno.

Desde esa carpeta de trabajo, inicia el servicio con:

```powershell
docker compose -f .\docker-compose.yml up -d --build
```

Si lo extraes en otra ubicación, adapta las rutas del archivo Compose a tus carpetas locales antes de arrancarlo.

## Instalación de dependencias

Desde la raíz del repositorio, instala las dependencias indicando que el proyecto Composer está en `src/`:

```bash
composer --working-dir=src install
```

O, desde este directorio:

```bash
composer install
```

La instalación local también necesita que `../base` exista y contenga el paquete `base/application` requerido por este proyecto.

## Configuración y ejecución

La configuración se carga por aplicación y entorno. Consulta los ejemplos y archivos de configuración del módulo que vayas a ejecutar; por ejemplo, `app/preinsext/.env.example`. Configura las variables y servicios con valores autorizados para tu entorno. No copies credenciales reales a este README ni las subas al repositorio.

Los puntos de entrada web son:

- `index.php`: portal público.
- `backoffice.php`: backoffice.

`console-app.php` es el punto de entrada de consola. El modo de servir las aplicaciones web depende de la configuración del servidor web local; no hay un comando de servidor de desarrollo definido en `composer.json`.

La disponibilidad de Oracle, correo, sesiones, directorios temporales y almacenamiento de documentos depende de la configuración efectiva del entorno. Para pruebas, utiliza únicamente recursos y bases autorizados para pruebas; no reutilices credenciales de producción.

## Pruebas y calidad

Los siguientes scripts están definidos en `composer.json` y se ejecutan desde la raíz del repositorio:

```bash
composer --working-dir=src test
composer --working-dir=src test:preinsext
composer --working-dir=src test:backoffice
composer --working-dir=src test:unit
composer --working-dir=src test:integration
composer --working-dir=src test:functional
composer --working-dir=src quality
composer --working-dir=src check
```

`test` ejecuta PHPUnit sobre `app/tests`. `quality` agrupa el lint de PHP, PHPStan y PHP_CodeSniffer; `check` ejecuta calidad y pruebas. Las pruebas de integración pueden depender de servicios externos y de una configuración de base de datos de pruebas válida.

## Estructura

```text
src/
├── app/
│   ├── backoffice/     Aplicación web administrativa
│   ├── console/        Comandos y servicios de consola
│   ├── preinsext/      Portal público
│   └── tests/          Pruebas PHPUnit
├── vendor/             Dependencias instaladas por Composer
├── index.php           Entrada web del portal
├── backoffice.php      Entrada web del backoffice
├── console-app.php     Entrada de consola
├── deploy.php          Receta Deployer
├── composer.json       Dependencias, autoload y scripts
└── VERSION.json        Metadatos de versión de despliegue
```

Las aplicaciones web organizan el código en `Presentation`, `Application`, `Domain` e `Infrastructure`. En general, las rutas, controladores, formularios y vistas están en presentación; los casos de uso, en aplicación; las reglas y contratos, en dominio; y los adaptadores de Oracle, correo y documentos, en infraestructura.

## Desarrollo

- Mantén la compatibilidad con las versiones de PHP y Symfony declaradas en `composer.json`.
- Coloca las reglas de negocio en dominio/aplicación y deja controladores y comandos como adaptadores de entrada.
- Usa consultas parametrizadas y evita registrar credenciales o datos personales.
- Si cambia texto de interfaz, revisa los catálogos español e inglés del módulo correspondiente.
- Las especificaciones de iniciativas están en `../.specs/`; la documentación y los procedimientos del proyecto, en `../.proyecto/Documentacion/`.

## Documentación relacionada

- [Introducción y alcance del proyecto](../.proyecto/Documentacion/000.%20UIMP%20-%20INTRODUCCION.md)
- [Análisis funcional](../.proyecto/Documentacion/101.%20UIMP%20-%20ANALISIS%20FUNCIONAL.md)
- [Descripción del entorno](../.proyecto/Documentacion/201.%20UIMP%20-%20DESCRIPCION%20DEL%20ENTORNO.md)
- [Manual de desarrollo](../.proyecto/Documentacion/501.%20UIMP%20-%20MANUAL%20DE%20DESARROLLO.md)
- [Plan de pruebas](../.proyecto/Documentacion/601.%20UIMP%20-%20PRUEBAS%20PLAN%20DE%20PRUEBAS.md)
- [Arquitectura](../.proyecto/Documentacion/801.%20UIMP%20-%20DIAGRAMAS%20Y%20ARQUITECTURA.md)
- [Manual de despliegue](../.proyecto/Documentacion/401.%20UIMP%20-%20MANUAL%20DE%20DESPLIEGUE.md)
