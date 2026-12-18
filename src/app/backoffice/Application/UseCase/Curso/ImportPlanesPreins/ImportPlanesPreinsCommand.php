<?php

namespace Backoffice\Application\UseCase\Curso\ImportPlanesPreins;

class ImportPlanesPreinsCommand
{
    /** @var int */
    private $periodoCodnum;
    private $courseCode;
    private $selected;
    private $expectedYear;

    public function __construct(string $periodoCodnum, string $courseCode = '', array $selected = [], string $expectedYear = '')
    {
        $this->periodoCodnum = $periodoCodnum;
        $this->courseCode = trim($courseCode);
        $this->selected = $selected;
        $this->expectedYear = $expectedYear;
    }

    public function getPeriodoCodnum(): string
    {
        return $this->periodoCodnum;
    }

    public function getCourseCode(): string { return $this->courseCode; }
    public function getSelected(): array { return $this->selected; }
    public function getExpectedYear(): string { return $this->expectedYear; }
}
