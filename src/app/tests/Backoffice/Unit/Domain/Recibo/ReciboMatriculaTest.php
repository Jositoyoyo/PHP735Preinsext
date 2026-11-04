<?php

namespace Tests\Backoffice\Unit\Domain\Recibo;

use Backoffice\Domain\Entity\Recibo\ReciboMatricula;
use PHPUnit\Framework\TestCase;

class ReciboMatriculaTest extends TestCase
{
    public function testDerivesPaidStateOnlyWithBothCollectionFields(): void
    {
        $paid = new ReciboMatricula('R-1', new \DateTimeImmutable('2026-08-01'), '-108', new \DateTimeImmutable('2026-08-02'), '0', ReciboMatricula::PAYMENT_CARD, true);
        $partial = new ReciboMatricula('R-2', new \DateTimeImmutable('2026-08-01'), '130.5', new \DateTimeImmutable('2026-08-02'), null, null, true);

        self::assertTrue($paid->isPaid());
        self::assertSame('-108.00', $paid->getAmount());
        self::assertSame('0.00', $paid->getCollectedAmount());
        self::assertFalse($partial->isPaid());
        self::assertSame(ReciboMatricula::STATUS_PENDING, $partial->getStatus());
    }

    public function testPreservesValidityAndPaymentMethod(): void
    {
        $receipt = new ReciboMatricula('  R-3  ', new \DateTimeImmutable('2026-08-01'), '10.10', null, null, ReciboMatricula::PAYMENT_CARD, false);

        self::assertSame('R-3', $receipt->getReference());
        self::assertFalse($receipt->isValid());
        self::assertSame(ReciboMatricula::PAYMENT_CARD, $receipt->getPaymentMethod());

        $transfer = new ReciboMatricula('R-4', new \DateTimeImmutable('2026-08-01'), '10', null, null, ReciboMatricula::PAYMENT_BANK_TRANSFER, true);
        self::assertSame(ReciboMatricula::PAYMENT_BANK_TRANSFER, $transfer->getPaymentMethod());
    }

    public function testRejectsEmptyReferenceAndUnknownPaymentMethod(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new ReciboMatricula('', new \DateTimeImmutable(), '10', null, null, 'CASH', true);
    }
}
