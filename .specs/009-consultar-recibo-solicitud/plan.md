# Plan de implementación: consulta del recibo de una solicitud

**Feature**: `009-consultar-recibo-solicitud` | **Fecha**: 2026-08-31 | **Spec**: [spec.md](./spec.md)

## Resumen

Añadir a la Ficha administrativa un bloque asíncrono que consulte en UXXI los
recibos válidos de la solicitud, aplique en servidor las reglas de estado y
entregue una proyección JSON lista para presentar. Para cada recibo pagado se
ofrecerá una descarga que vuelve a validar el recibo y genera en el momento una
carta PDF mediante Twig y Dompdf, sin persistir documentos ni modificar Oracle.

La implementación será incremental y mantendrá separados el modelo de recibo,
la coordinación de aplicación, la consulta Oracle, la adaptación HTTP y la
presentación JavaScript/Twig.

## Contexto técnico

- **Lenguaje**: PHP 7.3/7.4 y JavaScript ES5 compatible con el código vecino.
- **Framework**: Symfony 5.4, Twig y componentes HTTP existentes.
- **Persistencia**: Oracle 19c mediante `OracleDatabase`; lectura parametrizada
  de `uimpadm.vprext_uxxi_recibos` y sin escritura.
- **Documentos**: Twig y Dompdf ya instalados; `GeneratedDocument` para contenido,
  nombre y MIME.
- **Interfaz web**: `fetch` sobre rutas del Backoffice, con respuestas JSON para
  la consulta y `application/pdf` para la carta.
- **Pruebas**: PHPUnit 8 y Jest 30 con `jsdom`.
- **Calidad ordinaria**: `composer lint:php`, `composer test:unit` y Jest
  focalizado para el nuevo script.
- **Estado de la spec**: Borrador sin aclaraciones pendientes; la planificación
  puede completarse, pero la implementación no debe comenzar hasta obtener la
  aprobación humana y la transición de estado previstas por la constitución.
- **Verificaciones ambientales pendientes**: confirmar mediante metadatos Oracle
  de solo lectura el código de catálogo de Rechazada, las columnas de validez de
  la vista y las señales inequívocas del medio de pago antes de modificar la
  consulta. Son un gate técnico de implementación: si no pueden determinarse sin
  inferencias, la implementación debe detenerse. El diseño no depende de comparar
  etiquetas ni de adivinar columnas.

## Comprobación constitucional

- [x] El alcance procede exclusivamente de `spec.md` y sus aclaraciones.
- [x] La estructura prevista permite citar cada archivo en una tarea posterior.
- [x] Se conserva compatibilidad con PHP 7.3/7.4 y Symfony 5.4.
- [x] Dominio no depende de Symfony ni Oracle; aplicación coordina; infraestructura
  adapta UXXI y Dompdf; presentación adapta HTTP, Twig y JavaScript.
- [x] Los controladores no contienen reglas de negocio y la consulta SQL queda
  encapsulada en infraestructura con parámetros enlazados.
- [x] No existe DDL, DML, migración ni cambio de esquema Oracle.
- [x] La consulta externa, la generación PDF y los estados de interfaz disponen
  de pruebas proporcionales al riesgo.
- [x] No se añaden dependencias, sintaxis posterior a PHP 7.4 ni recursos remotos.
- [x] No existen aclaraciones funcionales materiales pendientes.

**Gate previo**: superado para planificación. El estado Borrador bloquea el
inicio de `speckit.implement`, no la generación de estos artefactos de diseño.

## Análisis del sistema existente

### Ficha administrativa

- `SolicitudFormController` recupera `SolicitudDetailReadModel` mediante
  `GetSolicitudGetUseCase` y renderiza
  `Presentation/Views/pages/solicitud/form/index.html.twig`.
- El read model ya expone los datos necesarios para construir el criterio UXXI:
  identificador de solicitud, documento del alumno, código de curso, año
  académico y código estable del estado de preferencia.
- La ficha se compone de parciales Twig de solo lectura. El nuevo bloque puede
  incorporarse como parcial independiente sin ampliar el formulario editable.
- `logModal.js` demuestra el patrón local de `fetch`, carga, vacío, error y
  serialización JSON mediante un controlador ligero.

### Estados de solicitud

- La aplicación conserva `estado_preferencia_id` y su descripción localizada.
- Existen evidencias locales para los códigos `B` (Borrador) y `PEN` (Pendiente),
  pero el código real de Rechazada no está versionado en el repositorio.
- La elegibilidad debe resolverse con códigos estables verificados en el catálogo
  UXXI, nunca comparando textos como “Borrador”, “Pendiente” o “Rechazada”.
- Tanto el render inicial como las rutas asíncronas deben aplicar la misma
  política de elegibilidad; ocultar el bloque no sustituye la validación en
  servidor.

### Consulta UXXI

- Existe como cambio no versionado del usuario
  `Infrastructure/Persistence/Oracle/Database/PrextUxxiRecibos.php`, que consulta
  `uimpadm.vprext_uxxi_recibos` por código de curso, año académico y documento
  mediante parámetros enlazados.
- La selección actual contiene referencia, emisión, vencimiento, importes,
  cobro, devolución y señales del pago en línea, pero aún no establece el filtro
  de validez ni el orden requerido por la spec.
- `flgastblq` no puede tratarse como anulación: una de las referencias visuales
  muestra un recibo pagado válido con ese indicador activado.
- Antes de completar el SQL se inspeccionarán las columnas de la vista y una
  muestra controlada de solo lectura para identificar la señal real de
  anulación/invalidez. La consulta final proyectará esa señal explícitamente o
  excluirá en Oracle los registros no válidos, sin inferencias por importe,
  bloqueo o error de pago.

### Generación de PDF

- El módulo Presupuesto ya utiliza Twig y Dompdf con recursos remotos
  deshabilitados y devuelve un `GeneratedDocument` no vacío.
- Sus interfaces y modelos son específicos de presupuesto; reutilizarlos para
  la carta acoplaría dos funcionalidades. Se reutilizan la dependencia Dompdf y
  el patrón, pero se crean renderer, generador y view data específicos de la
  carta.
- La spec no exige conservar la carta. Se generará bajo demanda y se devolverá
  como adjunto; no habrá repositorio documental, fichero persistente ni cambio
  transaccional.

### Riesgos observados

- La vista puede devolver importes negativos, datos parciales y varios recibos.
- Los indicadores técnicos de UXXI no tienen nombres funcionales evidentes; una
  asignación por intuición podría clasificar como inválido un recibo vigente.
- La interfaz puede quedar desactualizada entre la consulta y la descarga. La
  descarga debe volver a consultar y validar el recibo seleccionado.
- El test Jest existente del historial contiene una ruta `require` divergente
  del JavaScript real; el nuevo test utilizará su ruta canónica y no copiará esa
  divergencia.

## Diseño propuesto

### Modelo y reglas

- `ReciboMatricula` representará referencia, fecha de emisión, importe, fecha e
  importe cobrados, medio de pago normalizado y validez UXXI.
- Los importes se mantendrán como cadenas decimales normalizadas, sin `float`, y
  admitirán signo negativo y cero.
- El estado `PAGADA` se derivará únicamente cuando fecha e importe cobrados no
  sean nulos; cualquier combinación parcial será `PENDIENTE_PAGO`.
- Un recibo no válido nunca saldrá del caso de uso ni habilitará carta.
- Los recibos válidos se ordenarán por fecha de emisión descendente. La
  referencia actuará como desempate estable y como identidad dentro de la
  consulta de una solicitud.
- El medio será `TARJETA`, `TRANSFERENCIA` o `null`. Solo se asignará cuando las
  señales verificadas de UXXI sean inequívocas; no se inferirá a partir del
  estado de cobro.

### Consulta de recibos

1. El render de la ficha obtiene la solicitud como hasta ahora y calcula si el
   estado permite consultar recibos mediante una política de aplicación basada
   en códigos estables.
2. Solo para solicitudes consultables, Twig incluye el bloque con la URL de
   consulta y los textos de carga, vacío, error y reintento.
3. Al cargar la página, `recibos.js` solicita la ruta JSON.
4. El controlador entrega el identificador al caso de uso; el caso de uso vuelve
   a cargar la solicitud, valida su elegibilidad y construye el criterio con año,
   curso y documento.
5. El repositorio Oracle ejecuta la consulta parametrizada, mapea los recibos,
   excluye los no válidos y devuelve los válidos ordenados.
6. El controlador serializa fechas, importes, estado, medio y URL de carta; no
   expone columnas internas de UXXI.
7. JavaScript crea nodos con `textContent`, presenta cada recibo y deja el botón
   únicamente cuando la respuesta contiene una URL de carta.
8. Ante error se conserva el resto de la ficha y aparece `Reintentar`; cada
   pulsación reinicia carga, contenido y error antes de una nueva petición.

### Carta de confirmación

1. El usuario pulsa el botón de un recibo pagado y JavaScript solicita la URL de
   carta con la sesión actual.
2. El caso de uso vuelve a cargar la solicitud y los recibos válidos; localiza la
   referencia exacta y comprueba de nuevo que esté pagada.
3. Una factoría construye `CartaConfirmacionMatriculaViewData` con alumno,
   solicitud, curso, recibo, cobro, medio disponible y fecha de emisión de la
   carta.
4. Twig produce el HTML y Dompdf genera un A4 vertical con recursos remotos
   deshabilitados. El nombre será
   `confirmacion-matricula-{solicitud}-{referencia}.pdf`, saneado.
5. El controlador devuelve el PDF como adjunto. Si la respuesta falla,
   JavaScript mantiene la ficha y muestra el mensaje funcional junto al recibo.
6. No se almacena el PDF ni se modifica la solicitud o el recibo.

### Seguridad y manejo de errores

- Las nuevas rutas quedan bajo la misma autenticación y autorización del
  Backoffice que la Ficha administrativa.
- El servidor ignora cualquier dato de recibo aportado por el cliente salvo la
  referencia; solicitud, contexto y estado se recuperan de fuentes confiables.
- La descarga no confía en el estado JSON previo: vuelve a validar existencia,
  validez y pago.
- Las respuestas no incluyen SQL, excepciones, observaciones internas ni señales
  técnicas de UXXI que no formen parte del contrato.
- Las operaciones son GET de solo lectura e idempotentes; no requieren CSRF y no
  realizan persistencia.
- Los errores se traducen a resultados controlados: solicitud inexistente,
  estado no consultable, recibo inexistente/no válido/no pagado, indisponibilidad
  UXXI y fallo de generación.

## Estructura afectada

```text
app/backoffice/
├── Domain/
│   ├── Entity/Recibo/ReciboMatricula.php
│   └── Repository/Recibo/ReciboMatriculaRepositoryInterface.php
├── Application/
│   ├── Abstractions/Document/
│   │   ├── CartaConfirmacionMatriculaGeneratorInterface.php
│   │   └── CartaConfirmacionMatriculaHtmlRendererInterface.php
│   ├── ReadModel/Recibo/CartaConfirmacionMatriculaViewData.php
│   ├── Service/Recibo/CartaConfirmacionMatriculaViewDataFactory.php
│   ├── Service/Recibo/SolicitudReciboEligibility.php
│   └── UseCase/Recibo/
│       ├── Listing/ListSolicitudRecibosUseCase.php
│       └── Carta/GenerateCartaConfirmacionMatriculaUseCase.php
├── Infrastructure/
│   ├── Document/
│   │   ├── DompdfCartaConfirmacionMatriculaGenerator.php
│   │   └── TwigCartaConfirmacionMatriculaHtmlRenderer.php
│   └── Persistence/
│       ├── Mapper/Recibo/ReciboMatriculaMapper.php
│       └── Oracle/
│           ├── Database/PrextUxxiRecibos.php
│           └── Repository/Recibo/OracleReciboMatriculaRepository.php
├── Presentation/
│   ├── Bootstrap/Services/oracle.php
│   ├── Bootstrap/Services/services.php
│   ├── Controller/Solicitud/
│   │   ├── SolicitudRecibosListController.php
│   │   └── SolicitudReciboCartaController.php
│   ├── Controller/Solicitud/SolicitudFormController.php
│   ├── Routes/routes.php
│   ├── Translations/messages.es.yaml
│   └── Views/pages/
│       ├── recibo/carta/index.html.twig
│       └── solicitud/form/
│           ├── _recibos.html.twig
│           └── index.html.twig
└── wwwroot/
    ├── js/pages/solicitudes/form/recibos.js
    └── tests/tests/solicitudRecibosTest.js

app/tests/Backoffice/Unit/
├── Application/Recibo/
├── Domain/Recibo/
├── Infrastructure/Document/
├── Infrastructure/Persistence/Mapper/Recibo/
├── Infrastructure/Persistence/Oracle/Database/PrextUxxiRecibosTest.php
├── Infrastructure/Persistence/Oracle/Repository/Recibo/
└── Presentation/Controller/Solicitud/

specs/009-consultar-recibo-solicitud/
├── spec.md
├── plan.md
├── research.md
├── data-model.md
├── quickstart.md
└── contracts/recibos-http.md
```

Los nombres de las clases de prueba dentro de los directorios agrupados se
concretarán en `tasks.md`; cada fichero de producción y prueba deberá quedar
citado por una tarea antes de implementarse.

## Estrategia de datos

- No se crea ni modifica ninguna tabla, vista, índice, paquete o procedimiento.
- No se ejecuta DML y no se requiere transacción ni rollback de datos.
- `PrextUxxiRecibos` usa esquema y vista explícitos, parámetros con nombre y la
  secuencia `prepare`, `bindParam`, `execute` del adaptador existente.
- Antes de editar la sentencia se ejecutará una inspección Oracle de solo lectura
  de las columnas de la vista y de los códigos de estados excluidos. La evidencia
  se registrará en `tasks.md` sin incluir credenciales ni datos personales.
- La consulta filtrará por año académico, curso y documento de la solicitud. El
  identificador de solicitud no se envía a UXXI porque la vista no lo expone;
  actúa como raíz confiable para obtener esos tres valores.
- Las fechas se convierten a objetos inmutables y los importes a cadenas
  decimales. Valores nulos se conservan para aplicar la regla de cobro parcial.
- La validez se obtiene exclusivamente de la señal documentada de la vista; no
  se deduce de importe, bloqueo, error en línea o devolución.
- La reversión consiste en retirar código, rutas, servicios, Twig y JavaScript;
  no existe reversión Oracle.

## Estrategia de pruebas

- **Dominio**: pago completo, fecha sin importe, importe sin fecha, ambos nulos,
  importe negativo, validez, medio identificado/desconocido y orden estable.
- **Aplicación**: solicitud inexistente, estado excluido, criterio correcto,
  filtrado de no válidos, varios recibos, fallo de UXXI, referencia inexistente,
  recibo pendiente y generación correcta/fallida de carta.
- **Oracle y mapeo**: SQL con los tres parámetros enlazados, filtro de validez,
  orden, alias esperados, fechas nulas, decimales con signo y señales de medio de
  pago. Las pruebas unitarias usarán dobles; no se añade una suite Oracle real a
  la puerta ordinaria.
- **HTTP**: JSON de éxito/vacío/error, códigos controlados, URLs solo en pagados,
  descarga PDF y rechazo de recibos inexistentes, inválidos o pendientes.
- **Documento**: view data completo, escape Twig, recursos remotos deshabilitados,
  contenido no vacío, MIME y nombre saneado.
- **JavaScript**: arranque solo cuando existe el bloque, carga inicial, vacío,
  varios recibos ordenados, pagado/pendiente, medio ausente, error, reintento y
  descarga por `Blob` con error localizado.
- **Regresión manual**: recorrer fichas en estados excluidos y consultables,
  probar ausencia, pendiente, pagada, varios resultados, caída/reintento y abrir
  el PDF descargado.

## Validación

```bash
composer lint:php
composer test:unit
npm --prefix app/backoffice/wwwroot/tests test -- --runTestsByPath tests/solicitudRecibosTest.js
```

Durante el desarrollo podrán ejecutarse primero pruebas PHPUnit focalizadas. No
se añaden por defecto PHPStan, PHPCS, suites completas, `composer check` ni
`quality:check`; esta última continúa siendo la puerta de promoción a producción.

## Despliegue y reversión

1. Confirmar que la spec está Aprobada y que `tasks.md` no deja archivos fuera
   de trazabilidad.
2. Verificar en el entorno objetivo, mediante lectura, los códigos de estado y
   la señal de validez de la vista UXXI.
3. Desplegar conjuntamente PHP, configuración de servicios, rutas, traducciones,
   Twig y JavaScript con el flujo Deployer autorizado.
4. Limpiar la caché de aplicación mediante la tarea operativa existente si el
   despliegue lo requiere.
5. Ejecutar el smoke de ficha consultable, error controlado y PDF.

La reversión restaura la versión anterior de la aplicación mediante Deployer.
No hay datos que revertir ni migraciones que deshacer. El endpoint y el bloque
desaparecen juntos para evitar contratos huérfanos.

## Riesgos y mitigaciones

| Riesgo | Impacto | Mitigación |
|---|---|---|
| Confundir bloqueo con invalidez | Ocultar un recibo pagado vigente | Verificar columnas/metadatos y no usar `flgastblq` como validez |
| Comparar descripciones de estado | Consulta habilitada o bloqueada según idioma | Usar códigos de catálogo verificados y política centralizada |
| Datos UXXI parciales | Falso positivo de pago | Exigir simultáneamente fecha e importe cobrados |
| Datos obsoletos al descargar | Carta para un recibo ya no válido o pendiente | Reconsultar y validar en el caso de uso de carta |
| Manipulación de referencia | Descarga de un recibo ajeno | Buscar la referencia solo dentro de los recibos válidos de la solicitud recuperada |
| Varios recibos o fechas iguales | Orden inestable | Orden descendente y desempate por referencia |
| Importe negativo convertido a `float` | Pérdida de signo o precisión | Cadena decimal normalizada y formateo en el borde de presentación |
| Fallo de UXXI | Ficha inutilizable | Error aislado, botón Reintentar y resto de la ficha intacto |
| Fallo de Dompdf | Navegación perdida | Descarga por `fetch`, mensaje junto al recibo y sin persistencia parcial |
| PDF con recursos externos | Dependencia de red o exposición | Recursos locales y `isRemoteEnabled=false` |
| Cambio no versionado concurrente en `PrextUxxiRecibos.php` | Sobrescritura del trabajo del usuario | Tratarlo como archivo existente, revisar el diff y aplicar cambios localizados |

## Comprobación constitucional posterior al diseño

- [x] `research.md` resuelve las decisiones de diseño y documenta explícitamente
  las verificaciones ambientales que T003 debe completar antes de implementar.
- [x] `data-model.md` conserva las reglas de validez, cobro, medio y orden sin
  introducir persistencia.
- [x] `contracts/recibos-http.md` define respuestas observables y revalidación de
  la carta sin exponer Oracle.
- [x] `quickstart.md` usa únicamente la puerta ordinaria y Jest focalizado.
- [x] El diseño es incremental, reversible y respeta los cambios no versionados
  del usuario.
- [x] No se introducen excepciones constitucionales.

**Gate posterior**: superado para generar `speckit.tasks`. La aprobación explícita
de la spec se exige antes de `speckit.implement`, no para crear los artefactos de
planificación.

## Excepciones constitucionales

Ninguna.
