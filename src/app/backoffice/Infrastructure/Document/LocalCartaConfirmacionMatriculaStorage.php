<?php

namespace Backoffice\Infrastructure\Document;

use Backoffice\Application\Abstractions\Document\CartaConfirmacionMatriculaStorageInterface;
use Backoffice\Application\Abstractions\Document\GeneratedDocument;

class LocalCartaConfirmacionMatriculaStorage implements CartaConfirmacionMatriculaStorageInterface
{
    /** @var string */
    private $baseDirectory;

    public function __construct(string $baseDirectory)
    {
        $this->baseDirectory = rtrim($baseDirectory, DIRECTORY_SEPARATOR);
    }

    public function store(string $solicitudId, GeneratedDocument $document): string
    {
        if (preg_match('/^[1-9]\d*$/', $solicitudId) !== 1) {
            throw new \InvalidArgumentException('Invalid request identifier.');
        }

        $directory = $this->baseDirectory . DIRECTORY_SEPARATOR . $solicitudId;
        if (!is_dir($directory) && !mkdir($directory, 0770, true) && !is_dir($directory)) {
            throw new \RuntimeException('Unable to create letter directory.');
        }

        $filename = preg_replace('/[^A-Za-z0-9_.-]/', '_', $document->getFilename());
        $path = $directory . DIRECTORY_SEPARATOR
            . pathinfo($filename, PATHINFO_FILENAME)
            . '-' . date('YmdHis') . '-' . bin2hex(random_bytes(6))
            . '.pdf';
        $temporary = $path . '.tmp-' . bin2hex(random_bytes(6));

        if (file_put_contents($temporary, $document->getContent(), LOCK_EX) === false
            || !rename($temporary, $path)) {
            if (is_file($temporary)) {
                unlink($temporary);
            }
            throw new \RuntimeException('Unable to store letter document.');
        }

        @chmod($path, 0660);

        return $path;
    }
}
