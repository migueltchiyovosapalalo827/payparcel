<?php

declare(strict_types=1);

namespace App\Domain\Installments\Actions;

use App\Domain\Installments\Enums\InstallmentStatus;
use App\Domain\Installments\Models\Installment;
use App\Domain\Installments\Services\InstallmentStateMachine;

final readonly class MarkOverdueInstallments
{
    public function __construct(
        private InstallmentStateMachine $stateMachine,
    ) {}

    /**
     * Marca como overdue as prestações pending com vencimento no passado.
     *
     * @return int número de prestações marcadas
     */
    public function handle(): int
    {
        $count = 0;

        Installment::query()
            ->where('status', InstallmentStatus::Pending)
            ->whereDate('due_date', '<', today())
            ->orderBy('id')
            ->chunkById(200, function ($installments) use (&$count): void {
                foreach ($installments as $installment) {
                    $this->stateMachine->transition($installment, InstallmentStatus::Overdue);
                    $count++;
                }
            });

        return $count;
    }
}
