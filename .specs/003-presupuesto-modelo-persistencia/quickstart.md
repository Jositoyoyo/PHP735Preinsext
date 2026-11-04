# Quickstart de validación

## Objetivo

Validar de extremo a extremo que presupuestos opera con el esquema vigente, sin
avisos ni metadatos de línea retirados, con importes exactos y guardado
atómico.

## Prerrequisitos

- PHP compatible con la plataforma `7.3.10` de `composer.json`.
- Dependencias Composer instaladas.
- Node.js y dependencias de `public/backoffice/tests` para Jest.
- Para las comprobaciones manuales: backoffice configurado con una solicitud
  admitida.
- Para compilar PL/SQL: esquema Oracle 19c desechable o de validación y
  autorización humana explícita. No usar el esquema compartido durante esta
  guía sin esa autorización.

## 1. Comprobaciones estáticas dirigidas

Desde la raíz:

```powershell
rg -n "PresupuestoAviso|getAvisos|hasActiveWarnings|prext_presupuesto_avisos" src public/backoffice
rg -n "PresupuestoLineaTipo|PresupuestoLineaOrigen|getTasaUxxiId|getMotivoAjuste|ajustada_manual|motivo_ajuste|tasa_uxxi_id" src public/backoffice
rg -n -i "\b(update|delete)\b" src/backoffice/Infrastructure/Persistence/Oracle/Database/PrextPresupuesto*.php
```

Resultado esperado: ninguna referencia ejecutable obsoleta y ninguna sentencia
SQL directa `UPDATE` o `DELETE` en esas clases. Los nombres de procedimientos o
afirmaciones de pruebas pueden aparecer si no son SQL directo.

## 2. PHPUnit dirigido

```powershell
vendor/bin/phpunit src/tests/Backoffice/Unit/Domain/Presupuesto
vendor/bin/phpunit src/tests/Backoffice/Unit/Application/Presupuesto
vendor/bin/phpunit src/tests/Backoffice/Unit/Infrastructure/Persistence/Oracle/Database/PrextPresupuestosTest.php
vendor/bin/phpunit src/tests/Backoffice/Unit/Presentation/Controller/Presupuesto
vendor/bin/phpunit src/tests/Backoffice/Integration/Presentation
```

Resultado esperado:

- línea reconstituida con ocho atributos;
- borrador vacío y sin avisos;
- subtotal y total exactos, descuentos siempre cero;
- emisión vacía bloqueada y emisión con líneas permitida;
- alta, modificación, ordenación y eliminación de líneas;
- ausencia y conflicto diferenciados;
- secuencia de actualización, borrado e inserción bajo una transacción;
- rollback simulado sin cambios parciales;
- llamadas al paquete y SQL de lectura explícito.

## 3. JavaScript

```powershell
npm --prefix public/backoffice/tests test
```

Resultado esperado: las líneas nuevas reciben índices únicos, una línea
persistida se marca para borrar solo tras confirmación y los campos generados
son exclusivamente los admitidos por el contrato.

## 4. Calidad global

```powershell
composer lint:php
composer analyse
composer cs
composer test
```

Registrar en `.control/changelog/YYYY-MM-DD.md` el resultado real, incluso si una comprobación queda
bloqueada por deuda legacy o por falta de entorno.

## 5. Recorrido manual

1. Abrir una solicitud admitida y crear su borrador.
2. Confirmar que aparece vacío, sin avisos ni descuento visible.
3. Añadir dos líneas, guardar y recargar.
4. Confirmar orden consecutivo e importes `cantidad × precio`.
5. Modificar una línea, eliminar otra y añadir una tercera en el mismo envío.
6. Confirmar que el total coincide con la suma y que no aparece ningún campo de
   tipo, origen, ajuste o descuento.
7. Abrir el mismo borrador en dos sesiones: guardar en la primera y luego en la
   segunda. La segunda debe recibir el mensaje de concurrencia y no sobrescribir.
8. Intentar emitir un borrador vacío: debe rechazarse.
9. Emitir uno con líneas, generar/descargar PDF, crear una revisión y comprobar
   que la copia conserva los valores de línea.
10. Enviar el presupuesto y comprobar el historial del intento.

## 6. Validación Oracle autorizada

1. Revisar el script versionado y su reversión.
2. Desplegar primero en un esquema Oracle 19c desechable.
3. Consultar errores de compilación:

```sql
SELECT name, type, line, position, text
FROM user_errors
WHERE name = 'PKG_PREXT_PRESUPUESTOS'
ORDER BY sequence;
```

4. Verificar los argumentos mediante `USER_ARGUMENTS`.
5. Ejecutar pruebas transaccionales: éxito, identidad inexistente, versión
   obsoleta y fallo durante reinserción; revertir explícitamente los datos de
   prueba.

Resultado esperado: cero errores de compilación, estados de salida correctos y
ningún `COMMIT` interno.
