# Investigación: clasificación presupuestaria al importar tasas

## Fuentes revisadas

- `specs/005-actualizar-importar-tasas/spec.md`.
- Constitución 2.4.0.
- Flujo de presentación, aplicación, dominio y persistencia de tasas UXXI.
- Pruebas PHPUnit y Jest existentes.
- Contratos, modelo y quickstart de la feature 004.
- Migraciones Oracle históricas de tasas y presupuestos.
- Automatización de calidad en Composer y Deployer.

## Decisión 1: ampliar el formulario HTML existente

**Decisión**: incorporar los dos selectores al formulario POST manuscrito de
`_table.html.twig`, sin crear un FormType Symfony.

**Motivo**: el flujo ya gestiona token, contexto y selección directamente en
Twig; los valores deben reiniciarse tras cada GET y no existe estado complejo
que justifique otro formulario.

**Alternativas consideradas**:

- Crear un FormType completo: añade wiring y mezcla dos mecanismos de
  formulario sin beneficio funcional.
- Añadir un formulario separado: separaría la clasificación de la operación
  que debe gobernar.

La etiqueta de importación para el segundo selector será exactamente «Ámbito de
presupuesto». Se añadirá una clave específica para no cambiar «Ámbito de
aplicación» en los formularios manuales existentes.

## Decisión 2: defensa en tres niveles

**Decisión**: usar botón condicionado por JavaScript, atributos HTML `required`
y validación de allowlist en aplicación.

**Motivo**: JavaScript mejora la interacción, HTML aporta validación nativa y
el servidor protege frente a clientes sin JS o peticiones manipuladas.

**Alternativas consideradas**:

- Solo JavaScript: eludible.
- Solo `required`: no rechaza valores fuera del catálogo.
- Solo servidor: correcto, pero permite iniciar confirmaciones incompletas.

## Decisión 3: conservar rutas y seguridad

**Decisión**: mantener GET/POST, autorización de superusuario, CSRF
`authenticate` y patrón redirect/flash.

**Motivo**: el contrato existente ya protege el límite y la feature solo amplía
la entrada de la operación.

**Alternativas consideradas**:

- Nueva ruta o endpoint JSON: fuera de alcance.
- Formulario Symfony nuevo con otro token: rompe el contrato existente.

## Decisión 4: validar antes de UXXI y de la transacción

**Decisión**: el caso de uso validará selección, presencia y pertenencia al
catálogo antes de consultar UXXI o abrir escrituras.

**Motivo**: un error local no debe consumir la integración ni iniciar una
transacción. La aplicación es el límite que recibe datos manipulables.

**Alternativas consideradas**:

- Validar dentro de `importRow`: podría procesar parcialmente y repetir trabajo.
- Confiar en Twig: no protege el contrato HTTP.

## Decisión 5: reutilizar los catálogos de dominio

**Decisión**: validar con `TasaConceptoPresupuesto::isValid()` y
`TasaAmbitoPresupuesto::isValid()`.

**Motivo**: esas clases ya excluyen `SECRETARIA` y reconocen los cuatro
conceptos y tres ámbitos confirmados.

**Alternativas consideradas**:

- Duplicar arrays en el caso de uso: aumenta riesgo de deriva.
- Añadir dependencias o configuración externa: innecesario.

La plantilla mantiene opciones explícitas para asociar cada valor a su clave
traducible; una prueba comprobará que coinciden con el catálogo.

## Decisión 6: clasificación change-aware

**Decisión**: `classifyForBudget()` hará cumplir la pareja, devolverá si cambió
y no alterará la fecha cuando sea idempotente.

**Motivo**: permite combinar sincronización y reclasificación sin guardar ni
contar actualizaciones artificiales.

**Alternativas consideradas**:

- Comparar getters solo en el caso de uso: duplica una regla del agregado.
- Clasificar siempre: convierte repeticiones iguales en actualizaciones.
- Añadir concepto/ámbito a `Tasa::imported()`: contaminaría la creación de
  candidatos durante la búsqueda, donde aún no existe una elección.

## Decisión 7: aplicar dentro de la transacción actual

**Decisión**: clasificar cada tasa inmediatamente antes de su único `save`
dentro del callback transaccional existente.

**Motivo**: alta/sincronización y clasificación forman una sola operación
atómica.

**Alternativas consideradas**:

- Guardar y clasificar después: introduce escritura parcial.
- Segunda transacción: permite estados intermedios.

## Decisión 8: preservar la selectabilidad vigente

**Decisión**: no modificar estados ni selección de la búsqueda; `NEW` y
`CHANGED` siguen seleccionables.

**Motivo**: cambiar qué tasas puede marcar el usuario ampliaría el alcance y
alteraría el comportamiento aprobado en la feature 004.

**Alternativas consideradas**:

- Permitir `UNCHANGED` para reclasificar: sería una capacidad nueva.
- Hacer depender el estado de una clasificación aún no elegida: acopla la
  búsqueda al formulario posterior.

## Decisión 9: corregir la invariante de pareja sin bloquear legacy

**Decisión**: el agregado rechazará parejas parciales, pero la pertenencia a los
catálogos se exigirá en la entrada de importación.

**Motivo**: la pareja es una invariante ya aprobada y probada. Validar el
catálogo durante toda reconstitución podría impedir leer registros históricos
con ámbitos `CURSO` o `TIPO_CURSO`.

**Alternativas consideradas**:

- Validar todos los valores al reconstituir: riesgo de indisponibilidad legacy.
- No corregir el agregado: mantiene una invariante declarada pero incumplida.

## Decisión 10: ajustar el check Oracle de forma compatible

**Decisión**: reemplazar `ck_tasas_pres_ambito` para admitir
`CURSO`, `TIPO_CURSO`, `GENERAL`, `CEFE` y `CUCE`; los dos primeros se conservan
solo por compatibilidad histórica.

**Motivo**: la migración histórica permite únicamente
`CURSO/TIPO_CURSO/GENERAL`, mientras PHP y la spec usan
`CEFE/CUCE/GENERAL`. Sin ajuste, dos opciones funcionales pueden fallar al
persistirse.

**Alternativas consideradas**:

- Convertir valores legacy: no existe regla funcional de correspondencia.
- Permitir solo los tres valores nuevos: puede invalidar datos existentes.
- Ignorar la divergencia: incumple CEFE/CUCE y desplaza el fallo a producción.

No se modifican columnas, índices, procedimientos ni contratos OCI.

## Decisión 11: migración segura y reversible

**Decisión**: crear preflight, cambio focalizado, validación y rollback
condicional bajo la ruta fechada canónica, resuelta con la fecha real de
creación del primer script.

**Motivo**: la constitución exige trazabilidad y reversión para cualquier
cambio Oracle.

**Alternativas consideradas**:

- Editar la migración histórica: prohibido después de aplicada.
- DDL manual sin versionar: incumple la constitución.
- Rollback incondicional: fallaría o perdería compatibilidad si existen
  CEFE/CUCE.

La reversión se demostrará en un clon no productivo: primero la rama que
restaura el check anterior y reaplica el final, y después la rama que aborta sin
cambios cuando existe una fila CEFE/CUCE.

## Decisión 12: pruebas focalizadas y puerta ordinaria de desarrollo

**Decisión**: cubrir dominio, aplicación, HTTP, Twig, JavaScript y rollback
simulado; después ejecutar `composer lint:php`, `composer test:unit` y el Jest
focalizado porque la feature modifica JavaScript.

**Motivo**: la feature atraviesa varios límites y la prueba transaccional actual
no simula un fallo después de escribir.

**Alternativas consideradas**:

- Solo pruebas manuales: insuficientes para manipulación y regresión.
- Solo unitarias de caso de uso: no comprueban contrato visual ni gating.
- Puerta completa con PHPStan, PHPCS, todas las suites, `composer check` y
  `quality:check`: reservada para promoción/producción por su coste durante el
  desarrollo iterativo.

## Incertidumbres resueltas

- **Nuevos datos Oracle**: no; las columnas y parámetros ya existen.
- **Nueva ruta**: no; se amplía el POST actual.
- **FormType Symfony**: no; se conserva el formulario manuscrito.
- **Persistencia por fila**: no; la transacción única existente se reutiliza.
- **Valores válidos**: cuatro conceptos y tres ámbitos definidos en la spec.
- **Valores legacy Oracle**: se conservan sin mostrarlos como opciones.
- **Migración**: sí, únicamente para alinear el check de ámbito.

No quedan aclaraciones técnicas pendientes.
