# Contrato HTTP y de presentación

La feature conserva las rutas existentes y amplía la entrada del POST de
importación.

## Búsqueda UXXI

**Ruta**: `GET /tasas/importar`

Se conserva el contrato de la feature 004:

- año académico obtenido del contexto de sesión;
- curso recibido como filtro;
- autorización de superusuario;
- candidatos con sus estados y selection IDs.

Cuando existen candidatos seleccionables, la vista muestra el formulario de
importación con concepto y ámbito inicialmente vacíos. Ningún valor se recupera
de una operación anterior.

## Importación UXXI

**Ruta**: `POST /tasas/importar-uxxi`

### Entrada

| Parámetro | Obligatorio | Regla |
|---|---:|---|
| `_token` | Sí | CSRF válido para `authenticate` |
| `curso_codigo` | Sí | Coincide con la búsqueda vigente |
| `anyo_academico` | Sí | Coincide con el contexto vigente |
| `selected[]` | Sí | Uno o más selection IDs vigentes |
| `concepto_presupuesto` | Sí | Catálogo de conceptos de importación |
| `ambito_presupuesto` | Sí | Catálogo de ámbitos de importación |

### Catálogo de concepto

- `MATRICULA`
- `ALOJAMIENTO`
- `DIA_EXTRA`
- `OTRO`

### Catálogo de ámbito

- `CEFE`
- `CUCE`
- `GENERAL`

Los valores legacy `CURSO` y `TIPO_CURSO` pueden conservarse en datos
históricos, pero no son entradas válidas para este contrato.

### Orden de validación

1. Usuario autenticado por el flujo global.
2. Usuario superadministrador.
3. Token CSRF válido.
4. Año y curso válidos.
5. Selección no vacía.
6. Concepto presente y perteneciente al catálogo.
7. Ámbito presente y perteneciente al catálogo.
8. Cada selection ID existe en la búsqueda actual.
9. Ningún candidato seleccionado es ambiguo, inválido o inconsistente.
10. El lote completo es válido antes de escribir.

Los pasos 1 a 3 pertenecen a presentación. El resto se valida en aplicación;
las reglas de candidatos UXXI permanecen como en la feature 004.

### Resultados

#### Éxito

- Todas las tasas se crean o sincronizan dentro de una única transacción.
- Todas reciben la misma pareja.
- El redirect conserva año y curso para repetir la búsqueda.
- Concepto y ámbito vuelven a mostrarse vacíos tras el redirect.
- El flash mantiene el resumen de leídas, creadas, actualizadas, sin cambios y
  errores.

#### Error funcional

Se rechaza sin consultar o escribir cuando corresponda:

- selección vacía;
- concepto ausente;
- concepto fuera del catálogo;
- ámbito ausente;
- ámbito fuera del catálogo.

Los errores UXXI vigentes también rechazan el lote completo.

#### Error técnico

Una excepción durante la escritura revierte todas las tasas y devuelve el
mensaje técnico existente sin exponer datos sensibles.

## Contrato visual

El formulario de resultados contiene:

```text
[tabla y selección de tasas]

Concepto de presupuesto [Seleccione…]
Ámbito de presupuesto   [Seleccione…]
                        [Importar seleccionadas]
```

- Ambos `<select>` tienen `required`.
- La primera opción tiene valor vacío y no representa «Sin clasificar».
- El botón comienza deshabilitado.
- Con JavaScript solo se habilita al existir una fila marcada y dos valores no
  vacíos.
- Sin JavaScript, HTML y servidor mantienen la obligatoriedad.

## Seguridad y compatibilidad

- No cambian rutas ni métodos HTTP.
- Se conserva autorización de superusuario en GET y POST.
- Se conserva CSRF `authenticate`.
- Twig mantiene escape automático y la confirmación conserva `e('js')`.
- El controlador no acepta la clasificación antes de superar autorización y
  CSRF.
- No se envían valores de clasificación a UXXI.
