<?php

namespace Backoffice\Application\UseCase\Tasa\ImportFromUxxi;

use Backoffice\Application\Abstractions\Persistence\Tasa\UxxiTasaQueryRepositoryInterface;
use Backoffice\Application\ReadModel\Tasa\SearchTasaFromUxxiItemReadModel;
use Backoffice\Application\ReadModel\Tasa\SearchTasasFromUxxiResultReadModel;
use Backoffice\Application\ReadModel\Tasa\UxxiTasaRowReadModel;

use Backoffice\Domain\Entity\Tasa\Tasa;
use Backoffice\Domain\Exception\InvalidTasaException;
use Backoffice\Domain\Repository\Tasa\TasaRepositoryInterface;
use Base\Shared\Application\Result\Result;
use Psr\Log\LoggerInterface;

class SearchTasasFromUxxiUseCase
{
    /** @var UxxiTasaQueryRepositoryInterface */
    private $source;
    /** @var TasaRepositoryInterface */
    private $tasas;
    /** @var LoggerInterface */
    private $logger;

    public function __construct(
        UxxiTasaQueryRepositoryInterface $source,
        TasaRepositoryInterface $tasas,
        LoggerInterface $logger
    ) {
        $this->source = $source;
        $this->tasas = $tasas;
        $this->logger = $logger;
    }

    public function execute(SearchTasasFromUxxiCommand $command): Result
    {
        if (!self::isValidFilter($command->getAnyoAcademico(), $command->getCursoCodigo())) {
            return Result::badRequest('backoffice.tasas.messages.import_filter_invalid');
        }

        try {
            $items = [];
            $page = $command->getPagination();
            $source = $this->source->findPage($command->getAnyoAcademico(), $command->getCursoCodigo(), $page->page, $page->limit, $page->sort, $page->direction);
            $groups = UxxiTasaRowGrouper::group($source['rows']);

            foreach ($groups as $rows) {
                $items[] = $this->classify($rows);
            }

            return Result::ok(new SearchTasasFromUxxiResultReadModel($items, $source['total']));
        } catch (\Throwable $exception) {
            $this->logger->error(
                'Technical failure searching UXXI fees.',
                ['exception' => $exception]
            );

            return Result::error('backoffice.tasas.messages.import_failed');
        }
    }

    public static function isValidFilter(string $year, string $course): bool
    {
        return preg_match('/^\d{4}-\d{2}$/', $year) === 1
            && strlen($course) <= 4;
    }

    public static function candidate(UxxiTasaRowReadModel $row): Tasa
    {
        return Tasa::imported(
            $row->getUxxiId(),
            $row->getCursoCodigo(),
            $row->getAnyoAcademico(),
            $row->getDescripcion(),
            $row->getImporte(),
            $row->getDescripcionIngles()
        );
    }

    /** @param UxxiTasaRowReadModel[] $rows */
    private function classify(array $rows): SearchTasaFromUxxiItemReadModel
    {
        $row = reset($rows);
        if (UxxiTasaRowGrouper::isAmbiguous($rows)) {
            return new SearchTasaFromUxxiItemReadModel(
                $row,
                SearchTasaFromUxxiItemReadModel::STATUS_AMBIGUOUS,
                'backoffice.tasas.messages.import_ambiguous'
            );
        }

        try {
            $candidate = self::candidate($row);
        } catch (InvalidTasaException $exception) {
            return new SearchTasaFromUxxiItemReadModel(
                $row,
                SearchTasaFromUxxiItemReadModel::STATUS_INVALID,
                $exception->getMessage()
            );
        }

        $existing = $this->tasas->findByUxxiId($row->getUxxiId());
        if ($existing === null) {
            return new SearchTasaFromUxxiItemReadModel($row, SearchTasaFromUxxiItemReadModel::STATUS_NEW);
        }
        if ($existing->getCursoCodigo() !== $candidate->getCursoCodigo()
            || $existing->getAnyoAcademico() !== $candidate->getAnyoAcademico()) {
            return new SearchTasaFromUxxiItemReadModel(
                $row,
                SearchTasaFromUxxiItemReadModel::STATUS_INCONSISTENT,
                'backoffice.tasas.messages.import_inconsistent'
            );
        }

        $unchanged = $existing->getDescripcion() === $candidate->getDescripcion()
            && $existing->getDescripcionIngles() === $candidate->getDescripcionIngles()
            && $existing->getImporte() === $candidate->getImporte()
            && $existing->getAmbitoPresupuesto() === 'GENERAL';

        return new SearchTasaFromUxxiItemReadModel(
            $row,
            $unchanged
                ? SearchTasaFromUxxiItemReadModel::STATUS_UNCHANGED
                : SearchTasaFromUxxiItemReadModel::STATUS_CHANGED
        );
    }
}
