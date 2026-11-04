<?php

namespace Backoffice\Infrastructure\Document;

use Backoffice\Application\Abstractions\Document\GeneratedDocument;
use Backoffice\Application\Abstractions\Document\PresupuestoDocumentStorageInterface;
use Backoffice\Domain\Entity\Presupuesto\PresupuestoPdf;

class LocalPresupuestoDocumentStorage implements PresupuestoDocumentStorageInterface
{
    
    /** @var string */
    private $baseDirectory;

    public function __construct(string $baseDirectory)
    {
        $this->baseDirectory = rtrim($baseDirectory, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'presupuestos';
    }

    public function store(string $solicitudId, GeneratedDocument $document): PresupuestoPdf
    {

        if (preg_match('/^[1-9]\d*$/', $solicitudId) !== 1) 
        {
            throw new \InvalidArgumentException('Invalid request identifier.');
        }

        $directory = $this->baseDirectory . DIRECTORY_SEPARATOR . $solicitudId;

        if (!is_dir($directory) && !mkdir($directory, 0770, true) && !is_dir($directory)) 
        {
            throw new \RuntimeException('Unable to create private budget directory.');
        }

        $name = preg_replace('/[^A-Za-z0-9_.-]/', '_', $document->getFilename());
        $path = $directory . DIRECTORY_SEPARATOR . $name;
        $temporary = $path . '.tmp-' . bin2hex(random_bytes(6));
        
        if (file_put_contents($temporary, $document->getContent(), LOCK_EX) === false || !rename($temporary, $path)) 
        {
            if (is_file($temporary)) 
            {
                unlink($temporary);
            }
            throw new \RuntimeException('Unable to store budget document.');
        }

        @chmod($path, 0660);
        return PresupuestoPdf::create(
            $name,
            $path,
            $document->getMimeType(),
            (int) filesize($path),
            hash_file('sha256', $path)
        );
    }

    public function read(string $path): string
    {
        $this->assertInsideBase($path);
        if (!is_file($path) || !is_readable($path)) {
            throw new \RuntimeException('Budget document is not readable.');
        }
        $content = file_get_contents($path);
        if ($content === false || $content === '') {
            throw new \RuntimeException('Budget document is empty.');
        }
        return $content;
    }

    public function delete(string $path): void
    {
        $this->assertInsideBase($path);
        if (is_file($path)) {
            unlink($path);
        }
    }

    private function assertInsideBase(string $path): void
    {
        $normalizedBase = str_replace('\\', '/', $this->baseDirectory) . '/';
        $normalizedPath = str_replace('\\', '/', $path);
        if (strpos($normalizedPath, $normalizedBase) !== 0) {
            throw new \RuntimeException('Invalid budget document path.');
        }
    }
}
