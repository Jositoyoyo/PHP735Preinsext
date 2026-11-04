SET SERVEROUTPUT ON;
WHENEVER SQLERROR EXIT SQL.SQLCODE ROLLBACK;

CREATE OR REPLACE PROCEDURE uimpadm.insertar_linea_tasa (
    p_presupuesto_codnum   IN NUMBER,
    p_tasa                 IN NUMBER,
    p_orden                IN VARCHAR2,
    p_concepto_presupuesto IN VARCHAR2,
    p_descripcion          IN VARCHAR2,
    p_cantidad             IN VARCHAR2,
    p_precio               IN VARCHAR2,
    p_importe              IN VARCHAR2
) IS
BEGIN
    INSERT INTO uimpadm.prext_presupuesto_lineas (
        codnum,
        presupuesto_codnum,
        tasa_codnum,
        orden,
        concepto_presupuesto,
        descripcion,
        cantidad,
        precio_unitario,
        importe
    ) VALUES (
        uimpadm.prext_pres_lineas_seq.nextval,
        p_presupuesto_codnum,
        p_tasa,
        p_orden,
        p_concepto_presupuesto,
        p_descripcion,
        p_cantidad,
        to_number(p_precio, '9999999999D99', 'NLS_NUMERIC_CHARACTERS = ''.,'''),
        to_number(p_importe, '9999999999D99', 'NLS_NUMERIC_CHARACTERS = ''.,''')
    );
END insertar_linea_tasa;
/

SHOW ERRORS PROCEDURE uimpadm.insertar_linea_tasa;

