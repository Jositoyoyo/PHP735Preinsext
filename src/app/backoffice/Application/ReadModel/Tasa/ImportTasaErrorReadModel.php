<?php

namespace Backoffice\Application\ReadModel\Tasa;

class ImportTasaErrorReadModel
{
    /** @var string */ private $uxxiId; /** @var string */ private $cursoCodigo; /** @var string */ private $mensaje;
    public function __construct(string $uxxiId, string $cursoCodigo, string $mensaje) { $this->uxxiId=$uxxiId; $this->cursoCodigo=$cursoCodigo; $this->mensaje=$mensaje; }
    public function getUxxiId(): string { return $this->uxxiId; } public function getCursoCodigo(): string { return $this->cursoCodigo; } public function getMensaje(): string { return $this->mensaje; }
}
