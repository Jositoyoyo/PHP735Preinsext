SET SERVEROUTPUT ON;
WHENEVER SQLERROR EXIT SQL.SQLCODE ROLLBACK;

PROMPT Preflight de clasificacion presupuestaria de tasas.
PROMPT Este script es de solo lectura y no modifica datos ni estructura.

DECLARE
    l_count NUMBER;
    l_condition VARCHAR2(4000);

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
    SELECT COUNT(*)
      INTO l_count
      FROM all_objects
     WHERE owner = 'UIMPADM'
       AND object_type = 'TABLE'
       AND object_name = 'PREXT_TASAS';
    assert_count(l_count, 1, 'No existe UIMPADM.PREXT_TASAS');

    SELECT COUNT(*)
      INTO l_count
      FROM all_tab_columns
     WHERE owner = 'UIMPADM'
       AND table_name = 'PREXT_TASAS'
       AND column_name IN ('CONCEPTO_PRESUPUESTO', 'AMBITO_PRESUPUESTO');
    assert_count(l_count, 2, 'Faltan columnas de clasificacion presupuestaria');

    SELECT COUNT(*)
      INTO l_count
      FROM all_constraints
     WHERE owner = 'UIMPADM'
       AND table_name = 'PREXT_TASAS'
       AND constraint_name IN (
           'CK_TASAS_PRES_AMBITO',
           'CK_TASAS_PRES_CLASIFICACION'
       )
       AND constraint_type = 'C';
    assert_count(
        l_count,
        2,
        'Falta CK_TASAS_PRES_AMBITO o CK_TASAS_PRES_CLASIFICACION'
    );

    SELECT search_condition_vc
      INTO l_condition
      FROM all_constraints
     WHERE owner = 'UIMPADM'
       AND table_name = 'PREXT_TASAS'
       AND constraint_name = 'CK_TASAS_PRES_AMBITO';

    IF INSTR(UPPER(l_condition), 'GENERAL') = 0
       OR INSTR(UPPER(l_condition), 'CURSO') = 0
       OR INSTR(UPPER(l_condition), 'TIPO_CURSO') = 0 THEN
        RAISE_APPLICATION_ERROR(
            -20002,
            'CK_TASAS_PRES_AMBITO tiene una definicion no contemplada'
        );
    END IF;

    SELECT COUNT(*)
      INTO l_count
      FROM uimpadm.prext_tasas
     WHERE ambito_presupuesto IS NOT NULL
       AND ambito_presupuesto NOT IN (
           'CURSO',
           'TIPO_CURSO',
           'GENERAL',
           'CEFE',
           'CUCE'
       );
    assert_count(l_count, 0, 'Existen ambitos no contemplados');

    SELECT COUNT(*)
      INTO l_count
      FROM uimpadm.prext_tasas
     WHERE (concepto_presupuesto IS NULL AND ambito_presupuesto IS NOT NULL)
        OR (concepto_presupuesto IS NOT NULL AND ambito_presupuesto IS NULL);
    assert_count(l_count, 0, 'Existen parejas de clasificacion incompletas');

    SELECT COUNT(*)
      INTO l_count
      FROM all_objects
     WHERE owner = 'UIMPADM'
       AND object_name = 'PKG_PREINSEXT'
       AND object_type IN ('PACKAGE', 'PACKAGE BODY')
       AND status = 'VALID';
    assert_count(l_count, 2, 'PKG_PREINSEXT o su cuerpo no estan VALID');

    DBMS_OUTPUT.PUT_LINE('Preflight completado correctamente.');
END;
/

SELECT NVL(ambito_presupuesto, '<NULL>') ambito_presupuesto,
       COUNT(*) total
  FROM uimpadm.prext_tasas
 GROUP BY ambito_presupuesto
 ORDER BY ambito_presupuesto;

SELECT constraint_name,
       status,
       validated,
       search_condition_vc
  FROM all_constraints
 WHERE owner = 'UIMPADM'
   AND table_name = 'PREXT_TASAS'
   AND constraint_name IN (
       'CK_TASAS_PRES_AMBITO',
       'CK_TASAS_PRES_CLASIFICACION'
   )
 ORDER BY constraint_name;
