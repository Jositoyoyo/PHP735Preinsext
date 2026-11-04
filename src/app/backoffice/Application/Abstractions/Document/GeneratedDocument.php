<?php

namespace Backoffice\Application\Abstractions\Document;

class GeneratedDocument
{
    /** @var string */
    private $content;
    /** @var string */
    private $filename;
    /** @var string */
    private $mimeType;

    public function __construct(string $content, string $filename, string $mimeType = 'application/pdf')
    {
        if ($content === '' || trim($filename) === '') {
            throw new \InvalidArgumentException('Generated document is empty.');
        }
        $this->content = $content;
        $this->filename = $filename;
        $this->mimeType = $mimeType;
    }

    public function getContent(): string
    {
        return $this->content;
    }
    public function getFilename(): string
    {
        return $this->filename;
    }
    public function getMimeType(): string
    {
        return $this->mimeType;
    }
}
