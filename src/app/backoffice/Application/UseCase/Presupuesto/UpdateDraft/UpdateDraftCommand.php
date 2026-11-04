<?php

namespace Backoffice\Application\UseCase\Presupuesto\UpdateDraft;

class UpdateDraftCommand
{
    /** @var string */
    private $id;
    /** @var string */
    private $rowVersion;
    /** @var array */
    private $lines;
    /** @var string */
    private $userId;

    public function __construct(
        string $id,
        string $rowVersion,
        array $lines,
        string $userId
    )
    {
        $this->id = $id;
        $this->rowVersion = $rowVersion;
        $this->lines = $lines;
        $this->userId = $userId;
    }

    public function getId(): string
    {
        return $this->id;
    }
    public function getRowVersion(): string
    {
        return $this->rowVersion;
    }
    public function getLines(): array
    {
        return $this->lines;
    }
    public function getUserId(): string
    {
        return $this->userId;
    }
}
