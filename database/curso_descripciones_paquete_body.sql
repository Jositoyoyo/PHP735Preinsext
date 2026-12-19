-- Fragmento para agregar al cuerpo de PKG_PREINSEXT.
-- Conservar las implementaciones actuales con menos parametros.
PROCEDURE crear_curso (
    p_ticurso_cod IN NUMBER,
    p_codalf IN VARCHAR2,
    p_nomes IN VARCHAR2,
    p_nomen IN VARCHAR2,
    p_centro IN VARCHAR2,
    p_any_anyaca IN VARCHAR2,
    p_tipo_codalf IN VARCHAR2,
    p_fecha_inicio IN VARCHAR2,
    p_fecha_fin IN VARCHAR2,
    p_numhor IN NUMBER,
    p_num_semanas IN NUMBER,
    p_mes IN NUMBER,
    p_anio IN NUMBER,
    p_desc1 IN VARCHAR2,
    p_desc3 IN VARCHAR2,
    p_codnum OUT NUMBER
) AS
BEGIN
    SELECT NVL(MAX(codnum), 0) + 1 INTO p_codnum FROM prext_cursos;

    INSERT INTO prext_cursos (
        codnum, tipocurso_codnum, codalf, nomid1, nomid3, centro,
        any_anyaca, tipo_codalf, fecha_inicio, fecha_fin, numhor,
        num_semanas, mes, anio, desc1, desc3
    ) VALUES (
        p_codnum, p_ticurso_cod, p_codalf, p_nomes, p_nomen, p_centro,
        p_any_anyaca, p_tipo_codalf, TO_DATE(p_fecha_inicio, 'YYYY-MM-DD'),
        TO_DATE(p_fecha_fin, 'YYYY-MM-DD'), p_numhor, p_num_semanas,
        p_mes, p_anio, p_desc1, p_desc3
    );

    COMMIT;
EXCEPTION
    WHEN OTHERS THEN
        ROLLBACK;
        raise_application_error(-20104, 'Error durante la creacion del curso (' || SQLERRM || ')');
END crear_curso;

PROCEDURE actualizar_curso (
    p_codnum IN NUMBER,
    p_ticurso_cod IN NUMBER,
    p_codalf IN VARCHAR2,
    p_nomes IN VARCHAR2,
    p_nomen IN VARCHAR2,
    p_centro IN VARCHAR2,
    p_any_anyaca IN VARCHAR2,
    p_tipo_codalf IN VARCHAR2,
    p_fecha_inicio IN VARCHAR2,
    p_fecha_fin IN VARCHAR2,
    p_numhor IN NUMBER,
    p_num_semanas IN NUMBER,
    p_mes IN NUMBER,
    p_anio IN NUMBER,
    p_desc1 IN VARCHAR2,
    p_desc3 IN VARCHAR2
) AS
BEGIN
    UPDATE prext_cursos
       SET tipocurso_codnum = p_ticurso_cod,
           codalf = p_codalf,
           nomid1 = p_nomes,
           nomid3 = p_nomen,
           centro = p_centro,
           any_anyaca = p_any_anyaca,
           tipo_codalf = p_tipo_codalf,
           fecha_inicio = TO_DATE(p_fecha_inicio, 'YYYY-MM-DD'),
           fecha_fin = TO_DATE(p_fecha_fin, 'YYYY-MM-DD'),
           numhor = p_numhor,
           num_semanas = p_num_semanas,
           mes = p_mes,
           anio = p_anio,
           desc1 = p_desc1,
           desc3 = p_desc3
     WHERE codnum = p_codnum;

    COMMIT;
EXCEPTION
    WHEN OTHERS THEN
        ROLLBACK;
        raise_application_error(-20105, 'Error durante la actualizacion del curso (' || SQLERRM || ')');
END actualizar_curso;
