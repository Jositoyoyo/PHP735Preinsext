# Guía de validación: clasificación al importar tasas

## Prerrequisitos

- Spec aprobada y tareas de implementación completadas.
- PHP/Composer disponibles en el contenedor `php735`.
- Node/npm y dependencias Jest disponibles para la regresión JavaScript.
- Para Oracle: entorno 19c autorizado y permisos para inspeccionar/modificar el
  constraint de ámbito.
- No incluir credenciales ni datos sensibles en comandos o evidencias.

Durante la planificación Docker Desktop estaba pausado; antes de implementar se
debe reactivar y repetir las comprobaciones focalizadas.

## 1. Pruebas PHP focalizadas

Desde el host:

```bash
docker exec -w /datos/apps/html/preinsext php735 vendor/bin/phpunit \
  app/tests/Backoffice/Unit/Application/Tasa/ImportTasasFromUxxiUseCaseTest.php \
  app/tests/Backoffice/Unit/Domain/Presupuesto/TasaBudgetMetadataTest.php \
  app/tests/Backoffice/Unit/Presentation/Controller/TasaImportFromUxxiControllerTest.php \
  app/tests/Backoffice/Integration/Presentation/Views/TasaImportViewTest.php
```

Resultados esperados:

- ambos catálogos válidos se aceptan;
- ausencias, parejas parciales y valores manipulados se rechazan antes de UXXI;
- un lote nuevo/sincronizable recibe una única pareja;
- una repetición idéntica no modifica fecha ni contador;
- un fallo en la segunda escritura restaura el estado inicial;
- autorización y CSRF siguen evitando la llamada al caso de uso;
- la plantilla contiene token, selects required y opción vacía.

## 2. Regresión JavaScript

```bash
cd app/backoffice/wwwroot/tests
npm test -- --runTestsByPath tests/tasaImportSelectionTest.js
```

Comprobar:

- sin selección el botón está deshabilitado;
- con tasa pero sin clasificación continúa deshabilitado;
- con solo uno de los selectores continúa deshabilitado;
- con tasa, concepto y ámbito se habilita;
- selección total, parcial e indeterminate siguen funcionando;
- al vaciar cualquier selector vuelve a deshabilitarse.

## 3. Puerta de calidad

En un entorno con PHP y dependencias:

```bash
composer lint:php
composer test:unit
```

Como hay cambios JavaScript, ejecutar también el Jest focalizado documentado en
la sección anterior. Si se usa el contenedor:

```bash
docker exec -w /datos/apps/html/preinsext php735 composer lint:php
docker exec -w /datos/apps/html/preinsext php735 composer test:unit
```

PHPStan, PHPCS, suites completas, integración, funcionales, `composer check` y
`quality:check` se reservan para requisitos explícitos o promoción/producción.
Separar cualquier fallo preexistente ajeno a tasas de una regresión introducida
por la feature.

## 4. Validación del contrato HTTP

Seguir [contracts/http.md](./contracts/http.md).

1. Acceder como usuario no autorizado y comprobar el rechazo.
2. Buscar candidatos como superadministrador.
3. Confirmar que ambos selectores aparecen vacíos.
4. Enviar el POST sin token válido y comprobar que el caso de uso no se ejecuta.
5. Intentar importar sin concepto, sin ámbito y sin ambos.
6. Enviar `SECRETARIA`, `CURSO`, `TIPO_CURSO` y valores desconocidos; todos
   deben rechazarse como entrada de importación.
7. Probar cada concepto válido y cada ámbito válido.
8. Confirmar que el redirect no conserva la pareja anterior.

## 5. Validación funcional UXXI

Con una fuente de pruebas controlada:

1. Buscar dos candidatos nuevos, seleccionarlos y aplicar
   `MATRICULA + CEFE`.
2. Verificar que ambos quedan guardados con la misma pareja.
3. Seleccionar un candidato `CHANGED` y aplicar `ALOJAMIENTO + CUCE`.
4. Verificar que sincronización y reclasificación ocurren en una escritura.
5. Repetir una entrada idéntica y comprobar idempotencia.
6. Combinar dos filas y provocar fallo en la segunda; comprobar rollback total.
7. Probar selección caducada, ambigua e inconsistente; la clasificación no debe
   relajar ningún rechazo.

## 6. Preflight y migración Oracle

Solo una persona autorizada ejecutará:

```text
support/database/Migrations/31-07-2026/005-actualizar-importar-tasas/
├── 00-reparar-clasificacion.sql
├── 01-preflight.sql
├── 02-ambito-constraint.sql
├── 03-validar.sql
└── rollback.sql
```

Antes de crear el primer script, confirmar que `31-07-2026` coincide con su
fecha real. Si no coincide, actualizar primero las rutas concretas de
`plan.md`, `quickstart.md` y `tasks.md`.

Antes:

- ejecutar `00-reparar-clasificacion.sql` únicamente si el diagnóstico
  autorizado confirma que falta `ck_tasas_pres_clasificacion`;
- comprobar que existen tabla, columnas y constraints esperados;
- registrar la definición desplegada de `ck_tasas_pres_ambito`;
- contar valores por ámbito sin exportar datos personales;
- confirmar que no hay una definición no contemplada.

Después:

- `ck_tasas_pres_clasificacion` sigue válido;
- el check de ámbito permite `CURSO`, `TIPO_CURSO`, `GENERAL`, `CEFE`, `CUCE`;
- CEFE/CUCE/GENERAL pueden insertarse o actualizarse dentro de una transacción
  de prueba autorizada que se revierte;
- valores legacy siguen siendo legibles;
- el paquete de aplicación permanece `VALID`.

## 7. Smoke test

- Buscar tasas UXXI.
- Seleccionar varias filas.
- Elegir concepto y ámbito.
- Importar y comprobar el resumen.
- Consultar las tasas y verificar la pareja.
- Sincronizar una tasa cambiada con otra pareja.
- Comprobar mensajes de ausencia, valor inválido y selección inválida.

## 8. Reversión

Si falla la aplicación, usar únicamente el rollback autorizado de Deployer.

La prueba del rollback Oracle se realizará solo en un clon no productivo
autorizado:

1. registrar definición del constraint y conteos iniciales;
2. aplicar el constraint final y ejecutar `03-validar.sql`;
3. sin filas CEFE/CUCE, ejecutar `rollback.sql` y verificar que restaura el
   check anterior;
4. reaplicar `02-ambito-constraint.sql` y volver a ejecutar
   `03-validar.sql`, dejando el clon en estado final;
5. preparar una fila de prueba CEFE o CUCE mediante una operación autorizada;
6. ejecutar `rollback.sql` y comprobar que aborta antes del DDL, sin cambiar
   constraint, fila ni conteos;
7. retirar el dato de prueba mediante el mecanismo autorizado y repetir la
   validación final.

En un entorno con datos reales CEFE/CUCE, el rollback debe abortar sin modificar
Oracle. Será necesaria una decisión funcional de datos antes de restaurar el
catálogo anterior.
