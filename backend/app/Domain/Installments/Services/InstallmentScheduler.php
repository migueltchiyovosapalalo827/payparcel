<?php

declare(strict_types=1);

namespace App\Domain\Installments\Services;

use Carbon\CarbonImmutable;

/**
 * Datas de vencimento (05-dominio-financeiro.md §6): 1.ª prestação em
 * first_payment_at; a n-ésima em first_payment_at + (n-1) meses, ancorada
 * ao dia original — se o mês não tiver esse dia, usa o último dia do mês.
 */
final readonly class InstallmentScheduler
{
    /**
     * @return list<CarbonImmutable> datas por prestação, índice 0 = 1.ª prestação
     */
    public function schedule(CarbonImmutable $firstPaymentAt, int $numberOfInstallments): array
    {
        $dates = [];

        for ($i = 0; $i < $numberOfInstallments; $i++) {
            $dates[] = $firstPaymentAt->addMonthsNoOverflow($i);
        }

        return $dates;
    }
}
