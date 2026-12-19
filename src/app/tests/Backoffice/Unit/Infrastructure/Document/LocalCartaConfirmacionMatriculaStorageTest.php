<?php

namespace Tests\Backoffice\Unit\Infrastructure\Document;

use Backoffice\Application\Abstractions\Document\GeneratedDocument;
use Backoffice\Infrastructure\Document\LocalCartaConfirmacionMatriculaStorage;
use PHPUnit\Framework\TestCase;

class LocalCartaConfirmacionMatriculaStorageTest extends TestCase
{
    /** @var string */
    private $directory;

    protected function setUp(): void
    {
        $this->directory = sys_get_temp_dir() . '/preinsext-letter-' . bin2hex(random_bytes(6));
    }

    protected function tearDown(): void
    {
        if (!is_dir($this->directory)) {
            return;
        }
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($this->directory, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST
        );
        foreach ($iterator as $item) {
            $item->isDir() ? rmdir($item->getPathname()) : unlink($item->getPathname());
        }
        rmdir($this->directory);
    }

    public function testStoresEachLetterWithAUniqueFilename(): void
    {
        $storage = new LocalCartaConfirmacionMatriculaStorage($this->directory);
        $first = $storage->store('19', new GeneratedDocument('%PDF-first', 'letter.pdf'));
        $second = $storage->store('19', new GeneratedDocument('%PDF-second', 'letter.pdf'));

        self::assertFileExists($first);
        self::assertFileExists($second);
        self::assertNotSame($first, $second);
        self::assertSame('%PDF-first', file_get_contents($first));
        self::assertSame('%PDF-second', file_get_contents($second));
    }
}
