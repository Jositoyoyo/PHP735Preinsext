
-----------------------------------
Urgentes
-----------------------------------

- vincular tipo curso al año academico
- revisar como se vinculan semanas y horas.

- probar a subir a PRO
- probar en PRE y PRO todo el flujo completo

- documentar pasos
- mergear ramas y copiar a mi pc ambos proyectos claro

- cambiar tipo curso longitudes, validaciones





REvisar en pre y pro =>
Modificaicones en la base de datos


tablas modificaciones :
PREXT_TIPOSCURSO =>
He añadido la columna ANY_ANYACA con una restriccionde FK hacia periodos

PREXT_CURSOS =>
eliminar restricion TIPOSCURSO_PK
añadir restriccion TIPOCURSO_CODNUM hacia tipo cursos
He eliminado la primary key codalf

PREXT_SOLICITUDES =>
he modifcado la relacion con PREXT_CURSOS, ahora solo por el codnum

PREXT_MESES, PREXT_SEMANAS
he borrado en ambas la columna desc2

vistas modificaciones :
VPREXT_TIPOCURSO =>
He añadido la columna ANY_ANYACA 

paquete pkg_preinsext
crear_tipo_curso =>
 he añadido el parametros p_any_anyaca


