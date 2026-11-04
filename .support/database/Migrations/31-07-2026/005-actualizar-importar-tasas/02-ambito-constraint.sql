SET SERVEROUTPUT ON;
WHENEVER SQLERROR EXIT SQL.SQLCODE ROLLBACK;

PROMPT Sustituir el catalogo Oracle de ambitos de tasas.
PROMPT Ejecutar solo despues de completar 01-preflight.sql.

ALTER TABLE uimpadm.prext_tasas
    DROP CONSTRAINT ck_tasas_pres_ambito;

ALTER TABLE uimpadm.prext_tasas
    ADD CONSTRAINT ck_tasas_pres_ambito CHECK (
        ambito_presupuesto IS NULL
        OR ambito_presupuesto IN (
            'CURSO',
            'TIPO_CURSO',
            'GENERAL',
            'CEFE',
            'CUCE'
        )
    ) ENABLE VALIDATE;

PROMPT Constraint CK_TASAS_PRES_AMBITO actualizado.
