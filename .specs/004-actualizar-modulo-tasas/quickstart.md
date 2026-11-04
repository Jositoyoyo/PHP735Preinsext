# Guía de validación: actualización del módulo de tasas

## Prerrequisitos

- Feature aprobada y tareas de implementación completadas.
- PHP compatible con 7.3.10, Composer y dependencias instaladas.
- Node/npm para la regresión JavaScript.
- Para Oracle: entorno 19c autorizado, copia recuperable verificada y ventana
  de mantenimiento. No incluir credenciales en comandos, logs o documentos.

## 1. Validación estática y automatizada

Desde la raíz:

```bash
composer install
composer lint:php
composer analyse
composer cs
composer test
composer check
composer exec -- dep quality:check
```

Resultados esperados:

- Todas las rutas analizadas están bajo `app/`.
- PHPUnit cubre Backoffice y Preinsext.
- No hay referencias activas a las seis propiedades retiradas dentro del módulo
  de tasas.
- `quality:check` finaliza correctamente.

Regresión JavaScript:

```bash
cd app/backoffice/wwwroot/tests
npm test -- --runInBand
```

La selección individual y total de candidatos UXXI debe continuar funcionando.

## 2. Validación focalizada del dominio

```bash
composer exec -- phpunit app/tests/Backoffice/Unit/Domain/Entity/TasaTest.php
composer exec -- phpunit app/tests/Backoffice/Unit/Application/Tasa
composer exec -- phpunit app/tests/Backoffice/Unit/Infrastructure/Persistence/Mapper
composer exec -- phpunit app/tests/Backoffice/Unit/Presentation/Form/TasaFormFactoryTest.php
```

Comprobar:

- Una tasa manual acepta `descripcionIngles = null`.
- Un valor vacío se convierte en `null`.
- Una tasa UXXI mapea `codnum` como identidad y `desid3` como descripción
  inglesa.
- La sincronización actualiza ambas descripciones y el importe.
- Un lote fallido no conserva ninguna escritura.

## 3. Contratos HTTP

Seguir [contracts/http.md](./contracts/http.md):

1. Crear una tasa manual sin descripción inglesa.
2. Editarla añadiendo y después vaciando la descripción inglesa.
3. Verificar que detalle y listado no muestran campos retirados.
4. Enviar una petición legacy con campos retirados y comprobar que se ignoran.
5. Intentar importar sin token CSRF válido y comprobar el rechazo.

## 4. Integración UXXI

Con una fuente de pruebas:

1. Buscar por `cursoCodigo + anyoAcademico`.
2. Confirmar que `codnum`, y no `cim_codnum`, aparece como UXXI ID.
3. Importar un candidato nuevo con `desid3`.
4. Repetir la importación sin cambios; debe ser idempotente.
5. Cambiar `desid1`, `desid3` o importe y sincronizar la misma tasa.
6. Devolver dos filas del mismo grupo con distinto importe o descripción; deben
   aparecer ambiguas.
7. Variar solo un dato auxiliar; debe seguir existiendo un único candidato.
8. Presentar un `uxxiId` ya almacenado con otro curso o año; debe aparecer
   inconsistente y no modificarse.

## 5. Preflight y migración Oracle

Solo una persona autorizada ejecutará los scripts descritos en
[contracts/oracle.md](./contracts/oracle.md).

Antes de ejecutar:

- Confirmar una copia recuperable de `prext_tasas`.
- Confirmar una copia de `prext_presupuesto_lineas.tasa_codnum`.
- Exportar declaración y cuerpo vigentes de `pkg_preinsext`.
- Registrar conteos de tasas, duplicados y líneas referenciadas.

Ejecutar en orden:

```text
01-preflight.sql
02-consolidar-uxxi.sql
03-esquema.sql
04-pkg-preinsext-declare.sql
05-pkg-preinsext-body.sql
06-validar.sql
```

No continuar si un script informa una condición inesperada.

Resultados finales:

- Una fila como máximo por `uxxi_id` no nulo.
- Sin referencias presupuestarias huérfanas.
- Existe `descripcion_ingles`; no existen las seis columnas retiradas.
- El paquete y sus procedimientos están `VALID`.
- Alta, actualización, lectura y borrado de prueba respetan el contrato final.

## 6. Smoke test posterior

- Crear, consultar, editar y borrar una tasa manual.
- Buscar e importar una tasa UXXI.
- Sincronizarla y repetir la operación.
- Consultar una tasa con concepto/ámbito.
- Confirmar mensajes comprensibles para filtro inválido, selección inválida,
  ambigüedad e inconsistencia.

## 7. Reversión

Si falla una validación posterior:

1. Detener el tráfico del módulo.
2. No intentar recrear solo las columnas vacías.
3. Restaurar la copia Oracle completa y los objetos del paquete.
4. Restaurar la versión anterior mediante el rollback autorizado de Deployer.
5. Verificar conteos, referencias y smoke tests antes de reabrir tráfico.

La migración no tiene rollback SQL automático porque eliminar columnas y
consolidar filas destruye información histórica.
