<?php

namespace Backoffice\Application\Service\Recibo;

use Backoffice\Application\ReadModel\Recibo\CartaConfirmacionMatriculaViewData;
use Backoffice\Application\ReadModel\Solicitud\SolicitudDetailReadModel;

class CartaConfirmacionMatriculaViewDataFactory
{
    public function create(SolicitudDetailReadModel $solicitud): CartaConfirmacionMatriculaViewData
    {

        $locale = strtolower(trim((string) $solicitud->getIdiomaFormulario())) === 'en' ? 'en' : 'es';
        $usesAlternativeDates = strtoupper(trim((string) $solicitud->getOtraFecha())) === 'S';
        $courseStart = $usesAlternativeDates ? $solicitud->getOtraFechaInicio() : $solicitud->getCursoFechaInicio();
        $courseEnd = $usesAlternativeDates ? $solicitud->getOtraFechaFin() : $solicitud->getCursoFechaFin();
        $courseName = $this->localized(
            $locale,
            $solicitud->getCursoNombreEs(),
            $solicitud->getCursoNombreEn()
        );
        if ($courseName === '') {
            $courseName = $this->localized(
                $locale,
                $solicitud->getTipoCursoNombreEs(),
                $solicitud->getTipoCursoNombreEn()
            );
        }
        if ($courseName === '') {
            $courseName = trim((string) $solicitud->getCursoCodalf());
        }

        $hasAccommodation = strtoupper(trim((string) $solicitud->getAlojCheck())) === 'S'
            && strtoupper(trim((string) $solicitud->getAlojNoCheck())) !== 'S';

        return new CartaConfirmacionMatriculaViewData([
            'issuedOn' => new \DateTimeImmutable('today'),
            'solicitudId' => $solicitud->getCodnum(),
            'studentName' => trim((string) $solicitud->getNombre() . ' ' . (string) $solicitud->getApellidos()),
            'addressLines' => $this->addressLines($solicitud, $locale),
            'locale' => $locale,
            'salutation' => $this->salutation($solicitud),
            'courseName' => $courseName,
            'courseStart' => $courseStart,
            'courseEnd' => $courseEnd,
            'hasAccommodation' => $hasAccommodation,
            'accommodationType' => $hasAccommodation
                ? ($this->localized(
                    $locale,
                    $solicitud->getAlojTipoNombreEs(),
                    $solicitud->getAlojTipoNombreEn()
                ) ?: trim((string) $solicitud->getAlojTipoCodigo()))
                : null,
            'accommodationStart' => $hasAccommodation ? $solicitud->getAlojFechaInicio() : null,
            'accommodationEnd' => $hasAccommodation ? $solicitud->getAlojFechaFin() : null,
        ]);
    }

    private function localized(string $locale, ?string $spanish, ?string $english): string
    {
        $primary = $locale === 'en' ? $english : $spanish;
        $fallback = $locale === 'en' ? $spanish : $english;
        return trim((string) ($primary ?: $fallback));
    }

    private function addressLines(SolicitudDetailReadModel $solicitud, string $locale): array
    {
        $postalLocation = trim(implode(' - ', array_filter([
            trim((string) $solicitud->getCodigoPostal()),
            trim((string) $solicitud->getProvinciaTexto()),
        ], static function (string $value): bool {
            return $value !== '';
        })));

        return array_values(array_filter([
            trim((string) $solicitud->getDomicilio()),
            $postalLocation,
            $this->localized(
                $locale,
                $solicitud->getPaisDomicilioNombreEs(),
                $solicitud->getPaisDomicilioNombreEn()
            ),
        ], static function (string $value): bool {
            return $value !== '';
        }));
    }

    private function salutation(SolicitudDetailReadModel $solicitud): string
    {
        $description = mb_strtolower(trim(implode(' ', array_filter([
            $solicitud->getSexoNombreEs(),
            $solicitud->getSexoNombreEn(),
        ]))));
        if (preg_match('/mujer|femenin|female|woman/', $description)) {
            return 'feminine';
        }
        if (preg_match('/hombre|masculin|male|man/', $description)) {
            return 'masculine';
        }
        return 'neutral';
    }
}