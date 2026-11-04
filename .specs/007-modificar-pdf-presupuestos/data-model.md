# Modelo de datos: presentación del PDF de presupuestos

## Alcance

La feature no crea ni modifica datos persistidos. Define proyecciones efímeras
de solo lectura para separar la composición del documento del agregado de
presupuesto y de Twig.

## Fuentes existentes

### Presupuesto

Fuente autoritativa para:

- identificador de solicitud;
- número y versión;
- idioma y año académico;
- nombre y correo del destinatario;
- curso y alojamiento guardados en la instantánea;
- fechas de curso y alojamiento;
- fecha de emisión;
- líneas, orden, conceptos e importes;
- subtotal y total general.

La composición no puede mutar el presupuesto ni recalcular su total.

### Detalle de solicitud

Fuente complementaria para:

- domicilio;
- código postal;
- provincia o localidad disponible;
- país de domicilio;
- número de horas del curso;
- número de semanas del curso;
- respaldo de fechas cuando la instantánea del presupuesto sea nula.

El detalle debe corresponder al `solicitudId` del presupuesto. Su ausencia
impide construir el documento y hace fallar la emisión sin cambios parciales.

### Línea de presupuesto

Cada línea aporta:

- orden;
- concepto presupuestario;
- descripción;
- cantidad;
- precio unitario;
- importe.

Se admiten `MATRICULA`, `ALOJAMIENTO`, `DIA_EXTRA` y `OTRO`. Una clasificación
nula legacy se proyecta en Otro sin persistir ese fallback. Un código no nulo
desconocido es un error de composición, nunca una línea omitida.

## Proyecciones nuevas

### PresupuestoPdfViewData

Contrato raíz e inmutable entregado al generador.

| Campo conceptual | Tipo | Origen | Regla |
|---|---|---|---|
| locale | `es` o `en` | Presupuesto | Conserva el idioma vigente |
| numero | texto | Presupuesto | Obligatorio después de emitir |
| version | entero positivo representado como texto | Presupuesto | Conserva la versión emitida |
| fechaEmision | fecha | Presupuesto | Obligatoria para el documento |
| anyoAcademico | `AAAA-AA` | Presupuesto | Se muestra junto al curso |
| destinatarioNombre | texto | Presupuesto | Se escapa en Twig |
| destinatarioDireccion | lista de líneas | Solicitud | Omite líneas vacías, no inventa valores |
| cursoCodigo | texto opcional | Presupuesto | Mantiene snapshot |
| cursoNombre | texto opcional | Presupuesto | Mantiene snapshot |
| fechaInicioCurso | fecha opcional | Presupuesto/solicitud | Presupuesto tiene prioridad |
| fechaFinCurso | fecha opcional | Presupuesto/solicitud | Presupuesto tiene prioridad |
| numeroHoras | entero positivo opcional | Solicitud | Solo perfil Matrícula |
| numeroSemanas | entero positivo opcional | Solicitud | Solo perfil Matrícula |
| fechaEntradaAlojamiento | fecha opcional | Presupuesto/solicitud | Presupuesto tiene prioridad |
| fechaSalidaAlojamiento | fecha opcional | Presupuesto/solicitud | Presupuesto tiene prioridad |
| secciones | lista no vacía | Factoría | Solo categorías presentes |
| total | decimal de dos posiciones | Presupuesto | No se recalcula en Twig |
| moneda | código | Presupuesto | Actualmente EUR |

### PresupuestoPdfSectionViewData

Representa una categoría visible.

| Campo conceptual | Tipo | Regla |
|---|---|---|
| codigo | enum funcional | Uno de los cuatro conceptos aprobados |
| tituloKey | clave de traducción | No contiene texto dependiente de idioma |
| perfilColumnas | enum de presentación | `matricula`, `fechas_importe` u `importe` |
| lineas | lista no vacía | Ordenada por `orden`, sin duplicados |
| subtotal | decimal de dos posiciones | Suma exacta de importes de la sección |
| fechas | rango opcional | Curso para Matrícula; alojamiento para Alojamiento/Día extra |
| numeroHoras | entero positivo opcional | Solo Matrícula |
| numeroSemanas | entero positivo opcional | Solo Matrícula |

Correspondencia de perfiles:

| Concepto | Perfil | Columnas visibles |
|---|---|---|
| Matrícula | `matricula` | Concepto, Fechas, Nº horas, Nº semanas, Importe curso |
| Alojamiento | `fechas_importe` | Concepto, Fechas, Importe |
| Día extra | `fechas_importe` | Concepto, Fechas, Importe |
| Otro | `importe` | Concepto, Importe |

### PresupuestoPdfLineViewData

Representa una línea dentro de una sección.

| Campo conceptual | Tipo | Regla |
|---|---|---|
| orden | entero positivo | Conserva el orden del presupuesto |
| descripcion | texto | Obligatoria y escapada |
| importe | decimal de dos posiciones | Copia del snapshot de línea |
| muestraContexto | booleano | Verdadero solo en la primera línea de Matrícula |

Cantidad y precio unitario permanecen disponibles en el agregado pero no se
añaden como columnas porque los perfiles visibles acordados no los solicitan.

## Relaciones

```text
Presupuesto (1)
├── usa (1) SolicitudDetailReadModel, por solicitudId
└── proyecta (1) PresupuestoPdfViewData
    └── contiene (1..4) PresupuestoPdfSectionViewData
        └── contiene (1..N) PresupuestoPdfLineViewData
```

Cada línea original aparece en una sola sección. La suma de subtotales debe ser
igual al total del presupuesto porque no existen descuentos funcionales.

## Reglas de composición

1. Exigir número y fecha de emisión.
2. Exigir que el detalle pertenezca a la solicitud del presupuesto.
3. Recorrer líneas por orden y resolver exactamente una sección por concepto.
4. Proyectar en Otro las líneas legacy con concepto nulo, sin mutarlas.
5. Rechazar códigos no nulos desconocidos.
6. Omitir secciones sin líneas.
7. Calcular subtotales con `Decimal`.
8. Comprobar que la suma de subtotales coincide con el total vigente.
9. Construir la dirección omitiendo componentes vacíos y sin mostrar
   separadores huérfanos.
10. Formatear fechas, moneda y traducciones únicamente durante renderizado.

## Estados y persistencia

Las proyecciones no tienen ciclo de vida persistido. Se crean después de que el
presupuesto pasa a Emitido dentro de la transacción y se descartan tras generar
el binario. El único resultado almacenado continúa siendo el PDF final asociado
a la versión.

## Impacto Oracle

Ninguno. No hay DDL, DML, consultas nuevas, migración ni rollback de datos.
