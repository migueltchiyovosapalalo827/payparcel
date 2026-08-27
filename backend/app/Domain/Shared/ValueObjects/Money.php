<?php

declare(strict_types=1);

namespace App\Domain\Shared\ValueObjects;

use InvalidArgumentException;

/**
 * Montante monetário em cêntimos (minor units). Ver ADR-008.
 */
final readonly class Money
{
    public function __construct(
        public int $amount,
        public string $currency = 'EUR',
    ) {
        if ($amount < 0) {
            throw new InvalidArgumentException('O montante não pode ser negativo.');
        }
    }

    public static function fromCents(int $amount, string $currency = 'EUR'): self
    {
        return new self($amount, $currency);
    }

    public static function zero(string $currency = 'EUR'): self
    {
        return new self(0, $currency);
    }

    public function add(self $other): self
    {
        $this->assertSameCurrency($other);

        return new self($this->amount + $other->amount, $this->currency);
    }

    public function subtract(self $other): self
    {
        $this->assertSameCurrency($other);

        return new self($this->amount - $other->amount, $this->currency);
    }

    public function multiply(int $factor): self
    {
        if ($factor < 0) {
            throw new InvalidArgumentException('O factor não pode ser negativo.');
        }

        return new self($this->amount * $factor, $this->currency);
    }

    public function equals(self $other): bool
    {
        return $this->amount === $other->amount && $this->currency === $other->currency;
    }

    public function isZero(): bool
    {
        return $this->amount === 0;
    }

    public function formatted(): string
    {
        $value = sprintf('%d,%02d', intdiv($this->amount, 100), $this->amount % 100);

        return $this->currency === 'EUR' ? "€{$value}" : "{$value} {$this->currency}";
    }

    private function assertSameCurrency(self $other): void
    {
        if ($this->currency !== $other->currency) {
            throw new InvalidArgumentException("Moedas diferentes: {$this->currency} vs {$other->currency}.");
        }
    }
}
