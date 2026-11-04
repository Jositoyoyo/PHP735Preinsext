<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Database;

use Backoffice\Application\UseCase\Solicitud\Criteria\SolicitudListCriteria;
use Base\Shared\Infrastructure\Persistence\Oracle\OracleDatabase;

class PrextSolicitudesCursos extends OracleDatabase
{
    
    public function findByFilter(SolicitudListCriteria $filter): array
    {
        list($sql, $params) = $this->buildListQuery($filter, true);
        $this->query->prepare($sql);
        $this->query->bindParams($params);

        return $this->query->execute()->fetchObjectAll();
    }

    public function countByFilter(SolicitudListCriteria $filter): int
    {
        list($where, $params) = $this->buildWhere($filter);

        $sql = "SELECT COUNT(*) total FROM uimpadm.vprext_solicitudes_cursos sol {$where} ";
        $this->query->prepare($sql);
        $this->query->bindParams($params);
        $row = $this->query->execute()->fetchObject();

        return $row ? (int) $row->total : 0;
    }

    //-- metodo auxiliares
    private function buildListQuery(SolicitudListCriteria $filter, bool $paginated): array
    {
        list($where, $params) = $this->buildWhere($filter);
        $sql = "SELECT
                    sol.solicitud_codnum,
                    sol.solicitud_fecha_alta,
                    sol.solicitud_fecha_modificacion,
                    sol.solicitud_referencia,
                    sol.tipo_documento_codigo,
                    sol.numero_documento,
                    sol.nombre,
                    sol.apellidos,
                    sol.email,
                    sol.anyo_academico,
                    sol.pre_telefono,
                    sol.telefono,
                    sol.pre_movil,
                    sol.movil,
                    sol.estado_preferencia_id,
                    sol.preferencias_observaciones,
                    sol.preferencias_motivos_denegacion,
                    sol.curso_codnum,
                    sol.curso_codalf,
                    sol.curso_nombre_es,
                    sol.curso_nombre_en,
                    sol.curso_centro,
                    sol.curso_fecha_inicio,
                    sol.curso_fecha_fin,
                    sol.tipo_curso_codnum,
                    sol.tipo_curso_nombre_es,
                    sol.tipo_curso_nombre_en,
                    sol.estado_nombre_es,
                    sol.estado_nombre_en, 
                    sol.otra_fecha_inicio,
                    sol.otra_fecha_fin,
                    sol.numero_horas,
                    sol.numero_semanas,
                    sol.mes,
                    sol.anio
                FROM uimpadm.vprext_solicitudes_cursos sol {$where}
                ORDER BY sol.solicitud_fecha_alta DESC, sol.solicitud_codnum DESC";

        if ($paginated) 
        {
            $limit = $filter->getLimit();
            $offset = $filter->getOffset();
            $sql .= " OFFSET {$offset} ROWS FETCH NEXT {$limit} ROWS ONLY";
        }

        return [$sql, $params];
    }

    private function buildWhere(SolicitudListCriteria $filter): array
    {
        $conditions = [];
        $params = [];

        if ($filter->getAnyoAcademico() !== null) {
            $conditions[] = 'sol.anyo_academico = :any_anyaca';
            $params[':any_anyaca'] = $filter->getAnyoAcademico();
        }

        if ($filter->getIdEstado() !== null) {
            $conditions[] = 'sol.estado_preferencia_id = :id_estado';
            $params[':id_estado'] = $filter->getIdEstado();
        } else {
            $conditions[] = 'sol.estado_preferencia_id <> :id_estado';
            $params[':id_estado'] = 'B';
        }

        if ($filter->getCursoCodnum() !== null) {
            $conditions[] = 'sol.curso_codnum = :curso_codnum';
            $params[':curso_codnum'] = $filter->getCursoCodnum();
        }

        if ($filter->getTipodoc() !== null) {
            $conditions[] = 'sol.tipo_documento_codigo = :tipodoc';
            $params[':tipodoc'] = $filter->getTipodoc();
        }

        if ($filter->getNumdoc() !== null) {
            $conditions[] = 'sol.numero_documento = :numdoc';
            $params[':numdoc'] = $filter->getNumdoc();
        }

        if ($filter->getFechaDesde() !== null) {
            $conditions[] = "sol.solicitud_fecha_alta >= TO_DATE(:fecha_desde, 'YYYY-MM-DD')";
            $params[':fecha_desde'] = $filter->getFechaDesde()->format('Y-m-d');
        }

        if ($filter->getFechaHasta() !== null) {
            $conditions[] = "sol.solicitud_fecha_alta < TO_DATE(:fecha_hasta, 'YYYY-MM-DD') + 1";
            $params[':fecha_hasta'] = $filter->getFechaHasta()->format('Y-m-d');
        }

        if ($filter->getTexto() !== null) {
            $conditions[] = "(
                UPPER(sol.solicitud_referencia) LIKE :texto
                OR UPPER(sol.nombre) LIKE :texto
                OR UPPER(sol.apellidos) LIKE :texto
                OR UPPER(sol.email) LIKE :texto
                OR UPPER(sol.numero_documento) LIKE :texto
            )";
            $params[':texto'] = '%' . strtoupper($filter->getTexto()) . '%';
        }

        return ['WHERE ' . implode(' AND ', $conditions), $params];
    }
}
