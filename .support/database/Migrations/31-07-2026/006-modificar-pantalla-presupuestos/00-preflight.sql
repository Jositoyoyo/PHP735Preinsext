SET SERVEROUTPUT ON;
WHENEVER SQLERROR EXIT SQL.SQLCODE ROLLBACK;

PROMPT Preflight de lineas de presupuesto normalizadas.
PROMPT Este script es de solo lectura y no modifica datos ni estructura.

DECLARE
    l_count NUMBER;

    PROCEDURE assert_count (
        p_actual IN NUMBER,
        p_expected IN NUMBER,
        p_message IN VARCHAR2
    ) IS
    BEGIN
        IF p_actual <> p_expected THEN
            RAISE_APPLICATION_ERROR(-20001, p_message);
        END IF;
    END;
BEGIN
    SELECT COUNT(*) INTO l_count
      FROM all_tables
     WHERE owner = 'UIMPADM'
       AND table_name = 'PREXT_PRESUPUESTO_LINEAS';
    assert_count(l_count, 1, 'No existe UIMPADM.PREXT_PRESUPUESTO_LINEAS');

    SELECT COUNT(*) INTO l_count
      FROM all_tab_columns
     WHERE owner = 'UIMPADM'
       AND table_name = 'PREXT_PRESUPUESTO_LINEAS'
       AND column_name = 'TASA_CODNUM';
    assert_count(l_count, 1, 'No existe TASA_CODNUM');

    SELECT COUNT(*) INTO l_count
      FROM all_constraints
     WHERE owner = 'UIMPADM'
       AND table_name = 'PREXT_PRESUPUESTO_LINEAS'
       AND constraint_name = 'FK_PRES_LINEAS_TASA'
       AND constraint_type = 'R'
       AND status = 'ENABLED';
    assert_count(l_count, 1, 'FK_PRES_LINEAS_TASA no esta habilitada');

    SELECT COUNT(*) INTO l_count
      FROM all_sequences
     WHERE sequence_owner = 'UIMPADM'
       AND sequence_name = 'PREXT_PRES_LINEAS_SEQ';
    assert_count(l_count, 1, 'No existe PREXT_PRES_LINEAS_SEQ');

    SELECT COUNT(*) INTO l_count
      FROM all_procedures
     WHERE owner = 'UIMPADM'
       AND object_name = 'PKG_PREINSEXT'
       AND procedure_name = 'INSERTAR_LINEA';
    assert_count(l_count, 1, 'No existe PKG_PREINSEXT.INSERTAR_LINEA');

    SELECT COUNT(*) INTO l_count
      FROM all_arguments
     WHERE owner = 'UIMPADM'
       AND package_name = 'PKG_PREINSEXT'
       AND object_name = 'INSERTAR_LINEA'
       AND data_level = 0
       AND argument_name IN (
           'P_PRESUPUESTO_CODNUM', 'P_TASA', 'P_ORDEN', 'P_DESCRIPCION',
           'P_CANTIDAD', 'P_PRECIO', 'P_IMPORTE'
       );
    assert_count(l_count, 7, 'Firma inesperada de PKG_PREINSEXT.INSERTAR_LINEA');

    SELECT COUNT(*) INTO l_count
      FROM all_tab_columns
     WHERE owner = 'UIMPADM'
       AND table_name = 'PREXT_PRESUPUESTO_LINEAS'
       AND column_name = 'CONCEPTO_PRESUPUESTO';
    assert_count(l_count, 0, 'CONCEPTO_PRESUPUESTO ya existe; revisar estado');

    SELECT COUNT(*) INTO l_count
      FROM all_indexes
     WHERE owner = 'UIMPADM'
       AND index_name = 'UQ_PRES_LINEAS_TASA_NORM';
    assert_count(l_count, 0, 'UQ_PRES_LINEAS_TASA_NORM ya existe; revisar estado');

    SELECT COUNT(*) INTO l_count
      FROM all_objects
     WHERE owner = 'UIMPADM'
       AND object_name = 'INSERTAR_LINEA_TASA'
       AND object_type = 'PROCEDURE';
    assert_count(l_count, 0, 'INSERTAR_LINEA_TASA ya existe; revisar estado');

    DBMS_OUTPUT.PUT_LINE('Preflight completado correctamente.');
END;
/

SELECT position, argument_name, data_type, in_out
  FROM all_arguments
 WHERE owner = 'UIMPADM'
   AND package_name = 'PKG_PREINSEXT'
   AND object_name = 'INSERTAR_LINEA'
   AND data_level = 0
 ORDER BY sequence;

