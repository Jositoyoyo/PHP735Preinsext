SET SERVEROUTPUT ON;
WHENEVER SQLERROR EXIT SQL.SQLCODE ROLLBACK;

PROMPT Validacion posterior de lineas de presupuesto normalizadas.
PROMPT Este script es de solo lectura.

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
      FROM all_tab_columns
     WHERE owner = 'UIMPADM'
       AND table_name = 'PREXT_PRESUPUESTO_LINEAS'
       AND column_name = 'CONCEPTO_PRESUPUESTO'
       AND data_type = 'VARCHAR2'
       AND data_length = 20
       AND nullable = 'Y';
    assert_count(l_count, 1, 'CONCEPTO_PRESUPUESTO no tiene la definicion esperada');

    SELECT COUNT(*) INTO l_count
      FROM all_indexes
     WHERE owner = 'UIMPADM'
       AND table_name = 'PREXT_PRESUPUESTO_LINEAS'
       AND index_name = 'UQ_PRES_LINEAS_TASA_NORM'
       AND uniqueness = 'UNIQUE'
       AND status = 'VALID';
    assert_count(l_count, 1, 'UQ_PRES_LINEAS_TASA_NORM no esta VALID');

    SELECT COUNT(*) INTO l_count
      FROM all_objects
     WHERE owner = 'UIMPADM'
       AND object_name = 'INSERTAR_LINEA_TASA'
       AND object_type = 'PROCEDURE'
       AND status = 'VALID';
    assert_count(l_count, 1, 'INSERTAR_LINEA_TASA no esta VALID');

    SELECT COUNT(*) INTO l_count
      FROM all_objects
     WHERE owner = 'UIMPADM'
       AND object_name = 'PKG_PREINSEXT'
       AND object_type IN ('PACKAGE', 'PACKAGE BODY')
       AND status = 'VALID';
    assert_count(l_count, 2, 'PKG_PREINSEXT dejo de estar VALID');

    SELECT COUNT(*) INTO l_count
      FROM (
          SELECT presupuesto_codnum, tasa_codnum
            FROM uimpadm.prext_presupuesto_lineas
           WHERE concepto_presupuesto IS NOT NULL
           GROUP BY presupuesto_codnum, tasa_codnum
          HAVING COUNT(*) > 1
      );
    assert_count(l_count, 0, 'Existen tasas normalizadas duplicadas');

    SELECT COUNT(*) INTO l_count
      FROM uimpadm.prext_presupuesto_lineas
     WHERE concepto_presupuesto IS NULL;
    DBMS_OUTPUT.PUT_LINE('Lineas legacy legibles: ' || l_count);
    DBMS_OUTPUT.PUT_LINE('Validacion posterior completada correctamente.');
END;
/

SELECT position, argument_name, data_type, in_out
  FROM all_arguments
 WHERE owner = 'UIMPADM'
   AND object_name = 'INSERTAR_LINEA_TASA'
   AND package_name IS NULL
   AND data_level = 0
 ORDER BY sequence;

