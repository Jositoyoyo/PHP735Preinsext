<?php

namespace Backoffice\Application\UseCase\Curso\ImportPlanesPreins;

class ImportPlanesPreinsCommand
{
    /** @var int */
    private $periodoCodnum;
    /** @var string */
    private $courseCode;
    /** @var array */
    private $selected;
    /** @var string */
    private $expectedYear;
    /** @var string */
    private $courseType;

    public function __construct(string $periodoCodnum, string $courseCode = '', array $selected = [], string $expectedYear = '', string $courseType = '')
    {
        $this->periodoCodnum = $periodoCodnum;
        $this->courseCode = trim($courseCode);
        $this->selected = $selected;
        $this->expectedYear = $expectedYear;
        $this->courseType = trim($courseType);
    }

    public function getPeriodoCodnum(): string
    {
        return $this->periodoCodnum;
    }

    public function getCourseCode(): string { return $this->courseCode; }
    public function getSelected(): array { return $this->selected; }
    public function getExpectedYear(): string { return $this->expectedYear; }
    public function getCourseType(): string { return $this->courseType; }
}
