<?php

namespace Backoffice\Infrastructure\Persistence\Mapper\Presupuesto;

use Backoffice\Domain\Entity\Presupuesto\Presupuesto;
use Backoffice\Domain\Entity\Presupuesto\PresupuestoLinea;

class PresupuestoMapper
{
    public static function map(?object $row, array $lineRows): ?Presupuesto
    {
        if ($row === null) {
            return null;
        }
        $lines = [];
        foreach ($lineRows as $line) {
            $lines[] = PresupuestoLinea::reconstitute(
                trim((string) $line->codnum),
                trim((string) $line->orden),
                self::nullable($line->tasa_codnum),
                trim($line->descripcion),
                trim((string) $line->cantidad),
                trim($line->precio_unitario),
                self::nullable($line->concepto_presupuesto ?? null)
            );
        }
        return Presupuesto::reconstitute(
            trim((string) $row->codnum),
            trim((string) $row->solicitud_codnum),
            self::nullable($row->numero),
            trim((string) $row->version),
            trim($row->estado),
            trim($row->moneda),
            trim($row->anyo_academico),
            trim($row->destinatario_nombre),
            trim($row->destinatario_email),
            trim($row->idioma),
            self::nullable($row->curso_codigo),
            self::nullable($row->curso_nombre),
            self::nullable($row->tipo_curso_codigo),
            self::date($row->fecha_inicio_curso),
            self::date($row->fecha_fin_curso),
            self::nullable($row->alojamiento_tipo),
            self::date($row->fecha_entrada_aloj),
            self::date($row->fecha_salida_aloj),
            self::nullable($row->noches),
            self::nullable($row->observaciones),
            trim((string) $row->row_version),
            trim((string) $row->creado_por),
            self::nullable($row->actualizado_por),
            self::nullable($row->emitido_por),
            self::nullable($row->enviado_por),
            self::date($row->fecha_creacion),
            self::date($row->fecha_actualizacion),
            self::date($row->fecha_emision),
            self::date($row->fecha_envio),
            $lines
        );
    }

    private static function nullable($value): ?string
    {
        $value = trim((string) $value);
        return $value === '' ? null : $value;
    }

    private static function date($value): ?\DateTimeImmutable
    {
        if ($value instanceof \DateTimeInterface) {
            return new \DateTimeImmutable($value->format('Y-m-d.uP'));
        }

        $value = self::nullable($value);
        if ($value === null) {
            return null;
        }

        foreach (['!Y-m-d', '!Y-m-d', '!y/m/d H:i:s', '!y/m/d'] as $format) {
            $date = \DateTimeImmutable::createFromFormat($format, $value);
            $errors = \DateTimeImmutable::getLastErrors();
            $valid = $errors === false
                || ($errors['warning_count'] === 0 && $errors['error_count'] === 0);
            if ($date !== false && $valid) {
                return $date;
            }
        }

        throw new \UnexpectedValueException('Invalid presupuesto date: ' . $value);
    }
}
