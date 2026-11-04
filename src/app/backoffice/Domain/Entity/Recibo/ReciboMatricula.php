<?php

namespace Backoffice\Domain\Entity\Recibo;

class ReciboMatricula
{
    public const STATUS_PAID = 'PAID';
    public const STATUS_PENDING = 'PENDING_PAYMENT';
    public const PAYMENT_CARD = 'CARD';
    public const PAYMENT_BANK_TRANSFER = 'BANK_TRANSFER';

    /** @var string */
    private $reference;
    /** @var \DateTimeImmutable */
    private $issuedAt;
    /** @var string */
    private $amount;
    /** @var \DateTimeImmutable|null */
    private $collectedAt;
    /** @var string|null */
    private $collectedAmount;
    /** @var string|null */
    private $paymentMethod;
    /** @var bool */
    private $valid;

    public function __construct(string $reference, \DateTimeInterface $issuedAt, string $amount, ?\DateTimeInterface $collectedAt, ?string $collectedAmount, ?string $paymentMethod, bool $valid)
    {
        $reference = trim($reference);
        if ($reference === '') {
            throw new \InvalidArgumentException('Receipt reference is required.');
        }
        if ($paymentMethod === '') {
            throw new \InvalidArgumentException('Unknown payment method.');
        }
        $this->reference = $reference;
        $this->issuedAt = self::immutable($issuedAt);
        $this->amount = self::decimal($amount);
        $this->collectedAt = $collectedAt === null ? null : self::immutable($collectedAt);
        $this->collectedAmount = $collectedAmount === null ? null : self::decimal($collectedAmount);
        $this->paymentMethod = $paymentMethod;
        $this->valid = $valid;
    }

    public function getReference(): string { return $this->reference; }
    public function getIssuedAt(): \DateTimeImmutable { return $this->issuedAt; }
    public function getAmount(): string { return $this->amount; }
    public function getCollectedAt(): ?\DateTimeImmutable { return $this->collectedAt; }
    public function getCollectedAmount(): ?string { return $this->collectedAmount; }
    public function getPaymentMethod(): ?string { return $this->paymentMethod; }
    public function isValid(): bool { return $this->valid; }
    public function isPaid(): bool { return $this->collectedAt !== null && $this->collectedAmount !== null; }
    public function getStatus(): string { return $this->isPaid() ? self::STATUS_PAID : self::STATUS_PENDING; }

    private static function decimal(string $value): string
    {
        $value = trim(str_replace(',', '.', $value));
        if (!preg_match('/^-?\d+(?:\.\d+)?$/', $value)) {
            throw new \InvalidArgumentException('Invalid decimal amount.');
        }
        $negative = strpos($value, '-') === 0;
        $unsigned = ltrim($value, '-');
        $parts = explode('.', $unsigned, 2);
        $fraction = substr(str_pad($parts[1] ?? '', 2, '0'), 0, 2);
        return ($negative ? '-' : '') . ltrim($parts[0], '0') . ($parts[0] === '0' || ltrim($parts[0], '0') === '' ? '0' : '') . '.' . $fraction;
    }

    private static function immutable(\DateTimeInterface $value): \DateTimeImmutable
    {
        return new \DateTimeImmutable($value->format('Y-m-d H:i:s.u'), $value->getTimezone());
    }
}
