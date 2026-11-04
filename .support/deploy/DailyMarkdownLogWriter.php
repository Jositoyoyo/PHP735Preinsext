<?php

namespace Preinsext\Support\Deploy;

use InvalidArgumentException;
use RuntimeException;

final class DailyMarkdownLogWriter
{
    /** @var string */
    private $directory;

    public function __construct(string $directory)
    {
        $this->directory = rtrim($directory, '/\\');
    }

    public function append(string $filename, string $header, string $entry): string
    {
        $this->assertFilename($filename);
        $this->ensureDirectoryExists();

        $path = $this->directory . DIRECTORY_SEPARATOR . $filename;
        $handle = fopen($path, 'c+b');

        if ($handle === false) {
            throw new RuntimeException("No se puede abrir el historial: {$path}");
        }

        try {
            if (!flock($handle, LOCK_EX)) {
                throw new RuntimeException("No se puede bloquear el historial: {$path}");
            }

            if (fseek($handle, 0, SEEK_END) !== 0) {
                throw new RuntimeException("No se puede posicionar el historial: {$path}");
            }

            $content = ftell($handle) === 0 ? $header . $entry : $entry;

            if (!$this->writeAll($handle, $content) || !fflush($handle)) {
                throw new RuntimeException("No se puede escribir el historial: {$path}");
            }
        } finally {
            flock($handle, LOCK_UN);
            fclose($handle);
        }

        return $path;
    }

    private function assertFilename(string $filename): void
    {
        if ($filename === '' || basename($filename) !== $filename) {
            throw new InvalidArgumentException("Nombre de fichero de historial no valido: {$filename}");
        }
    }

    private function ensureDirectoryExists(): void
    {
        if (is_dir($this->directory)) {
            return;
        }

        if (!mkdir($this->directory, 0777, true) && !is_dir($this->directory)) {
            throw new RuntimeException("No se puede crear el directorio del historial: {$this->directory}");
        }
    }

    /**
     * @param resource $handle
     */
    private function writeAll($handle, string $content): bool
    {
        $length = strlen($content);
        $written = 0;

        while ($written < $length) {
            $bytes = fwrite($handle, substr($content, $written));

            if ($bytes === false || $bytes === 0) {
                return false;
            }

            $written += $bytes;
        }

        return true;
    }
}
