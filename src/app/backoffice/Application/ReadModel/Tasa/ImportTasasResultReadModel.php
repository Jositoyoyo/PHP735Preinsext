<?php

namespace Backoffice\Application\ReadModel\Tasa;

class ImportTasasResultReadModel
{
    /** @var int */ private $totalLeidas; /** @var int */ private $totalCreadas=0;
    /** @var int */ private $totalActualizadas=0; /** @var int */ private $totalSinCambios=0;
    /** @var ImportTasaErrorReadModel[] */ private $errores=[];
    public function __construct(int $totalLeidas) { $this->totalLeidas=$totalLeidas; }
    public function created(): void { $this->totalCreadas++; } public function updated(): void { $this->totalActualizadas++; }
    public function unchanged(): void { $this->totalSinCambios++; } public function addError(ImportTasaErrorReadModel $error): void { $this->errores[]=$error; }
    public function getTotalLeidas(): int { return $this->totalLeidas; } public function getTotalCreadas(): int { return $this->totalCreadas; }
    public function getTotalActualizadas(): int { return $this->totalActualizadas; } public function getTotalSinCambios(): int { return $this->totalSinCambios; }
    public function getTotalConError(): int { return count($this->errores); } public function getErrores(): array { return $this->errores; }
}
