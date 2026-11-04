# Arquitectura de Preinsext

Este documento resume la arquitectura actual de la aplicacion `preinsext`. Su objetivo es ayudar a navegar el codigo, entender los limites entre capas y orientar cambios pequenos, compatibles con PHP 7.4/Symfony 5.4 y faciles de revisar.

## 1. Contexto del proyecto

`preinsext` es una aplicacion legacy de gestion de preinscripciones para cursos de lengua para extranjeros. El repositorio contiene dos aplicaciones web relacionadas:

- `src/app/preinsext`: portal publico de preinscripcion, acceso por referencia y flujo guiado de solicitud.
- `src/app/backoffice`: aplicacion de administracion para gestionar solicitudes, usuarios administradores, periodos academicos, cursos, tipos de curso y documentos.

Ambas aplicaciones siguen una organizacion cercana a Clean Architecture:

- `Presentation`: rutas, controladores, formularios, vistas Twig, traducciones, sesiones y subscribers/listeners HTTP.
- `Application`: casos de uso, servicios de aplicacion, DTO/request/view data y orquestacion de procesos.
- `Domain`: entidades, contratos de repositorio y servicios de dominio.
- `Infrastructure`: implementaciones Oracle/SQLite, mappers y modelos de persistencia.

## 2. Estructura principal

```text
[Project Root]/
|-- .proyecto/Documentacion/        # Documentacion del repositorio
|-- .specify/                       # Herramientas y plantillas SDD
|-- .specs/                         # Especificaciones de trabajo
|-- .support/                       # Despliegue, base de datos y soporte
|-- src/
|   |-- app/
|   |   |-- preinsext/              # Portal publico de preinscripcion
|   |   |-- backoffice/             # Backoffice administrativo
|   |   |-- console/                # Aplicacion de consola
|   |   `-- tests/                  # PHPUnit: Backoffice, Preinsext y consola
|   |-- vendor/                     # Dependencias instaladas con Composer
|   |-- var/                        # Cache, logs, sesiones y temporales
|   |-- composer.json               # Dependencias y autoload PSR-4
|   |-- phpunit.xml.dist            # Configuracion PHPUnit
|   |-- index.php                   # Entrada del portal publico
|   |-- backoffice.php              # Entrada del backoffice
|   `-- console-app.php             # Entrada de consola
`-- .gitignore
```

## 3. Flujo de capas

```text
Usuario
  -> Front controller: index.php / backoffice.php
  -> Presentation: Route + Controller + Form/Twig
  -> Application: UseCase / Service
  -> Domain: Entity + Repository Interface
  -> Infrastructure: Oracle/SQLite Repository + Database + Mapper
  -> Oracle 19c / SQLite local
```

Los controladores deben mantenerse ligeros. Normalmente validan la peticion, delegan en un caso de uso y renderizan Twig o redirigen con mensajes flash. La logica de negocio debe vivir en `Application` o `Domain`, y el acceso a datos debe pasar por interfaces de repositorio.

## 4. Modulo publico `src/app/preinsext`

Responsabilidad: permitir al usuario iniciar, continuar y completar una solicitud de preinscripcion.

Areas funcionales principales:

- `Solicitud`: flujo multipaso de solicitud. Incluye seleccion de tipo de curso, seleccion de curso CUCE/CEFE, datos personales, alojamiento, documentacion, registro y resguardo.
- `Acceso`: acceso a solicitudes existentes mediante datos de referencia.
- `Referencia`: consulta o recordatorio de referencia.
- `Documento`: descarga de documentacion asociada.
- `Home` y `Logout`: entrada publica y cierre de sesion.

Componentes relevantes:

- Controladores: `src/app/preinsext/Presentation/Controller`.
- Rutas: `src/app/preinsext/Presentation/Routes/routes.php`.
- Formularios Symfony: `src/app/preinsext/Presentation/Form`.
- Vistas Twig: `src/app/preinsext/Presentation/Views`.
- Traducciones: `src/app/preinsext/Presentation/Translations`.
- Casos de uso de vistas y acciones: `src/app/preinsext/Application/UseCase/Solicitud/View` y `src/app/preinsext/Application/UseCase/Solicitud/Action`.
- Estado de wizard y servicios de solicitud: `src/app/preinsext/Application/Service`.
- Repositorios de dominio: `src/app/preinsext/Domain/Repository`.
- Persistencia Oracle/SQLite: `src/app/preinsext/Infrastructure/Persistence`.

## 5. Modulo backoffice `src/app/backoffice`

Responsabilidad: gestionar operativamente las solicitudes y la configuracion administrativa.

Areas funcionales principales:

- `Dashboard`: vista resumen del backoffice.
- `Login`, `Logout`, `Profile`: autenticacion y gestion de perfil administrador.
- `Solicitud`: listado, filtros, gestion, exportacion CSV y PDF.
- `Documento`: descarga de documentos asociados a solicitudes.
- `User`: administracion de usuarios del backoffice.
- `Periodo`: creacion, edicion, apertura y cierre de periodos academicos.
- `Curso`: administracion de cursos, importacion desde planes de preinscripcion y truncado controlado.
- `TipoCurso`: administracion de tipos de curso activos/inactivos.

Componentes relevantes:

- Controladores: `src/app/backoffice/Presentation/Controller`.
- Rutas: `src/app/backoffice/Presentation/Routes/routes.php`.
- Casos de uso: `src/app/backoffice/Application/UseCase`.
- Servicios de aplicacion: `src/app/backoffice/Application/Service`.
- Entidades: `src/app/backoffice/Domain/Entity`.
- Contratos de repositorio: `src/app/backoffice/Domain/Repository`.
- Repositorios Oracle: `src/app/backoffice/Infrastructure/Persistence/Oracle/Repository`.
- Consultas Oracle encapsuladas: `src/app/backoffice/Infrastructure/Persistence/Oracle/Database`.
- Mappers: `src/app/backoffice/Infrastructure/Persistence/Mapper`.

## 6. Persistencia y datos

La fuente principal de datos es Oracle 19c. El acceso se encapsula con clases `OracleDatabase`, repositorios concretos y mappers hacia entidades de dominio.

Tablas/vistas y objetos frecuentes por nombre de clase:

- `PrextSolicitudes`: solicitudes de preinscripcion.
- `PrextCursos`: cursos disponibles/administrados.
- `PrextTipocurso`: tipos de curso.
- `PrextPlanespreins`: planes origen para importacion.
- `PrextDocumentacion`: documentos de solicitudes.
- `PrextAlojamientos`, `PrextPreferencias`, `PrextPersonas`: datos del flujo publico.
- `PeriodosAcademicos`: periodos gestionados desde backoffice.
- `AdminUsers`: usuarios administradores.
- `PrextUimp`, `TuibPersona`, `PKGPreinsExt`: integraciones/datos UIMP.

`src/app/preinsext/Infrastructure/Persistence/SQLite` ofrece implementaciones SQLite para entorno local o soporte auxiliar. Cuando se modifique una consulta, hay que revisar el contrato de repositorio y mantener los mappers simples y trazables.

## 7. Configuracion e inyeccion de dependencias

Cada aplicacion tiene su propio bootstrap:

- `src/app/preinsext/Presentation/Bootstrap`.
- `src/app/backoffice/Presentation/Bootstrap`.

Los ficheros `ServicesConfig.php` cargan servicios por bloques: sesion, kernel, eventos, Twig, aplicacion, infraestructura y formularios. Las interfaces de repositorio se enlazan a implementaciones concretas en `Presentation/Bootstrap/Services/infrastructure.php`.

La configuracion se lee desde `Presentation/Config/config.php` y variables `.env.*`. Incluye base de datos, sesiones, traducciones, Twig, rutas, mail, logs y rutas temporales.

## 8. Seguridad

Puntos actuales de seguridad:

- Sesion propia por aplicacion, configurada desde variables de entorno.
- CSRF disponible en controladores que extienden `WebController`.
- Autenticacion de administradores mediante servicios de aplicacion y `AdminPasswordVerifierInterface`.
- Flujo de seguridad con subscribers/listeners en `Presentation/EventSubscriber`.
- Validacion de formularios Symfony y validaciones explicitas en casos de uso.
- Salida renderizada con Twig y traducciones centralizadas.

Al cambiar seguridad o sesiones, revisar tanto `preinsext` como `backoffice`, porque comparten patrones pero tienen configuracion y flujo separados.

## 9. Presentacion, Twig y traducciones

Las vistas viven en `Presentation/Views` y usan Twig. Los textos de interfaz deben ir en:

- `messages.es.yaml` / `messages.en.yaml`.
- `validators.es.yaml` / `validators.en.yaml`.

Evitar logica compleja en Twig. Si una vista necesita datos derivados, prepararlos en un use case, view data o servicio de aplicacion.

## 10. Testing

El proyecto usa PHPUnit 8 y Mockery. Los tests estan en `src/app/tests`:

- `src/app/tests/Backoffice`: casos de uso, servicios y mappers del backoffice.
- `src/app/tests/Preinsext`: servicios y entidades del portal publico.

Prioridad recomendada:

- Tests de casos de uso y servicios de aplicacion.
- Tests de mappers cuando se cambian columnas o normalizacion de datos.
- Tests de regresion para bugs en flujo de solicitud, gestion de solicitudes o importacion de cursos.

## 11. Dependencias y compatibilidad

Dependencias principales:

- PHP `^7.3` en `src/composer.json`; el proyecto debe mantenerse compatible con PHP 7.4.
- Symfony 5.4: routing, HTTP foundation, DI, Twig, forms, validator, translation, mailer y serializer.
- `base/application`: paquete local compartido en `../base`.
- `dompdf/dompdf`: generacion de PDF.
- PHPUnit 8 y Mockery para tests.

No introducir sintaxis de PHP 8 ni APIs exclusivas de Symfony posterior a 5.4.

## 12. Guia para cambios

Antes de cambiar codigo:

- Identificar si el cambio afecta a `preinsext`, `backoffice` o ambos.
- Revisar el caso de uso y repositorio existente antes de tocar consultas.
- Mantener los controladores pequenos.
- No mezclar refactors cosmeticos con cambios funcionales.
- En Oracle, usar parametros bind y evitar concatenacion insegura de SQL.
- Mantener simetria entre traducciones ES/EN.
- Preferir cambios incrementales y tests enfocados al riesgo.

## 13. Glosario

- Preinscripcion: solicitud de matricula o reserva para cursos de lengua.
- Solicitud: entidad central del flujo publico y de la gestion administrativa.
- Curso: oferta formativa importada o administrada para un periodo.
- TipoCurso: clasificacion/configuracion del tipo de curso.
- Periodo academico: marco temporal en el que se abren solicitudes y cursos.
- Planes preins: planes origen usados para importar cursos al backoffice.
- CUCE/CEFE: variantes del flujo de seleccion de curso presentes en el portal publico.
