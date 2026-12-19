# Descripciones independientes de cursos

La aplicacion necesita las columnas, la vista y las sobrecargas del paquete
antes de utilizar las nuevas llamadas. Los fragmentos del paquete y de la
vista no son scripts ejecutables por separado: deben incorporarse a las
definiciones completas vigentes, sin eliminar otros procedimientos ni cambiar
las firmas antiguas.

1. En un entorno de pruebas autorizado, obtener las definiciones completas de
   la vista y de la especificacion y el cuerpo de `PKG_PREINSEXT`, y comprobar
   que coinciden con las definiciones proporcionadas para este cambio.
2. Aplicar `curso_descripciones_columnas.sql`. El DDL confirma implicitamente.
3. En la vista, sustituir unicamente las expresiones de `desces` y `descen` por
   las de `curso_descripciones_vista.sql`, conservando las demas columnas, su
   orden, filtros y relaciones. Asi los registros antiguos siguen mostrando el
   codigo y el nombre, mientras no tengan texto propio.
4. Agregar `curso_descripciones_paquete_spec.sql` a la especificacion y
   `curso_descripciones_paquete_body.sql` al cuerpo, conservando las firmas e
   implementaciones previas. Compilar y comprobar que ambos objetos son validos.
5. Probar ambas firmas anteriores y las nuevas, incluyendo lectura tras crear y
   actualizar, textos diferentes por idioma, y la vista de cursos anteriores.
   Verificar tambien que las llamadas PHP usan fechas ISO y que se muestran los
   errores si falla la escritura. Solo despues desplegar la aplicacion.

Los procedimientos nuevos conservan la gestion de transacciones y la generacion
de identificadores de los procedimientos existentes proporcionados. Este cambio
no repara posibles concurrencias previas de `MAX(codnum) + 1`. No ejecutar la
migracion ni pruebas de escritura en recursos no autorizados.
