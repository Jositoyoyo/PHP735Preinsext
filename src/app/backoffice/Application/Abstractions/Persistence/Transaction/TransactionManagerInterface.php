<?php

namespace Backoffice\Application\Abstractions\Persistence\Transaction;

interface TransactionManagerInterface
{
    /**
     * @return mixed
     */
    public function transactional(callable $operation);
}
