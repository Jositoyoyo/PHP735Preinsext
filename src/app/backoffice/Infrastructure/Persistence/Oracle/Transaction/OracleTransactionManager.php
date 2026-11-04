<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Transaction;

use Backoffice\Application\Abstractions\Persistence\Transaction\TransactionManagerInterface;
use Base\Shared\Infrastructure\Persistence\Oracle\OracleConnection;

class OracleTransactionManager implements TransactionManagerInterface
{

    /** @var OracleConnection */ 
    private $connection;

    public function __construct(OracleConnection $connection)
    {
        $this->connection = $connection;
    }

    public function transactional(callable $operation)
    {
        $connection = $this->connection->getConnection();
        try {
            $result = $operation();
            if (!oci_commit($connection)) 
            {
                throw new \RuntimeException('Oracle commit failed.');
            }
            return $result;
        } catch (\Throwable $exception) {
            oci_rollback($connection);
            throw $exception;
        }
    }
}