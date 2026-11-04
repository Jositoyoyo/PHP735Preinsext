SET SERVEROUTPUT ON;
WHENEVER SQLERROR EXIT SQL.SQLCODE ROLLBACK;

ALTER TABLE uimpadm.prext_presupuesto_lineas
    ADD concepto_presupuesto VARCHAR2(20);

CREATE UNIQUE INDEX uimpadm.uq_pres_lineas_tasa_norm
    ON uimpadm.prext_presupuesto_lineas (
        CASE
            WHEN concepto_presupuesto IS NOT NULL THEN presupuesto_codnum
        END,
        CASE
            WHEN concepto_presupuesto IS NOT NULL THEN tasa_codnum
        END
    );

PROMPT Columna nullable e indice unico condicionado creados.

