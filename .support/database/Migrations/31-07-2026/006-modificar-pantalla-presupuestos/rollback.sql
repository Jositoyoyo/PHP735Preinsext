SET SERVEROUTPUT ON;
WHENEVER SQLERROR EXIT SQL.SQLCODE ROLLBACK;

PROMPT Rollback guardado de lineas de presupuesto normalizadas.
PROMPT Ejecutar solo en un clon recuperable y con autorizacion explicita.

DECLARE
    l_count NUMBER;
BEGIN
    SELECT COUNT(*) INTO l_count
      FROM uimpadm.prext_presupuesto_lineas
     WHERE concepto_presupuesto IS NOT NULL;

    IF l_count > 0 THEN
        RAISE_APPLICATION_ERROR(
            -20002,
            'Rollback abortado: existen snapshots de concepto'
        );
    END IF;
END;
/

DROP PROCEDURE uimpadm.insertar_linea_tasa;
DROP INDEX uimpadm.uq_pres_lineas_tasa_norm;
ALTER TABLE uimpadm.prext_presupuesto_lineas DROP COLUMN concepto_presupuesto;

PROMPT Rollback completado: no se modifico PKG_PREINSEXT.

