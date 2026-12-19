<?php

namespace Tests\Backoffice\Unit\Infrastructure\Document;

use Backoffice\Application\Abstractions\Document\GeneratedDocument;
use Backoffice\Infrastructure\Document\LocalPresupuestoDocumentStorage;
use PHPUnit\Framework\TestCase;

class LocalPresupuestoDocumentStorageTest extends TestCase
{
    /** @var string */
    private $directory;

    protected function setUp(): void
    {
        $this->directory = sys_get_temp_dir() . '/preinsext-budget-' . bin2hex(random_bytes(6));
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

    public function testStoresReadsAndDeletesWithHash(): void
    {
        $storage = new LocalPresupuestoDocumentStorage($this->directory);
        $stored = $storage->store(10, new GeneratedDocument('%PDF-test', 'quote.pdf'));
        self::assertSame('%PDF-test', $storage->read($stored->getPath()));
        self::assertSame(hash('sha256', '%PDF-test'), $stored->getSha256());
        $storage->delete($stored->getPath());
        self::assertFileNotExists($stored->getPath());
    }
}
