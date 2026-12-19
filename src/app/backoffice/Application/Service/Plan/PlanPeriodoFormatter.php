<?php

namespace Backoffice\Application\Service\Plan;

use DateTimeImmutable;
use InvalidArgumentException;
use stdClass;
use Backoffice\Application\ReadModel\Plan\PlanReadModel;

class PlanPeriodoFormatter
{
    public function formatear(PlanReadModel $plan, array $semanas = [], array $meses = []): array
    {
        $fechaInicio = $plan->getFechaInicio();
        $fechaFin = $plan->getFechaFin();

        if ($fechaInicio === null || $fechaFin === null) {
            return [];
        }

        if ($fechaInicio > $fechaFin) {
            return [];
        }

        $resultado = [];

        foreach ($semanas as $semana) {
            $finCurso = $this->calculateAcademicEndDate($fechaInicio, (string) $semana->numero);

            if ($finCurso > $fechaFin) {
                continue;
            }

            $resultado[] = $this->buildRange($fechaInicio, $finCurso, $semana, $meses);
        }

        return $resultado;
    }

    public function formatearSimple(PlanReadModel $plan, array $meses = []): array
    {
        $fechaInicio = $plan->getFechaInicio();
        $fechaFin = $plan->getFechaFin();

        if ($fechaInicio === null || $fechaFin === null) {
            return [];
        }

        if ($fechaInicio > $fechaFin) {
            return [];
        }

        return [
            $this->buildRangeSimple($plan, $fechaInicio, $fechaFin, $meses),
        ];
    }

    private function calculateAcademicEndDate(DateTimeImmutable $inicio, string $numSemanas): DateTimeImmutable
    {
        return $inicio->modify('+' . (((int) $numSemanas * 7) - 3) . ' days');
    }

    private function buildRange(
        DateTimeImmutable $fechaInicio,
        DateTimeImmutable $fechaFin,
        object $semana,
        array $meses
    ): stdClass {
        $anio = $fechaInicio->format('Y');
        $mesEncontrado = $this->findMesByNumero($fechaInicio->format('n'), $meses);

        $item = new stdClass();
        $item->num_semanas = (string) $semana->numero;
        $item->fecha_inicio = $fechaInicio->format('d/m/y');
        $item->fecha_fin = $fechaFin->format('d/m/y');
        $item->mes = (string) $mesEncontrado->mes;
        $item->anio = $anio;
        $item->nomes = 'CURSO ' . $semana->desces . ' ' . $this->formatDateRangeEs($fechaInicio, $fechaFin, $meses);
        $item->nomen = $semana->descen . ' COURSE ' . $this->formatDateRangeEn($fechaInicio, $fechaFin, $meses);

        return $item;
    }

    private function buildRangeSimple(
        PlanReadModel $plan,
        DateTimeImmutable $fechaInicio,
        DateTimeImmutable $fechaFin,
        array $meses
    ): stdClass {
        $anio = $fechaInicio->format('Y');
        $mesEncontrado = $this->findMesByNumero($fechaInicio->format('n'), $meses);
        $dias = $fechaInicio->diff($fechaFin)->days + 1;

        $item = new stdClass();
        $item->num_semanas = (string) ceil($dias / 7);
        $item->fecha_inicio = $fechaInicio->format('d/m/y');
        $item->fecha_fin = $fechaFin->format('d/m/y');
        $item->mes = (string) $mesEncontrado->mes;
        $item->anio = $anio;
        $nombreEs = trim((string) $plan->getNomid1());
        $nombreEn = trim((string) $plan->getNomid3());
        if ($nombreEs === '') {
            throw new InvalidArgumentException('Missing plan name.');
        }
        $item->nomes = 'CURSO ' . $nombreEs;
        $item->nomen = 'COURSE ' . ($nombreEn !== '' ? $nombreEn : $nombreEs);

        return $item;
    }

    public function descripcionesCurso(?string $inicio, ?string $fin, array $meses): ?array
    {
        $desde = $this->parseDate($inicio);
        $hasta = $this->parseDate($fin);
        if ($desde === null || $hasta === null || $desde > $hasta) {
            return null;
        }
        try {
            return [
                'desces' => 'CURSO ' . $this->formatDateRangeEs($desde, $hasta, $meses),
                'descen' => 'COURSE ' . $this->formatDateRangeEn($desde, $hasta, $meses),
            ];
        } catch (InvalidArgumentException $exception) {
            return null;
        }
    }

    private function parseDate(?string $value): ?DateTimeImmutable
    {
        foreach (['Y-m-d', 'd/m/y', 'd/m/Y'] as $format) {
            $date = DateTimeImmutable::createFromFormat('!' . $format, (string) $value);
            if ($date !== false && $date->format($format) === $value) {
                return $date;
            }
        }
        return null;
    }

    private function formatDateRangeEs(DateTimeImmutable $inicio, DateTimeImmutable $fin, array $meses): string
    {
        $inicioDia = (int) $inicio->format('j');
        $finDia = (int) $fin->format('j');
        $inicioMes = $this->findMesByNumero((int) $inicio->format('n'), $meses)->desces;
        $finMes = $this->findMesByNumero((int) $fin->format('n'), $meses)->desces;
        $inicioAnio = $inicio->format('Y');
        $finAnio = $fin->format('Y');

        if ($inicioMes === $finMes && $inicioAnio === $finAnio) {
            return 'del ' . $inicioDia . ' al ' . $finDia . ' de ' . $finMes . ' de ' . $finAnio;
        }

        if ($inicioAnio === $finAnio) {
            return 'del ' . $inicioDia . ' de ' . $inicioMes . ' al ' . $finDia . ' de ' . $finMes . ' de ' . $finAnio;
        }

        return 'del ' . $inicioDia . ' de ' . $inicioMes . ' de ' . $inicioAnio . ' al ' . $finDia . ' de ' . $finMes . ' de ' . $finAnio;
    }

    private function formatDateRangeEn(DateTimeImmutable $inicio, DateTimeImmutable $fin, array $meses): string
    {
        $inicioDia = (int) $inicio->format('j');
        $finDia = (int) $fin->format('j');
        $inicioMes = $this->findMesByNumero((int) $inicio->format('n'), $meses)->descen;
        $finMes = $this->findMesByNumero((int) $fin->format('n'), $meses)->descen;
        $inicioAnio = $inicio->format('Y');
        $finAnio = $fin->format('Y');

        if ($inicioMes === $finMes && $inicioAnio === $finAnio) {
            return 'from ' . $inicioMes . ' ' . $inicioDia . ' to ' . $finDia . ', ' . $finAnio;
        }

        if ($inicioAnio === $finAnio) {
            return 'from ' . $inicioMes . ' ' . $inicioDia . ' to ' . $finMes . ' ' . $finDia . ', ' . $finAnio;
        }

        return 'from ' . $inicioMes . ' ' . $inicioDia . ', ' . $inicioAnio . ' to ' . $finMes . ' ' . $finDia . ', ' . $finAnio;
    }

    private function findMesByNumero(string $numero, array $meses): object
    {
        foreach ($meses as $mes) {
            if (isset($mes->mes) && (string) $mes->mes === $numero) {
                return $mes;
            }
        }

        throw new InvalidArgumentException('Mes no encontrado para el número ' . $numero);
    }
}
