# Investigación: presentación del PDF de presupuestos

## 1. Motor y formato del documento

**Decisión**: conservar Twig y `dompdf/dompdf` 2.0.8, con papel A4 vertical y
codificación UTF-8.

**Justificación**: es el flujo productivo actual, ya genera, almacena, descarga
y envía el binario. La iniciativa cambia presentación, no tecnología ni ciclo
de vida.

**Alternativas consideradas**:

- Sustituir Dompdf: descartado por ampliar alcance y riesgo.
- Generar un PDF estático rellenable: descartado porque el contenido y número de
  líneas son variables.
- Generar el documento desde el navegador: descartado porque la emisión actual
  es transaccional y de servidor.

## 2. Contrato de datos para renderizado

**Decisión**: crear `PresupuestoPdfViewData` y una factoría de aplicación que lo
componga desde `Presupuesto` y `SolicitudDetailReadModel`; el generador recibirá
solo esa proyección.

**Justificación**: el agregado no contiene dirección, horas ni semanas, pero el
detalle existente sí. La proyección evita añadir datos de presentación al
dominio y evita que infraestructura consulte Oracle.

**Alternativas consideradas**:

- Añadir dirección y horas al agregado: descartado porque exigiría persistencia
  y cambiaría el modelo fuera del alcance.
- Consultar la solicitud desde `DompdfPresupuestoGenerator`: descartado porque
  mezcla renderizado y obtención de datos.
- Entregar directamente ambos objetos a Twig: descartado porque desplaza
  agrupación, subtotales y decisiones de fallback a la plantilla.

## 3. Autoridad de cada fuente

**Decisión**: usar la instantánea de `Presupuesto` para número, idioma, curso,
fechas, alojamiento, líneas e importes; usar el detalle de solicitud únicamente
para dirección, país, horas, semanas y como respaldo de fechas nulas.

**Justificación**: el PDF debe representar la versión emitida. Los campos no
persistidos solo pueden completarse desde la solicitud asociada.

**Alternativas consideradas**:

- Tomar todo de la solicitud actual: descartado porque podría divergir del
  presupuesto emitido.
- Ampliar Oracle para snapshot completo: descartado por alcance.
- Omitir dirección, horas y semanas: descartado porque incumple la referencia.

## 4. Agrupación y subtotales

**Decisión**: agrupar en aplicación por los cuatro conceptos aprobados, omitir
grupos vacíos y calcular cada subtotal con `Decimal`. Las líneas legacy con
concepto nulo se proyectarán en Otro sin modificar su snapshot; un código no
nulo desconocido será error.

**Justificación**: `conceptoPresupuesto` ya está en la línea por la feature 006.
Un modelo explícito permite a Twig limitarse a representar, conserva la emisión
de borradores legacy y garantiza que un código inválido no se omita
silenciosamente.

**Alternativas consideradas**:

- Agrupar y sumar en Twig: descartado por introducir lógica y aritmética en
  presentación.
- Consultar nuevamente las tasas: descartado porque la línea contiene el
  snapshot necesario.
- Rechazar líneas legacy con concepto nulo: descartado porque cambiaría la
  capacidad vigente de emitirlas.
- Tratar cualquier código desconocido como Otro: descartado porque ocultaría un
  dato no nulo inválido; el fallback se limita al estado legacy nulo.

## 5. Identidad gráfica

**Decisión**: añadir dos recursos raster JPEG locales, palabra institucional y
símbolo, derivados de la identidad ya incluida; el generador los convertirá a
URI de datos. JPEG permite a Dompdf incrustarlos sin depender de la extensión GD,
que no está instalada en el entorno de ejecución.

**Justificación**: la referencia coloca ambos elementos por separado. Las URI
de datos evitan rutas relativas frágiles y no requieren habilitar acceso remoto
en Dompdf.

**Alternativas consideradas**:

- Usar una URL institucional: descartado por dependencia de red y riesgo de
  ausencia en producción.
- Reutilizar el JPG completo en un solo bloque: descartado porque no reproduce
  la composición aprobada.
- Dibujar el logotipo con CSS: descartado por fidelidad y mantenibilidad.

## 6. Paginación compatible con Dompdf

**Decisión**: usar tablas HTML semánticas con `thead` repetible, filas con
`page-break-inside: avoid` y bloques finales posteriores al último grupo.

**Justificación**: mantiene las cabeceras al continuar, evita partir líneas y
permite a Dompdf paginar sin reducir el documento hasta hacerlo ilegible.

**Alternativas consideradas**:

- Escalar todo a una página: descartado por decisión funcional.
- Crear un anexo: descartado por decisión funcional.
- Calcular manualmente posiciones y páginas: descartado por fragilidad ante
  texto variable.

## 7. Localización y seguridad

**Decisión**: mantener español e inglés mediante las traducciones vigentes y el
escape automático de Twig; no usar contenido remoto ni `raw` para datos.

**Justificación**: `Presupuesto` ya conserva idioma y las vistas actuales son
bilingües. Destinatario, dirección, curso y descripciones son datos externos y
deben escapar HTML.

**Alternativas consideradas**:

- Limitar el nuevo documento a español: descartado por regresión del contrato
  existente.
- Insertar textos directamente en Twig: descartado por duplicación y pérdida de
  localización.
- Permitir HTML en descripciones: descartado por seguridad y ausencia de
  requisito.

## 8. Estrategia de verificación

**Decisión**: combinar unitarias de composición, prueba focalizada Twig/Dompdf y
revisión visual de casos de una y varias páginas renderizados a PNG.

**Justificación**: las unitarias prueban datos y reglas, pero no detectan
recortes, solapamientos ni saltos visuales. La spec exige ambos niveles.

**Alternativas consideradas**:

- Validar solo HTML: descartado porque Dompdf puede interpretar CSS de forma
  distinta.
- Validar solo texto extraído: descartado porque no demuestra fidelidad visual.
- Añadir suites completas: descartado por desproporción; se usa una prueba
  dirigida.

**Limitación observada**: `pdfinfo` y `pdftoppm` no están disponibles en el host
ni en `php735`. La implementación deberá solicitar instalación de Poppler o
registrar una revisión humana en visor PDF; no se afirmará evidencia PNG si la
herramienta continúa ausente.

## 9. Datos y despliegue

**Decisión**: no modificar Oracle. Desplegar y revertir solo aplicación mediante
Deployer.

**Justificación**: todos los datos requeridos ya existen en presupuesto,
líneas y detalle de solicitud. Los PDF históricos son binarios almacenados y no
se regeneran.

**Alternativas consideradas**:

- Añadir snapshots de dirección/horas: descartado por alcance.
- Regenerar históricos: descartado porque alteraría documentos emitidos.
- Ejecutar la migración pendiente de la feature 006 desde esta iniciativa:
  descartado porque T027 exige autorización humana separada.
