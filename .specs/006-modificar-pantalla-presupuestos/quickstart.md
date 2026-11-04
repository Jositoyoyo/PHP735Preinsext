# Quickstart de validación: selección de tasas en presupuestos

## Prerrequisitos

- Feature aprobada e implementada mediante `tasks.md`.
- Dependencias Composer y Jest ya instaladas.
- Contenedor del proyecto disponible si el host no ejecuta PHP 7.3.
- Al menos dos tasas UXXI clasificadas y disponibles para la comprobación
  manual.
- Autorización explícita y entorno recuperable antes de cualquier migración
  Oracle.

## 1. Puerta ordinaria de desarrollo

Desde la raíz del repositorio:

```bash
composer lint:php
composer test:unit
```

Resultado esperado:

- `parallel-lint` no informa errores de sintaxis.
- Todas las pruebas unitarias terminan correctamente.

`composer test:unit` selecciona conjuntamente las suites `Backoffice Unit` y
`Preinsext Unit`. Actualmente puede detenerse en
`SolicitudRegistrationFlowTest.php` porque su doble `TipoCursoRepositoryInMemory`
mantiene una firma legacy. Registrar ese bloqueo sin sustituir el comando por
suites completas y repetir la puerta cuando se corrija en su alcance propio.

## 2. Jest focalizado

Solo porque esta feature modifica JavaScript:

```bash
cd app/backoffice/wwwroot/tests
npm test -- --runTestsByPath tests/presupuestoDraftLinesTest.js
```

Resultado esperado: pasan los escenarios de alta, autocompletado, duplicados,
borrado, catálogo vacío e índices monotónicos.

## 3. Guía manual funcional opcional

Este recorrido sirve como ayuda diagnóstica y no forma parte de la puerta
obligatoria de desarrollo ni de las tareas necesarias para cerrar la feature.

1. Abrir un presupuesto en borrador.
2. Añadir una línea y comprobar que el selector comienza vacío y contiene todas
   las tasas UXXI clasificadas.
3. Seleccionar una tasa y verificar concepto, descripción y precio de solo
   lectura.
4. Cambiar cantidad y guardar; comprobar el importe y los totales.
5. Volver a abrir, cambiar solo cantidad y verificar que la instantánea no se
   refresca por cambios de catálogo.
6. Añadir otra línea e intentar repetir la tasa; el guardado debe quedar
   bloqueado con mensaje claro.
7. Elegir una tasa distinta, guardar y emitir PDF; cálculo, emisión y documento
   deben conservar el comportamiento vigente.

## 4. Comprobaciones manuales opcionales de legacy y estados inválidos

- Abrir un borrador con línea manual: puede verse, pero no guardarse hasta
  seleccionar una tasa.
- Abrir una revisión cuya línea antigua tiene tasa y no concepto: al guardar se
  completa el snapshot si la tasa sigue disponible.
- Retirar la clasificación de una tasa seleccionada en un entorno de prueba y
  volver a guardar: debe exigir otra tasa, sin borrar ni reemplazar la línea.
- Probar con catálogo vacío: debe mostrarse el aviso y ninguna línea activa sin
  tasa puede guardarse.
- Cancelar la edición: no debe modificar el presupuesto.

## 5. Validación Oracle separada y autorizada

Esta sección no forma parte de la puerta ordinaria. Ejecutarla solo con permiso
explícito en un clon o entorno recuperable.

1. Inventariar el contrato vigente de
   `UIMPADM.PKG_PREINSEXT.INSERTAR_LINEA` y los objetos relacionados.
2. Ejecutar `00-preflight.sql` y conservar el resultado.
3. Aplicar, en orden, `01-linea-concepto.sql`,
   `02-insertar-linea-tasa.sql` y `03-validar.sql`.
4. Dentro de una transacción recuperable, insertar dos líneas con tasas
   distintas mediante `insertar_linea_tasa` y verificar sus snapshots.
5. Comprobar que repetir una tasa normalizada en el mismo presupuesto falla y
   que una línea legacy con concepto nulo sigue siendo legible.
6. Revertir la transacción de prueba.
7. En un clon sin snapshots nuevos, probar `rollback.sql` y validar el estado
   anterior.
8. Con al menos un concepto nuevo, comprobar que el rollback guardado aborta
   sin retirar datos ni objetos.

No ejecutar DDL, DML, despliegue o rollback en desarrollo compartido o
producción sin una autorización humana nueva y específica.

## 6. Promoción

La promoción sigue usando la tarea pública de Deployer. Antes de producción,
`deploy:promocionar` debe conservar la puerta completa `quality:check`; no se
duplica ni se reemplaza en este quickstart.
