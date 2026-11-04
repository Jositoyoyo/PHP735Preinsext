<?php

namespace Console\Infrastructure\FileSystem;

use Base\Shared\Contract\FileSystem\FileStorageInterface;
use Base\Shared\Contract\FileSystem\StoredFile;
use RuntimeException;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class LocalFileSystemStorage implements FileStorageInterface
{
    public function save(UploadedFile $file, string $fileName, string $uploadDir): StoredFile
    {
        $uploadDir = rtrim($uploadDir, DIRECTORY_SEPARATOR);
        $targetDir = $uploadDir . DIRECTORY_SEPARATOR;

        if (!is_dir($targetDir) && !mkdir($targetDir, 0777, true) && !is_dir($targetDir)) {
            throw new RuntimeException('No se pudo crear el directorio: ' . $targetDir);
        }

        $extension = $file->guessExtension();
        if ($extension === null || $extension === '') {
            $extension = $file->getClientOriginalExtension();
        }
        if ($extension === '') {
            $extension = 'bin';
        }

        $safeFileName = $this->sanitizeFileName($fileName);
        $extension = $this->sanitizeExtension($extension);
        $finalName = $safeFileName . '.' . $extension;
        $fullPath = $targetDir . $finalName;
        $size = (int) $file->getSize();
        $originalName = $file->getClientOriginalName();

        $file->move($targetDir, $finalName);

        if (!is_file($fullPath)) {
            throw new RuntimeException('No se pudo guardar el fichero: ' . $fullPath);
        }

        return new StoredFile(
            $originalName,
            $safeFileName,
            $finalName,
            $extension,
            $uploadDir,
            $targetDir,
            $fullPath,
            $size
        );
    }

    public function delete(string $fullPath): void
    {
        if ($fullPath !== '' && is_file($fullPath)) {
            unlink($fullPath);
        }
    }

    private function sanitizeFileName(string $name): string
    {
        $name = preg_replace('/[^A-Za-z0-9_\-]/', '_', $name);
        if ($name === null) {
            return 'file';
        }

        $name = strtolower(trim($name, '_'));

        return $name !== '' ? $name : 'file';
    }

    private function sanitizeExtension(string $extension): string
    {
        $extension = preg_replace('/[^A-Za-z0-9]/', '', $extension);
        if ($extension === null) {
            return 'bin';
        }

        $extension = strtolower($extension);

        return $extension !== '' ? $extension : 'bin';
    }
}
