SET SERVEROUTPUT ON;
WHENEVER SQLERROR EXIT SQL.SQLCODE ROLLBACK;

PROMPT Reparar el prerrequisito CK_TASAS_PRES_CLASIFICACION.
PROMPT Ejecutar solo cuando el preflight autorizado confirme su ausencia.

DECLARE
    l_count NUMBER;
BEGIN
    SELECT COUNT(*)
      INTO l_count
      FROM all_constraints
     WHERE owner = 'UIMPADM'
       AND table_name = 'PREXT_TASAS'
       AND constraint_name = 'CK_TASAS_PRES_CLASIFICACION';

    IF l_count = 0 THEN
        EXECUTE IMMEDIATE '
            ALTER TABLE uimpadm.prext_tasas
            ADD CONSTRAINT ck_tasas_pres_clasificacion CHECK (
                (concepto_presupuesto IS NULL AND ambito_presupuesto IS NULL)
                OR
                (concepto_presupuesto IS NOT NULL AND ambito_presupuesto IS NOT NULL)
            ) ENABLE VALIDATE
        ';
        DBMS_OUTPUT.PUT_LINE('CK_TASAS_PRES_CLASIFICACION creado.');
    ELSIF l_count = 1 THEN
        DBMS_OUTPUT.PUT_LINE('CK_TASAS_PRES_CLASIFICACION ya existe; sin cambios.');
    ELSE
        RAISE_APPLICATION_ERROR(
            -20000,
            'Estado inesperado de CK_TASAS_PRES_CLASIFICACION'
        );
    END IF;
END;
/
