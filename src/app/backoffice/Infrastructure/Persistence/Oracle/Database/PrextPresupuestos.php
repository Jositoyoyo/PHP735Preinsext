<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Database;

use Backoffice\Domain\Entity\Presupuesto\Presupuesto;
use Backoffice\Domain\Entity\Presupuesto\PresupuestoLinea;
use Backoffice\Domain\Exception\ConcurrentPresupuestoModificationException;
use Backoffice\Domain\Exception\PresupuestoNotFoundException;
use Base\Shared\Infrastructure\Persistence\Oracle\OracleDatabase;

class PrextPresupuestos extends OracleDatabase
{
    
    public function findHeader(string $id): ?object
    {
        $sql = "SELECT p.* FROM uimpadm.prext_presupuestos p WHERE p.codnum = :id";
        $this->query->prepare($sql)->bindParam(':id', $id);
        return $this->query->execute(true)->fetchObject();
    }

    public function findDraftHeader(string $solicitudId): ?object
    {
        $sql = "SELECT p.* FROM uimpadm.prext_presupuestos p WHERE p.solicitud_codnum = :solicitud_id AND p.estado IN ('BORRADOR', 'EMITIDO')";
        $this->query->prepare($sql)->bindParam(':solicitud_id', $solicitudId);
        return $this->query->execute(true)->fetchObject();
    }

    public function findLastVersionHeader(string $solicitudId): ?object
    {
        $sql = "SELECT * FROM (
            SELECT p.* FROM uimpadm.prext_presupuestos p
            WHERE p.solicitud_codnum = :solicitud_id
            ORDER BY TO_NUMBER(p.version) DESC, p.fecha_creacion DESC
        ) WHERE ROWNUM = 1";
        $this->query->prepare($sql)->bindParam(':solicitud_id', $solicitudId);
        return $this->query->execute(true)->fetchObject();
    }

    public function findLines(string $id): array
    {
        $sql = "SELECT l.* FROM uimpadm.prext_presupuesto_lineas l WHERE l.presupuesto_codnum = :id ORDER BY l.orden";
        $this->query->prepare($sql)->bindParam(':id', $id);
        return $this->query->execute(true)->fetchObjectAll();
    }

    public function insertHeader(Presupuesto $budget): string
    {
        $sql = "BEGIN uimpadm.pkg_preinsext.crear_cabecera(
            :p_solicitud_codnum,
            :p_version,
            :p_numero,:p_estado,
            :p_anyo_academico,
            :p_destinatario_nombre,
            :p_destinatario_email,
            :p_idioma,
            :p_curso_codigo,
            :p_curso_nombre,
            :p_tipo_curso_codigo,
            :p_fecha_inicio_curso,
            :p_fecha_fin_curso,
            :p_alojamiento_tipo,
            :p_fecha_entrada_aloj,
            :p_fecha_salida_aloj,
            :p_noches,
            :p_observaciones,
            :p_subtotal,
            :p_descuentos,
            :p_total,
            :p_usuario,
            :p_codnum
        ); END;";
        $params = [
            [':p_solicitud_codnum', $budget->getSolicitudId(), 50],
            [':p_version', $budget->getVersion(), 20],
            [':p_numero', $budget->getNumero(), 30],
            [':p_estado', $budget->getEstado(), 12],
            [':p_anyo_academico', $budget->getAnyoAcademico(), 7],
            [':p_destinatario_nombre', $budget->getDestinatarioNombre(), 200],
            [':p_destinatario_email', $budget->getDestinatarioEmail(), 254],
            [':p_idioma', $budget->getIdioma(), 2],
            [':p_curso_codigo', $budget->getCursoCodigo(), 20],
            [':p_curso_nombre', $budget->getCursoNombre(), 250],
            [':p_tipo_curso_codigo', $budget->getTipoCursoCodigo(), 20],
            [':p_fecha_inicio_curso', $this->date($budget->getFechaInicioCurso()), 10],
            [':p_fecha_fin_curso', $this->date($budget->getFechaFinCurso()), 10],
            [':p_alojamiento_tipo', $budget->getAlojamientoTipo(), 30],
            [':p_fecha_entrada_aloj', $this->date($budget->getFechaEntradaAlojamiento()), 10],
            [':p_fecha_salida_aloj', $this->date($budget->getFechaSalidaAlojamiento()), 10],
            [':p_noches', $budget->getNoches(), 20],
            [':p_observaciones', $budget->getObservaciones(), 1000],
            [':p_subtotal', $budget->getSubtotal(), 32],
            [':p_descuentos', $budget->getDescuentos(), 32],
            [':p_total', $budget->getTotal(), 32],
            [':p_usuario', $budget->getCreadoPor(), 50],
        ];
        $result = $this->query->callProcedure($sql, $params, [[':p_codnum', 50]]);
        return $result[':p_codnum'];
    }

    public function updateHeader(Presupuesto $budget): void
    {
        $sql = "BEGIN uimpadm.pkg_preinsext.actualizar_cabecera(
            :p_codnum,
            :p_row_version_esperada,
            :p_numero,
            :p_version,
            :p_estado,
            :p_subtotal,
            :p_descuentos,
            :p_total,
            :p_row_version_nueva,
            :p_actualizado_por,
            :p_emitido_por,
            :p_enviado_por,
            :p_fecha_actualizacion,
            :p_fecha_emision,
            :p_fecha_envio,
            :p_resultado
        ); END;";
        $params = [
            [':p_codnum', $budget->getId(), 50],
            [
                ':p_row_version_esperada',
                (string) ((int) $budget->getRowVersion() - 1),
                50,
            ],
            [':p_numero', $budget->getNumero(), 30],
            [':p_version', $budget->getVersion(), 20],
            [':p_estado', $budget->getEstado(), 12],
            [':p_subtotal', $budget->getSubtotal(), 32],
            [':p_descuentos', $budget->getDescuentos(), 32],
            [':p_total', $budget->getTotal(), 32],
            [':p_row_version_nueva', $budget->getRowVersion(), 50],
            [':p_actualizado_por', $budget->getActualizadoPor(), 50],
            [':p_emitido_por', $budget->getEmitidoPor(), 50],
            [':p_enviado_por', $budget->getEnviadoPor(), 50],
            [':p_fecha_actualizacion', $this->dateTime($budget->getFechaActualizacion()), 19],
            [':p_fecha_emision', $this->dateTime($budget->getFechaEmision()), 19],
            [':p_fecha_envio', $this->dateTime($budget->getFechaEnvio()), 19],
        ];

        $result = $this->query->callProcedure($sql, $params, [[':p_resultado', 20]]);
        $status = trim((string) ($result[':p_resultado'] ?? ''));

        if ($status === 'NO_EXISTE') 
        {
            throw new PresupuestoNotFoundException();
        }

        if ($status === 'CONFLICTO') 
        {
            throw new ConcurrentPresupuestoModificationException();
        }

        if ($status !== 'ACTUALIZADO') 
        {
            throw new \RuntimeException('Unexpected presupuesto update result.');
        }
        
    }

    public function insertLines(Presupuesto $budget): void
    {
        foreach ($budget->getLineas() as $line) {
            $this->insertLine((int) $budget->getId(), $line);
        }
    }

    public function replaceLines(Presupuesto $budget): void
    {
        $sql = "BEGIN uimpadm.pkg_preinsext.eliminar_lineas(:p_presupuesto_codnum); END;";
        $this->query->callProcedure($sql,[[':p_presupuesto_codnum', $budget->getId(), 50]]);
        $this->insertLines($budget);
    }

    public function nextNumber(string $academicYear): string
    {
        $sql = 'SELECT uimpadm.prext_presupuesto_num_seq.NEXTVAL value FROM dual';
        $this->query->prepare($sql);
        $row = $this->query->execute(true)->fetchObject();
        return sprintf('PRE-%s-%06d', substr($academicYear, 0, 4), (int) $row->value);
    }

    public function findHistory(string $requestId): array
    {
        $sql = "SELECT p.codnum AS id,p.* FROM uimpadm.prext_presupuestos p
            LEFT JOIN uimpadm.prext_presupuesto_documentos d
              ON d.presupuesto_codnum=p.codnum
            WHERE p.solicitud_codnum=:request_id
            ORDER BY p.version DESC,p.fecha_creacion DESC";
        $this->query->prepare($sql)->bindParam(':request_id', $requestId);
        return $this->query->execute(true)->fetchObjectAll();
    }

    private function insertLine(string $budgetId, PresupuestoLinea $line): void
    {
        $sql = "BEGIN uimpadm.pkg_preinsext.insertar_linea(
            :p_presupuesto_codnum,
            :p_tasa,
            :p_orden,
            :p_descripcion,
            :p_cantidad,
            :p_precio,
            :p_importe,
            :p_concepto
        ); END;";

        $inputParams = [
            [':p_presupuesto_codnum', $budgetId, 50],
            [':p_tasa', $line->getTasaId(), 50],
            [':p_orden', $line->getOrden(), 20],
            [':p_descripcion', $line->getDescripcion(), 200],
            [':p_cantidad', $line->getCantidad(), 20],
            [':p_precio', $line->getPrecioUnitario(), 32],
            [':p_importe', $line->getImporte(), 32],
            [':p_concepto', $line->getConceptoPresupuesto(), 20],
        ];

        $this->query->callProcedure($sql, $inputParams);
    }

    private function date(?\DateTimeInterface $date): ?string
    {
        return $date === null ? null : $date->format('Y-m-d');
    }

    private function dateTime(?\DateTimeInterface $date): ?string
    {
        return $date === null ? null : $date->format('Y-m-d');
    }
}