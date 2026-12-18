<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Database;

use Base\Shared\Infrastructure\Persistence\Oracle\OracleDatabase;

class PrextTasaFormChoices extends OracleDatabase
{
    public function findCourseCodes(): array
    {
        $this->query->prepare('SELECT DISTINCT c.codalf FROM uimpadm.vprext_cursos c WHERE c.codalf IS NOT NULL ORDER BY c.codalf');
        return $this->query->execute()->fetchObjectAll();
    }

    public function findAcademicYears(): array
    {
        $this->query->prepare('SELECT DISTINCT p.any_anyaca FROM uimpadm.vprext_periodos p WHERE p.any_anyaca IS NOT NULL ORDER BY p.any_anyaca DESC');
        return $this->query->execute()->fetchObjectAll();
    }
}
