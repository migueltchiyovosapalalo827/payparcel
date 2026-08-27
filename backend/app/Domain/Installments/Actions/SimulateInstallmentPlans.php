<?php

declare(strict_types=1);

namespace App\Domain\Installments\Actions;

use App\Domain\Installments\Services\InstallmentCalculator;
use App\Domain\Shared\ValueObjects\Money;
use InvalidArgumentException;

final readonly class SimulateInstallmentPlans
{
    public function __construct(
        private InstallmentCalculator $calculator,
    ) {}

    /**
     * @return list<array{number_of_installments: int, installment_amount: int, first_installment_amount: int, total_amount: int, currency: string}>
     */
    public function handle(Money $total): array
    {
        $plans = [];

        foreach (InstallmentCalculator::ALLOWED_COUNTS as $count) {
            try {
                $amounts = $this->calculator->split($total, $count);
            } catch (InvalidArgumentException) {
                continue; // total demasiado baixo para este plano
            }

            $plans[] = [
                'number_of_installments' => $count,
                'installment_amount' => intdiv($total->amount, $count),
                'first_installment_amount' => $amounts[0]->amount,
                'total_amount' => $total->amount,
                'currency' => $total->currency,
            ];
        }

        return $plans;
    }
}
