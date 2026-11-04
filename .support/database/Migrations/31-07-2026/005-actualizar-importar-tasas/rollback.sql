SET SERVEROUTPUT ON;
WHENEVER SQLERROR EXIT SQL.SQLCODE ROLLBACK;

PROMPT Rollback condicional de CK_TASAS_PRES_AMBITO.
PROMPT Este script aborta antes del DDL si existen valores CEFE o CUCE.

DECLARE
    l_count NUMBER;
BEGIN
    SELECT COUNT(*)
      INTO l_count
      FROM uimpadm.prext_tasas
     WHERE ambito_presupuesto IS NOT NULL
       AND ambito_presupuesto NOT IN ('CURSO', 'TIPO_CURSO', 'GENERAL');

    IF l_count <> 0 THEN
        RAISE_APPLICATION_ERROR(
            -20020,
            'Rollback cancelado: existen ambitos incompatibles con el check anterior'
        );
    END IF;
END;
/

ALTER TABLE uimpadm.prext_tasas
    DROP CONSTRAINT ck_tasas_pres_ambito;

ALTER TABLE uimpadm.prext_tasas
    ADD CONSTRAINT ck_tasas_pres_ambito CHECK (
        ambito_presupuesto IS NULL
        OR ambito_presupuesto IN ('CURSO', 'TIPO_CURSO', 'GENERAL')
    ) ENABLE VALIDATE;

PROMPT Constraint CK_TASAS_PRES_AMBITO restaurado.
