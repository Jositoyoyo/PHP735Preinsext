<?php

namespace Backoffice\Application\Service\Presupuesto;

use Backoffice\Application\ReadModel\Presupuesto\PresupuestoPdfLineViewData;
use Backoffice\Application\ReadModel\Presupuesto\PresupuestoPdfSectionViewData;
use Backoffice\Application\ReadModel\Presupuesto\PresupuestoPdfViewData;
use Backoffice\Application\ReadModel\Solicitud\SolicitudDetailReadModel;
use Backoffice\Domain\Entity\Presupuesto\Presupuesto;
use Backoffice\Domain\Entity\Tasa\TasaConceptoPresupuesto;
use Backoffice\Domain\ValueObject\Decimal;
use Base\Shared\Application\Result\Result;

final class PresupuestoPdfViewDataFactory
{

    private const ORDER = 
    [
        TasaConceptoPresupuesto::MATRICULA,
        TasaConceptoPresupuesto::ALOJAMIENTO,
        TasaConceptoPresupuesto::DIA_EXTRA,
        TasaConceptoPresupuesto::OTRO,
    ];

    public function create(Presupuesto $presupuesto, SolicitudDetailReadModel $solicitud): Result 
    {
        if (
            $presupuesto->getNumero() === null
            || $presupuesto->getFechaEmision() === null
            || $presupuesto->getSolicitudId() !== $solicitud->getCodnum()
        ) {
            return Result::error('backoffice.presupuestos.messages.invalid');
        }

        return $this->build(
            $presupuesto,
            $solicitud,
            $presupuesto->getNumero(),
            $presupuesto->getFechaEmision()
        );
    }

    public function createPreview(Presupuesto $presupuesto, SolicitudDetailReadModel $solicitud, \DateTimeInterface $previewDate): Result 
    {

        if ($presupuesto->getSolicitudId() !== $solicitud->getCodnum()) 
        {
            return Result::error('backoffice.presupuestos.messages.invalid');
        }

        return $this->build(
            $presupuesto,
            $solicitud,
            $presupuesto->getNumero() ?? 'PREVIEW',
            $presupuesto->getFechaEmision() ?? $previewDate
        );
    }

    private function build(Presupuesto $presupuesto, SolicitudDetailReadModel $solicitud, string $numero, \DateTimeInterface $fechaEmision): Result 
    {

        $groups = array_fill_keys(self::ORDER, []);
        $lines  = $presupuesto->getLineas();

        usort($lines, static function ($left, $right): int {
            return (int) $left->getOrden() <=> (int) $right->getOrden();
        });

        foreach ($lines as $line) 
        {
            $code = $line->getConceptoPresupuesto() ?? TasaConceptoPresupuesto::OTRO;
            if (!array_key_exists($code, $groups)) {
                return Result::error('backoffice.presupuestos.messages.line_invalid');
            }
            $groups[$code][] = $line;
        }

        $sections = [];
        $sectionsTotal = '0.00';

        foreach (self::ORDER as $code) 
        {
            if ($groups[$code] === []) {
                continue;
            }
            $section = $this->section($code, $groups[$code], $presupuesto, $solicitud);
            $sections[] = $section;
            $sectionsTotal = Decimal::add($sectionsTotal, $section->getSubtotal());
        }
        
        if ($sectionsTotal !== $presupuesto->getTotal()) 
        {
            return Result::error('backoffice.presupuestos.messages.amount_invalid');
        }

        return Result::ok(
            new PresupuestoPdfViewData(
                $numero,
                $presupuesto->getVersion(),
                $presupuesto->getIdioma(),
                $fechaEmision,
                $presupuesto->getAnyoAcademico(),
                $presupuesto->getDestinatarioNombre(),
                $this->address($presupuesto->getIdioma(), $solicitud),
                $solicitud->getCursoCodalf(),
                $solicitud->getCursoNombre(),
                $solicitud->getTipoCursoNombre(),
                $sections,
                $presupuesto->getTotal(),
                $presupuesto->getMoneda()
        ));
    }

    private function section(string $code, array $sourceLines, Presupuesto $presupuesto, SolicitudDetailReadModel $solicitud): PresupuestoPdfSectionViewData 
    {

        $subtotal = '0.00';
        $lines = [];

        foreach ($sourceLines as $index => $sourceLine) 
        {
            $subtotal = Decimal::add($subtotal, $sourceLine->getImporte());
            $lines[] = new PresupuestoPdfLineViewData(
                $sourceLine->getOrden(),
                $sourceLine->getDescripcion(),
                $sourceLine->getImporte(),
                $code === TasaConceptoPresupuesto::MATRICULA && $index === 0
            );
        }

        $usesAlternativeDates = $this->usesAlternativeCourseDates($solicitud);
        list($start, $end) = $this->dates(
            $code,
            $presupuesto,
            $solicitud,
            $usesAlternativeDates
        );
        return new PresupuestoPdfSectionViewData(
            $code,
            'backoffice.presupuestos.pdf.sections.' . strtolower($code),
            $this->profile($code, $usesAlternativeDates),
            $lines,
            $subtotal,
            $start,
            $end,
            $code === TasaConceptoPresupuesto::MATRICULA && !$usesAlternativeDates
                ? $solicitud->getCursoNumHoras()
                : null,
            $code === TasaConceptoPresupuesto::MATRICULA && !$usesAlternativeDates
                ? $solicitud->getCursoNumSemanas()
                : null
        );
    }

    private function profile(string $code, bool $usesAlternativeDates): string
    {
        if ($code === TasaConceptoPresupuesto::MATRICULA) 
        {
            return $usesAlternativeDates ? 'matricula_alternativa' : 'matricula';
        }
        return $code === TasaConceptoPresupuesto::OTRO ? 'importe' : 'fechas_importe';
    }

    private function dates(
        string $code,
        Presupuesto $presupuesto,
        SolicitudDetailReadModel $solicitud,
        bool $usesAlternativeDates
    ): array
    {

        if ($code === TasaConceptoPresupuesto::MATRICULA) 
        {
            if ($usesAlternativeDates) {
                return [
                    $solicitud->getOtraFechaInicio(),
                    $solicitud->getOtraFechaFin(),
                ];
            }
            return [
                $presupuesto->getFechaInicioCurso() ?: $solicitud->getCursoFechaInicio(),
                $presupuesto->getFechaFinCurso() ?: $solicitud->getCursoFechaFin(),
            ];
        }

        if ($code === TasaConceptoPresupuesto::OTRO) 
        {
            return [null, null];
        }
        return [
            $presupuesto->getFechaEntradaAlojamiento() ?: $solicitud->getAlojFechaInicio(),
            $presupuesto->getFechaSalidaAlojamiento() ?: $solicitud->getAlojFechaFin(),
        ];
    }

    private function usesAlternativeCourseDates(SolicitudDetailReadModel $solicitud): bool
    {
        return strtoupper(trim((string) $solicitud->getOtraFecha())) === 'S';
    }

    private function address(string $language, SolicitudDetailReadModel $solicitud): array
    {
        $postal = trim(implode(' ', array_filter([
            $solicitud->getCodigoPostal(),
            $solicitud->getProvinciaTexto(),
        ])));
        $country = $language === 'en'
            ? $solicitud->getPaisDomicilioNombreEn()
            : $solicitud->getPaisDomicilioNombreEs();

        return array_values(array_filter([
            $solicitud->getDomicilio(),
            $postal,
            $country,
        ], static function ($value): bool {
            return trim((string) $value) !== '';
        }));
    }
}
