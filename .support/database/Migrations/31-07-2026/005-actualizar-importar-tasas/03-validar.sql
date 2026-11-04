SET SERVEROUTPUT ON;
WHENEVER SQLERROR EXIT SQL.SQLCODE ROLLBACK;

DECLARE
    l_count NUMBER;
    l_condition VARCHAR2(4000);
BEGIN
    SELECT COUNT(*)
      INTO l_count
      FROM all_tab_columns
     WHERE owner = 'UIMPADM'
       AND table_name = 'PREXT_TASAS'
       AND column_name IN ('CONCEPTO_PRESUPUESTO', 'AMBITO_PRESUPUESTO');

    IF l_count <> 2 THEN
        RAISE_APPLICATION_ERROR(-20010, 'Faltan columnas de clasificacion presupuestaria');
    END IF;

    SELECT COUNT(*)
      INTO l_count
      FROM all_constraints
     WHERE owner = 'UIMPADM'
       AND table_name = 'PREXT_TASAS'
       AND constraint_name IN (
           'CK_TASAS_PRES_AMBITO',
           'CK_TASAS_PRES_CLASIFICACION'
       )
       AND status = 'ENABLED'
       AND validated = 'VALIDATED';

    IF l_count <> 2 THEN
        RAISE_APPLICATION_ERROR(-20011, 'Restricciones de clasificacion incompletas');
    END IF;

    SELECT search_condition_vc
      INTO l_condition
      FROM all_constraints
     WHERE owner = 'UIMPADM'
       AND table_name = 'PREXT_TASAS'
       AND constraint_name = 'CK_TASAS_PRES_AMBITO';

    IF INSTR(UPPER(l_condition), 'CURSO') = 0
       OR INSTR(UPPER(l_condition), 'TIPO_CURSO') = 0
       OR INSTR(UPPER(l_condition), 'GENERAL') = 0
       OR INSTR(UPPER(l_condition), 'CEFE') = 0
       OR INSTR(UPPER(l_condition), 'CUCE') = 0 THEN
        RAISE_APPLICATION_ERROR(-20012, 'Catalogo final de ambitos incompleto');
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

    IF l_count <> 0 THEN
        RAISE_APPLICATION_ERROR(-20013, 'Existen ambitos fuera del catalogo final');
    END IF;

    SELECT COUNT(*)
      INTO l_count
      FROM uimpadm.prext_tasas
     WHERE (concepto_presupuesto IS NULL AND ambito_presupuesto IS NOT NULL)
        OR (concepto_presupuesto IS NOT NULL AND ambito_presupuesto IS NULL);

    IF l_count <> 0 THEN
        RAISE_APPLICATION_ERROR(-20014, 'Existen parejas de clasificacion incompletas');
    END IF;

    SELECT COUNT(*)
      INTO l_count
      FROM all_objects
     WHERE owner = 'UIMPADM'
       AND object_name = 'PKG_PREINSEXT'
       AND object_type IN ('PACKAGE', 'PACKAGE BODY')
       AND status = 'VALID';

    IF l_count <> 2 THEN
        RAISE_APPLICATION_ERROR(-20015, 'PKG_PREINSEXT o su cuerpo no estan VALID');
    END IF;

    DBMS_OUTPUT.PUT_LINE('Validacion final completada correctamente.');
END;
/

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
