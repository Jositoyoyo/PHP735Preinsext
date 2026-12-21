-- Revisar y aplicar en Oracle antes de usar la referencia por codnum.
-- Conserva las columnas existentes y añade el identificador de tipo al final.
CREATE OR REPLACE VIEW uimpadm.vprext_cursos AS
SELECT
    c.codnum,
    c.any_anyaca,
    c.codalf,
    c.nomid1 AS nomes,
    c.nomid3 AS nomen,
    c.desc1 AS desces,
    c.desc3 AS descen,
    c.centro,
    c.fecha_inicio,
    c.fecha_fin,
    c.numhor,
    c.num_semanas,
    c.mes,
    c.anio,
    c.activo,
    s.desc1 AS semana_desces,
    s.desc3 AS semana_descen,
    m.desc1 AS mes_desces,
    m.desc3 AS mes_descen,
    t.nom1 AS tipo_desces,
    t.nom3 AS tipo_descen,
    t.tipo_codalf,
    c.tipocurso_codnum
FROM uimpadm.prext_cursos c,
     uimpadm.prext_semanas s,
     uimpadm.prext_meses m,
     uimpadm.prext_tiposcurso t
WHERE c.num_semanas = s.numero (+)
  AND c.mes = m.mes (+)
  AND c.tipocurso_codnum = t.codnum (+);
