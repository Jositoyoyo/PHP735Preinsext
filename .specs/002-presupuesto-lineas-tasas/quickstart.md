# Quickstart de validación

## 1. Pruebas PHP dirigidas

```bash
vendor/bin/phpunit src/tests/Backoffice/Unit/Application/Presupuesto
vendor/bin/phpunit src/tests/Backoffice/Unit/Presentation/Controller/Presupuesto
vendor/bin/phpunit src/tests/Backoffice/Integration/Presentation/Routes/PresupuestoRoutesTest.php
vendor/bin/phpunit src/tests/Backoffice/Integration/Presentation/Bootstrap/PresupuestoRemovedServicesTest.php
vendor/bin/phpunit src/tests/Backoffice/Integration/Presentation/Views/PresupuestoDraftActionsTest.php
```

## 2. Pruebas JavaScript

```bash
cd public/backoffice/tests
npm test -- --runTestsByPath tests/presupuestoDraftLinesTest.js
```

## 3. Calidad PHP

```bash
vendor/bin/parallel-lint src
vendor/bin/phpstan analyse src --level=4 --memory-limit=512M
vendor/bin/phpcs --standard=PSR12 src
```

Si las comprobaciones globales quedan bloqueadas por deuda legacy ajena, repetir
sobre los archivos productivos modificados y documentar ambos resultados.

## 4. Verificaciones funcionales

1. Crear un borrador para una solicitud admitida sin tasas.
2. Confirmar líneas y avisos vacíos, `noches` sin valor y totales cero.
3. Confirmar que no aparece el botón «Recalcular».
4. Confirmar que las dos rutas retiradas no existen.
5. Añadir líneas manuales y guardar.
6. Confirmar que un borrador vacío no puede emitirse.
7. Abrir un presupuesto histórico con línea `TASA`, ajustarla con motivo y
   verificar que conserva origen y referencias.
8. Eliminar una línea histórica `TASA`.

## 5. Comprobación final

```bash
git diff --check
rg -n "RecalculateDraft|PresupuestoRecalculate|PresupuestoCalculator|TasaPresupuestoRepository|recalcular" src
```

La única aparición admisible de nombres de rutas retiradas está en pruebas que
verifican expresamente su ausencia.
