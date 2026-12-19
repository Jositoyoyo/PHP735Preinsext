 PROCEDURE crear_curso (
        p_ticurso_cod    IN    NUMBER,
        p_codalf         IN    VARCHAR2,
        p_nomes          IN    VARCHAR2,
        p_nomen          IN    VARCHAR2,
        p_centro         IN    VARCHAR2,
        p_any_anyaca     IN    VARCHAR2,
        p_tipo_codalf    IN    VARCHAR2,
        p_fecha_inicio   IN    VARCHAR2,
        p_fecha_fin      IN    VARCHAR2,
        p_numhor         IN    NUMBER,
        p_num_semanas    IN    NUMBER,
        p_mes            IN    NUMBER,
        p_anio           IN    NUMBER,
        p_codnum         OUT   NUMBER
    ) AS
    BEGIN
        SELECT
            nvl(MAX(codnum), 0) + 1
        INTO p_codnum
        FROM
            prext_cursos;

        INSERT INTO prext_cursos (
            codnum,
            tipocurso_codnum,
            codalf,
            nomid1,
            nomid3,
            centro,
            any_anyaca,
            tipo_codalf,
            fecha_inicio,
            fecha_fin,
            numhor,
            num_semanas,
            mes,
            anio
        ) VALUES (
            p_codnum,
            p_ticurso_cod,
            p_codalf,
            p_nomes,
            p_nomen,
            p_centro,
            p_any_anyaca,
            p_tipo_codalf,
            to_date(p_fecha_inicio, 'YYYY-MM-DD'),
            to_date(p_fecha_fin, 'YYYY-MM-DD'),
            p_numhor,
            p_num_semanas,
            p_mes,
            p_anio
        );

        COMMIT;
    EXCEPTION
        WHEN OTHERS THEN
            ROLLBACK;
            raise_application_error(-20104, 'Error durante la creacion del curso ('
                                            || sqlerrm
                                            || ')');
    END crear_curso;