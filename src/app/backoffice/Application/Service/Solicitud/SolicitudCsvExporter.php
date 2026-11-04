<?php

namespace Backoffice\Application\Service\Solicitud;

use Backoffice\Application\ReadModel\Solicitud\SolicitudListItemReadModel;


class SolicitudCsvExporter
{
    public function buildFilename(): string
    {
        return 'solicitudes_' . date('Ymd_His') . '.csv';
    }

    /**
     * @param SolicitudListItemReadModel[] $solicitudes
     */
    public function buildCsv(array $solicitudes): string
    {
        $handle = fopen('php://temp', 'r+');
        if ($handle === false) {
            return '';
        }

        fputcsv($handle, $this->headers(), ';');

        foreach ($solicitudes as $solicitud) {
            fputcsv($handle, $this->row($solicitud), ';');
        }

        rewind($handle);
        $content = stream_get_contents($handle);
        fclose($handle);

        return $content !== false ? "\xEF\xBB\xBF" . $content : '';
    }

    private function headers(): array
    {
        return [
            'solicitud_codnum',
            'solicitud_fecha_alta',
            'solicitud_fecha_modificacion',
            'solicitud_referencia',
            'tipo_documento_codigo',
            'numero_documento',
            'documento',
            'nombre',
            'apellidos',
            'nombre_completo',
            'email',
            'anyo_academico',
            'pre_telefono',
            'telefono',
            'telefono_completo',
            'pre_movil',
            'movil',
            'movil_completo',
            'estado_preferencia_id',
            'preferencias_observaciones',
            'preferencias_motivos_denegacion',
            'curso_codnum',
            'curso_codalf',
            'curso_nombre_es',
            'curso_nombre_en',
            'curso_nombre',
            'curso_centro',
            'curso_fecha_inicio',
            'curso_fecha_fin',
            'tipo_curso_codnum',
            'tipo_curso_nombre_es',
            'tipo_curso_nombre_en',
            'tipo_curso_nombre',
            'estado_nombre_es',
            'estado_nombre_en',
            'estado_preferencia',
        ];
    }

    private function row(SolicitudListItemReadModel $solicitud): array
    {
        return [
            $solicitud->getCodnum(),
            $this->formatDate($solicitud->getFechaAlta()),
            $this->formatDate($solicitud->getFechaModificacion()),
            $solicitud->getReferencia(),
            $solicitud->getTipoDocumentoCodigo(),
            $solicitud->getNumeroDocumento(),
            $solicitud->getDocumento(),
            $solicitud->getNombre(),
            $solicitud->getApellidos(),
            $solicitud->getNombreCompleto(),
            $solicitud->getEmail(),
            $solicitud->getAnyoAcademico(),
            $solicitud->getPreTelefono(),
            $solicitud->getTelefono(),
            $solicitud->getTelefonoCompleto(),
            $solicitud->getPreMovil(),
            $solicitud->getMovil(),
            $solicitud->getMovilCompleto(),
            $solicitud->getEstadoPreferenciaId(),
            $solicitud->getPreferenciasObservaciones(),
            $solicitud->getPreferenciasMotivosDenegacion(),
            $solicitud->getCursoCodnum(),
            $solicitud->getCursoCodalf(),
            $solicitud->getCursoNombreEs(),
            $solicitud->getCursoNombreEn(),
            $solicitud->getCursoNombre(),
            $solicitud->getCursoCentro(),
            $this->formatDate($solicitud->getFechaInicioCurso()),
            $this->formatDate($solicitud->getFechaFinCurso()),
            $solicitud->getTipoCursoCodnum(),
            $solicitud->getTipoCursoNombreEs(),
            $solicitud->getTipoCursoNombreEn(),
            $solicitud->getTipoCursoNombre(),
            $solicitud->getEstadoNombreEs(),
            $solicitud->getEstadoNombreEn(),
            $solicitud->getEstadoPreferencia(),
        ];
    }

    private function formatDate(?\DateTimeInterface $date): ?string
    {
        return $date ? $date->format('Y-m-d') : null;
    }
}
