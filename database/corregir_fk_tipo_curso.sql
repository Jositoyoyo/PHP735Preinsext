-- Ejecutar manualmente con SQL*Plus o SQLcl en el esquema autorizado.
-- Oracle confirma implicitamente el DDL. Comprobar copias y dependencias antes
-- de ejecutarlo; el script no modifica ni repara registros existentes.
-- Si falla despues de crear PREXT_CURSOS_TIPO_FK2, revisar ambas restricciones
-- antes de reintentar: la restriccion anterior no se elimina hasta el final.
WHENEVER SQLERROR EXIT SQL.SQLCODE

-- Comprobar la definicion actual y que los datos son coherentes, incluido el
-- ano academico, antes de modificar ninguna restriccion.
DECLARE
    v_count NUMBER;
BEGIN
    SELECT COUNT(*) INTO v_count
      FROM all_constraints fk
      JOIN all_cons_columns c1 ON c1.owner = fk.owner AND c1.constraint_name = fk.constraint_name AND c1.position = 1
      JOIN all_cons_columns c2 ON c2.owner = fk.owner AND c2.constraint_name = fk.constraint_name AND c2.position = 2
      JOIN all_constraints pk ON pk.owner = fk.r_owner AND pk.constraint_name = fk.r_constraint_name
      JOIN all_cons_columns p1 ON p1.owner = pk.owner AND p1.constraint_name = pk.constraint_name AND p1.position = 1
      JOIN all_cons_columns p2 ON p2.owner = pk.owner AND p2.constraint_name = pk.constraint_name AND p2.position = 2
     WHERE fk.owner = 'UIMPADM' AND fk.table_name = 'PREXT_CURSOS'
       AND fk.constraint_name = 'PREXT_CURSOS_FK1' AND fk.constraint_type = 'R'
       AND fk.status = 'ENABLED' AND fk.deferrable = 'NOT DEFERRABLE' AND fk.delete_rule = 'NO ACTION'
       AND pk.owner = 'UIMPADM' AND pk.table_name = 'PREXT_TIPOSCURSO' AND pk.constraint_type IN ('P', 'U')
       AND c1.column_name = 'CODNUM' AND c2.column_name = 'TIPO_CODALF'
       AND p1.column_name = 'CODNUM' AND p2.column_name = 'TIPO_CODALF'
       AND NOT EXISTS (SELECT 1 FROM all_cons_columns c3 WHERE c3.owner = fk.owner AND c3.constraint_name = fk.constraint_name AND c3.position = 3)
       AND NOT EXISTS (SELECT 1 FROM all_cons_columns p3 WHERE p3.owner = pk.owner AND p3.constraint_name = pk.constraint_name AND p3.position = 3);
    IF v_count <> 1 THEN
        raise_application_error(-20001, 'La restriccion actual no coincide con la definicion esperada; revisar metadatos.');
    END IF;

    SELECT COUNT(*) INTO v_count
      FROM uimpadm.prext_cursos c
     WHERE c.tipocurso_codnum IS NULL OR c.tipo_codalf IS NULL OR c.any_anyaca IS NULL
        OR NOT EXISTS (SELECT 1 FROM uimpadm.prext_tiposcurso t
                        WHERE t.codnum = c.tipocurso_codnum AND t.tipo_codalf = c.tipo_codalf
                          AND t.any_anyaca = c.any_anyaca);
    IF v_count <> 0 THEN
        raise_application_error(-20002, 'Hay cursos con tipo o ano academico inconsistente: ' || v_count);
    END IF;
END;
/

-- Crear primero la nueva restriccion validada protege frente a un fallo del DDL.
ALTER TABLE uimpadm.prext_cursos ADD CONSTRAINT prext_cursos_tipo_fk2
    FOREIGN KEY (tipocurso_codnum, tipo_codalf)
    REFERENCES uimpadm.prext_tiposcurso (codnum, tipo_codalf) ENABLE VALIDATE;

ALTER TABLE uimpadm.prext_cursos DROP CONSTRAINT prext_cursos_fk1;
