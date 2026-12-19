-- Fragmento para sustituir las expresiones DESCES y DESCEN en la definicion
-- vigente de VPREXT_CURSOS. Conservar todas las demas columnas y su orden.
COALESCE(c.desces, c.codalf || ' - ' || c.nomid1) AS desces,
COALESCE(c.descen, c.codalf || ' - ' || c.nomid3) AS descen
