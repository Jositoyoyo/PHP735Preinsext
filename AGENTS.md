# AGENTS.md

## Contexto del proyecto

Este repositorio contiene Preinsext, la aplicación de la UIMP para gestionar preinscripciones en cursos de lengua. El código Composer de la aplicación está en `src/`; el repositorio también contiene documentación del proyecto, especificaciones y recursos de soporte.

La aplicación incluye el portal público, el backoffice administrativo y comandos de consola. Utiliza PHP compatible con `^7.3` (Composer fija PHP `7.3.10` como plataforma), Symfony 5.4 y el paquete compartido `base/application`. La persistencia principal es Oracle; las integraciones y servicios externos se configuran por entorno.

## Entorno de desarrollo

El entorno habitual usa el contenedor Docker `php735`:

```bash
docker exec -it php735 bash
```

Ejecuta Composer y las herramientas desde `src/`, que contiene `composer.json`. Si la terminal está en la raíz del repositorio, indica `--working-dir=src`.

## Reglas generales

- Mantener compatibilidad con las versiones declaradas en `src/composer.json`.
- Seguir la arquitectura por capas y las convenciones existentes de cada módulo.
- Favorecer cambios pequeños y enfocados; revisar el comportamiento actual antes de proponer cambios amplios.
- Mantener el paquete `base/application` y sus consumidores compatibles.
- No cambiar contratos públicos, scripts de Composer ni configuración de servicios sin necesidad y explicación.

## Arquitectura y módulos

- `src/app/preinsext`: portal público de preinscripción.
- `src/app/backoffice`: gestión administrativa de periodos, cursos, solicitudes y procesos asociados.
- `src/app/console`: comandos de aplicación.
- `src/app/tests`: pruebas organizadas por módulo y tipo.
- `src/deploy`: configuración y tareas específicas de Deployer para Preinsext.
- `.proyecto/Documentacion`, `.specs` y `.support`: documentación, especificaciones y recursos de soporte.

Mantener ligeros los controladores y comandos. Ubicar los casos de uso y reglas en sus capas correspondientes, y los accesos a Oracle, correo, documentos y otras integraciones en infraestructura.

## Seguridad y datos

- Usar consultas parametrizadas para Oracle y validar las entradas externas.
- Evitar registrar credenciales, datos personales o contenido sensible de solicitudes.
- Escapar correctamente la salida de plantillas.
- No leer, mostrar ni modificar secretos de archivos de entorno salvo que la tarea lo requiera expresamente.
- Considerar los efectos sobre datos y servicios externos antes de cambiar operaciones administrativas.

## Oracle e integraciones

Oracle es el almacén principal. Respetar los adaptadores y contratos existentes, revisar el uso de funciones sobre columnas indexadas y conservar el comportamiento de las consultas. Las pruebas de integración deben apuntar únicamente a recursos de prueba autorizados. Revisar el código y la configuración antes de asumir detalles de UXXI u otros servicios.

## Pruebas y calidad

Los scripts de Composer se definen en `src/composer.json`. Entre ellos están `test`, `test:unit`, `test:integration`, `test:functional`, `quality` y `check`. Las pruebas de integración pueden requerir OCI8 y servicios configurados para pruebas.

Cuando el usuario solicite validar un cambio, usar las suites existentes y los recursos autorizados. Añadir pruebas enfocadas al comportamiento modificado cuando la tarea lo requiera; evitar pruebas frágiles o dependientes de servicios reales.

## Despliegue

La receta está en `src/deploy.php`; la configuración y las tareas de calidad específicas de Preinsext están en `src/deploy/config.php` y `src/deploy/quality.php`. `src/deploy/bootstrap.php` carga las clases y tareas compartidas desde el proyecto base.

No incluir destinos, direcciones, nombres de usuario, rutas operativas sensibles ni credenciales en documentación o salidas. No ejecutar despliegues ni rollbacks salvo que el usuario lo solicite expresamente.

## Traducciones

Al modificar textos de interfaz, revisar los catálogos de español e inglés del módulo correspondiente. Reutilizar las claves existentes y mantener la equivalencia entre idiomas.

## Forma de trabajo y entrega

1. Resumir el objetivo y los archivos implicados.
2. Revisar la solución y el contexto actuales.
3. Aplicar cambios enfocados y revisar el diff.
4. Explicar los cambios, la validación y cualquier riesgo o supuesto relevante.
