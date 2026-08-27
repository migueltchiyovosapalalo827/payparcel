<?php

declare(strict_types=1);

namespace App\Domain\Installments\Services;

use App\Domain\Shared\ValueObjects\Money;
use InvalidArgumentException;

/**
 * Cálculo documentado em 05-dominio-financeiro.md §6:
 * base = floor(total / n); o resto soma-se à 1.ª prestação.
 * Invariante: SUM(prestações) = total.
 */
final readonly class InstallmentCalculator
{
    /** @var list<int> */
    public const ALLOWED_COUNTS = [3, 4, 6, 12];

    /**
     * @return list<Money> valores por prestação, índice 0 = 1.ª prestação
     */
    public function split(Money $total, int $numberOfInstallments): array
    {
        if (! in_array($numberOfInstallments, self::ALLOWED_COUNTS, true)) {
            throw new InvalidArgumentException("Número de prestações inválido: {$numberOfInstallments}.");
        }

        $base = intdiv($total->amount, $numberOfInstallments);

        if ($base < 1) {
            throw new InvalidArgumentException('Total demasiado baixo para este número de prestações.');
        }

        $remainder = $total->amount - ($base * $numberOfInstallments);

        $amounts = [Money::fromCents($base + $remainder, $total->currency)];

        for ($i = 1; $i < $numberOfInstallments; $i++) {
            $amounts[] = Money::fromCents($base, $total->currency);
        }

        return $amounts;
    }
}
