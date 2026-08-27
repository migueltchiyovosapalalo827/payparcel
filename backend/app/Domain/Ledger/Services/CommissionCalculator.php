<?php

declare(strict_types=1);

namespace App\Domain\Ledger\Services;

use InvalidArgumentException;

/**
 * Comissão em cêntimos a partir de uma taxa NUMERIC(5,4), sem floats.
 * Ex.: total 60000, taxa "0.0300" → 1800.
 */
final readonly class CommissionCalculator
{
    public function fee(int $total, string $rate): int
    {
        if ($total < 0) {
            throw new InvalidArgumentException('O total não pode ser negativo.');
        }

        $bps = $this->toBasisPoints($rate);

        return intdiv($total * $bps, 10_000);
    }

    private function toBasisPoints(string $rate): int
    {
        $parts = explode('.', $rate, 2);
        $whole = (int) ($parts[0] !== '' ? $parts[0] : '0');
        $fraction = str_pad(substr($parts[1] ?? '0', 0, 4), 4, '0');

        return ($whole * 10_000) + (int) $fraction;
    }
}
