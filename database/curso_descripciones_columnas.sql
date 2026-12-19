-- Preparacion de almacenamiento para descripciones independientes por curso.
-- No ejecutar hasta disponer de la migracion completa de la vista y del paquete.
-- El DDL de Oracle realiza confirmaciones implicitas; validar en pruebas primero.
ALTER TABLE uimpadm.prext_cursos ADD (
    desc1 VARCHAR2(4000 BYTE),
    desc3 VARCHAR2(4000 BYTE)
);
