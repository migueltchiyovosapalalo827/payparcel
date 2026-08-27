<?php

declare(strict_types=1);

namespace App\Domain\Notifications\Actions;

use App\Domain\Installments\Enums\InstallmentStatus;
use App\Domain\Installments\Models\Installment;
use App\Domain\Notifications\Jobs\NotifyInstallmentDue;

final readonly class SendDueReminders
{
    /**
     * @return array{dispatched: int}
     */
    public function handle(): array
    {
        $dispatched = 0;

        foreach ([3, 1] as $days) {
            $dueDate = today()->addDays($days);

            $installments = Installment::query()
                ->whereIn('status', [InstallmentStatus::Pending, InstallmentStatus::Overdue])
                ->whereDate('due_date', $dueDate)
                ->with('plan.order.customer.user')
                ->get();

            foreach ($installments as $installment) {
                NotifyInstallmentDue::dispatch($installment, $days);
                $dispatched++;
            }
        }

        return ['dispatched' => $dispatched];
    }
}
