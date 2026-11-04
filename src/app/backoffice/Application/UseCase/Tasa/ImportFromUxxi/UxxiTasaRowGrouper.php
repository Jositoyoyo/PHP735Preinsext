<?php

namespace Backoffice\Application\UseCase\Tasa\ImportFromUxxi;

use Backoffice\Application\ReadModel\Tasa\UxxiTasaRowReadModel;

use Backoffice\Domain\Entity\Tasa\Tasa;
use Backoffice\Domain\Exception\InvalidTasaException;

class UxxiTasaRowGrouper
{
    /**
     * @param UxxiTasaRowReadModel[] $rows
     * @return array<string,UxxiTasaRowReadModel[]>
     */
    public static function group(array $rows): array
    {
        $groups = [];
        foreach ($rows as $row) {
            $groups[$row->getSelectionId()][] = $row;
        }

        return $groups;
    }

    /** @param UxxiTasaRowReadModel[] $rows */
    public static function isAmbiguous(array $rows): bool
    {
        $signatures = [];
        foreach ($rows as $row) {
            $signatures[self::signature($row)] = true;
        }

        return count($signatures) > 1;
    }

    private static function signature(UxxiTasaRowReadModel $row): string
    {
        try {
            $amount = Tasa::normalizeAmount($row->getImporte());
        } catch (InvalidTasaException $exception) {
            $amount = trim($row->getImporte());
        }

        return implode("\0", [
            trim($row->getCursoCodigo()),
            trim($row->getAnyoAcademico()),
            trim($row->getDescripcion()),
            trim((string) $row->getDescripcionIngles()),
            $amount,
        ]);
    }
}
