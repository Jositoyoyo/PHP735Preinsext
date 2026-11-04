# Plan de implementación: presupuestos inicialmente vacíos

**Feature**: `002-presupuesto-lineas-tasas`
**Fecha**: 2026-07-28
**Spec**: `specs/002-presupuesto-lineas-tasas/spec.md`

## Resumen

Se simplifica `CreateDraftPresupuestoUseCase` para construir el agregado con la
instantánea de la solicitud y colecciones vacías. Se retira verticalmente el
recálculo automático y toda infraestructura exclusiva que quede sin
consumidores. La persistencia y edición de presupuestos históricos no cambian.

## Comprobación constitucional

- La modificación está descrita en la feature 002.
- Se mantiene PHP 7.3/7.4 y Symfony 5.4.
- Se conservan las capas y los contratos públicos no retirados expresamente.
- No se introduce SQL, DDL, migraciones ni dependencias.
- Cada archivo afectado se vincula a una tarea.

## Diseño

### Creación

`CreateDraftPresupuestoUseCase` conservará:

1. Consulta de solicitud presupuestable.
2. Validación de estado admitido.
3. Detección de borrador activo.
4. Creación del snapshot con `noches=null`.
5. Creación del agregado con líneas y avisos vacíos.
6. Guardado transaccional.

El constructor dependerá solo de:

- `SolicitudPresupuestableRepositoryInterface`.
- `PresupuestoRepositoryInterface`.
- `TransactionManagerInterface`.

### Retirada del recálculo

Se eliminan:

- Rutas `recalcular-vista-previa` y `recalcular`.
- Botón y vistas de recálculo.
- `PresupuestoRecalculateController`.
- `RecalculateDraftPresupuestoUseCase`.
- `PresupuestoCalculator` y su resultado.
- `TasaPresupuestoRepositoryInterface` y su implementación Oracle.
- Políticas de semanas y alojamiento usadas únicamente por el calculador.
- Registros, pruebas y traducciones sin consumidores.
- Consulta `PrextTasas::findClassifiedByAcademicYear()`, exclusiva del puerto
  eliminado.

### Compatibilidad histórica

No se modifica el modelo persistido ni el mapeo de `PresupuestoLinea`.
`UpdateDraftPresupuestoUseCase` seguirá:

- conservando `tasaId`, `tasaUxxiId`, código y origen `TASA`;
- exigiendo motivo cuando una línea automática se ajusta;
- permitiendo eliminar una línea automática histórica.

## Contratos

- Se conserva `POST /solicitudes/{solicitudId}/presupuesto/borrador`.
- Se conservan sus respuestas y redirecciones actuales.
- Dejan de existir:
  - `POST /presupuestos/{id}/recalcular-vista-previa`;
  - `POST /presupuestos/{id}/recalcular`.

El detalle HTTP está en
`contracts/presupuesto-borrador-http.md`.

## Estrategia de pruebas

- PHPUnit del caso de uso de creación.
- PHPUnit del dominio para bloqueo de emisión.
- PHPUnit de actualización para líneas históricas.
- Prueba de rutas retiradas.
- Prueba de plantilla sin acción de recálculo.
- Prueba de configuración del contenedor sin servicios retirados.
- Jest de edición dinámica de líneas.
- Sintaxis PHP, PHPStan nivel 4 y PHPCS PSR-12 sobre el alcance.
- Búsqueda final de referencias huérfanas y `git diff --check`.

## Despliegue y reversión

No requiere migración. El despliegue sustituye código y configuración de
rutas/servicios. La reversión consiste en restaurar esos archivos; los datos no
necesitan transformación en ninguna dirección.

## Riesgos y mitigaciones

| Riesgo | Mitigación |
|---|---|
| Referencia residual a una clase eliminada | búsqueda estática y prueba del contenedor |
| Ruta o botón todavía accesible | pruebas de rutas y plantilla |
| Regresión sobre líneas históricas | pruebas de ajuste y eliminación `TASA` |
| Borrador vacío emitible | prueba de dominio `issue_blocked` |
| Daño al CRUD de tasas | no modificar sus contratos, repositorios ni rutas |

## Excepciones constitucionales

Ninguna.
