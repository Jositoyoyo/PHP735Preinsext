<?php

namespace Tests\Backoffice\Unit\Application\Support\Presupuesto;

use Backoffice\Application\Abstractions\Persistence\Transaction\TransactionManagerInterface;

class ImmediateTransactionManager implements TransactionManagerInterface
{
    public $calls = 0;
    public $rollbacks = 0;
    private $failure;

    public function __construct(?\Throwable $failure = null)
    {
        $this->failure = $failure;
    }

    public function transactional(callable $operation)
    {
        ++$this->calls;
        try {
            if ($this->failure !== null) {
                throw $this->failure;
            }
            return $operation();
        } catch (\Throwable $exception) {
            ++$this->rollbacks;
            throw $exception;
        }
    }
}
