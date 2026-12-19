-- Fragmento para agregar a la especificacion de PKG_PREINSEXT.
-- Conservar las declaraciones actuales con menos parametros para otros clientes.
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
);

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
);
