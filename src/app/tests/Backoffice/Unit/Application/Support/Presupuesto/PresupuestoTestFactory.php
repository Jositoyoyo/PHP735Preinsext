<?php

namespace Tests\Backoffice\Unit\Application\Support\Presupuesto;

use Backoffice\Application\ReadModel\Solicitud\SolicitudPresupuestable;
use Backoffice\Domain\Entity\Presupuesto\Presupuesto;
use Backoffice\Domain\Entity\Presupuesto\PresupuestoLinea;
use Backoffice\Infrastructure\Persistence\Mapper\Solicitud\SolicitudDetailMapper;

final class PresupuestoTestFactory
{
    public static function request(array $overrides = []): SolicitudPresupuestable
    {
        return new SolicitudPresupuestable(array_merge([
            'solicitudId' => '10',
            'estado' => 'A',
            'anyoAcademico' => '2026-27',
            'nombreCompleto' => 'Student',
            'email' => 'student@example.test',
            'cursoCodigo' => 'C001',
            'cursoNombre' => 'Course',
            'cursoNumSemanas' => 2,
            'tipoCursoCodigo' => 'ESP',
            'fechaInicioCurso' => new \DateTimeImmutable('2026-06-27'),
            'fechaFinCurso' => new \DateTimeImmutable('2026-08-21'),
            'alojamientoTipo' => 'Residencia',
            'fechaEntradaAlojamiento' => new \DateTimeImmutable('2026-06-27'),
            'fechaSalidaAlojamiento' => new \DateTimeImmutable('2026-08-21'),
        ], $overrides));
    }

    public static function draft(array $lines = [], array $requestOverrides = []): Presupuesto
    {
        $request = self::request($requestOverrides);
        $budget = Presupuesto::createDraft(
            $request->getSolicitudId(),
            $request->getAnyoAcademico(),
            $request->getNombreCompleto(),
            $request->getEmail(),
            $request->getIdioma(),
            $request->getCursoCodigo(),
            $request->getCursoNombre(),
            $request->getTipoCursoCodigo(),
            $request->getFechaInicioCurso(),
            $request->getFechaFinCurso(),
            $request->getAlojamientoTipo(),
            $request->getFechaEntradaAlojamiento(),
            $request->getFechaSalidaAlojamiento(),
            null,
            $lines,
            '1',
            new \DateTimeImmutable('2026-07-28 10:00:00')
        );
        $budget->assignId(1);
        return $budget;
    }

    public static function manualLine(
        ?int $id,
        string $order,
        string $description = 'Manual'
    ): PresupuestoLinea
    {
        return $id === null
            ? PresupuestoLinea::create(
                $order,
                null,
                $description,
                '1',
                '10.00'
            )
            : PresupuestoLinea::reconstitute(
                $id,
                $order,
                null,
                $description,
                '1',
                '10.00'
            );
    }

    public static function classifiedLine(
        ?int $id,
        string $order,
        string $concept,
        string $description,
        string $amount
    ): PresupuestoLinea {
        return $id === null
            ? PresupuestoLinea::create($order, '100' . $order, $description, '1', $amount, $concept)
            : PresupuestoLinea::reconstitute((string) $id, $order, '100' . $order, $description, '1', $amount, $concept);
    }

    public static function detail(array $overrides = [])
    {
        return SolicitudDetailMapper::mapRowToEntity((object) array_merge([
            'codnum' => '10',
            'nombre' => 'Frederic',
            'apellidos' => 'Llamas',
            'domicilio' => '29 rue Canihac',
            'codigo_postal' => '33000',
            'provincia_texto' => 'Burdeos',
            'pais_domicilio_nombre_es' => 'FRANCIA',
            'pais_domicilio_nombre_en' => 'FRANCE',
            'curso_fecha_inicio' => '2026-06-27',
            'curso_fecha_fin' => '2026-08-21',
            'curso_num_horas' => '100',
            'curso_num_semanas' => '4',
            'aloj_fecha_inicio' => '2026-06-27',
            'aloj_fecha_fin' => '2026-08-21',
        ], $overrides));
    }
}
