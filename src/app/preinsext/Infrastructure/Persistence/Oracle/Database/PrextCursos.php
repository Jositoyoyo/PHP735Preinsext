<?php

namespace Preinsext\Infrastructure\Persistence\Oracle\Database;

use Base\Shared\Application\Abstractions\CurrentLangProviderInterface;
use Base\Shared\Infrastructure\Persistence\Oracle\OracleDatabase;

class PrextCursos extends OracleDatabase
{

    /** @var CurrentLangProviderInterface */
    private $langProvider;

    public function __construct(CurrentLangProviderInterface $langProvider)
    {
        $this->langProvider = $langProvider;
    }

    /**
     * busca cursos por año academico y tipo de curso (51: CUCE, 52: CEFE)
     * @param string $any_anyaca año academico del curso
     * @param string $tipo_codalf tipo de curso (51: CUCE, 52: CEFE)
     * @return array retorna un array de objetos
     */
    public function findByAnyAnyacaTipoCodalf(string $any_anyaca, string $tipo_codalf = '51') : array
    {
        $lang = $this->langProvider->currentLang();
        $this->query->prepare("
                SELECT
                    c.codnum,
                    c.codalf,
                    c.nom{$lang} nombre,
                    c.desc{$lang} descripcion,
                    c.centro,
                    c.any_anyaca,
                    c.tipo_codalf,
                    c.fecha_inicio,
                    c.fecha_fin,
                    c.numhor,
                    c.num_semanas,
                    c.mes,
                    c.anio,
                    c.semana_desc{$lang} semana
                FROM uimpadm.vprext_cursos c
                WHERE c.any_anyaca = :any_anyaca
                    AND c.tipo_codalf = :tipo_codalf
                    AND c.activo = 'S'
                    ORDER BY c.mes ASC, c.codalf ASC, c.num_semanas ASC");
        $this->query->bindParam('any_anyaca', $any_anyaca);
        $this->query->bindParam('tipo_codalf', $tipo_codalf);
        return $this->query->execute()->fetchObjectAll();
    }

    /**
     * busca un curso por su código numérico
     * @param string $codnum código numérico del curso
     * @return object|null retorna un objeto o null si no se encuentra el curso
     */
    public function findOneByCodnum(string $codnum): ?object
    {
        $lang = $this->langProvider->currentLang();
        $this->query->prepare("
                SELECT
                    c.codnum,
                    c.codalf,
                    c.nom{$lang} nombre,
                    c.desc{$lang} descripcion,
                    c.centro,
                    c.any_anyaca,
                    c.tipo_codalf,
                    c.fecha_inicio,
                    c.fecha_fin,
                    c.numhor,
                    c.num_semanas,
                    c.mes,
                    c.anio,
                    c.semana_desc{$lang} semana
                FROM uimpadm.vprext_cursos c
                WHERE c.codnum = :codnum");
        $this->query->bindParam('codnum', $codnum);
        return $this->query->execute()->fetchObject();
    }
    
}
