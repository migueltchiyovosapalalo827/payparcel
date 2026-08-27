<?php

declare(strict_types=1);

namespace App\Domain\Assistant\Actions;

use App\Domain\Assistant\DTOs\CustomerKnowledge;
use App\Domain\Customers\Models\Customer;
use App\Domain\Installments\Enums\InstallmentStatus;
use App\Domain\Installments\Models\Installment;
use App\Domain\Orders\Models\Order;

final class BuildCustomerKnowledge
{
    public function handle(Customer $customer): CustomerKnowledge
    {
        $customer->loadMissing('user');

        $orders = Order::query()
            ->where('customer_id', $customer->id)
            ->with(['installmentPlan.installments'])
            ->latest('id')
            ->limit(20)
            ->get();

        $allowed = [$customer->uuid];
        $planLines = [];
        $openCents = 0;
        $nextLine = null;

        foreach ($orders as $order) {
            $allowed[] = $order->uuid;
            $plan = $order->installmentPlan;
            if ($plan === null) {
                continue;
            }
            $allowed[] = $plan->uuid;
            $planLines[] = sprintf(
                '- Plano %s da compra %s: %dx, estado %s, total %d cêntimos',
                $plan->uuid,
                $order->reference,
                $plan->number_of_installments,
                $plan->status->value,
                $plan->total_amount,
            );

            foreach ($plan->installments as $installment) {
                $allowed[] = $installment->uuid;
                if (in_array($installment->status, [InstallmentStatus::Pending, InstallmentStatus::Overdue, InstallmentStatus::Processing], true)) {
                    $openCents += $installment->amount;
                    if ($nextLine === null) {
                        $nextLine = sprintf(
                            'n.º %d, %d cêntimos, vence %s, estado %s, uuid %s',
                            $installment->number,
                            $installment->amount,
                            $installment->due_date->toDateString(),
                            $installment->status->value,
                            $installment->uuid,
                        );
                    }
                }
            }
        }

        $upcoming = Installment::query()
            ->whereIn('status', [InstallmentStatus::Pending, InstallmentStatus::Overdue])
            ->whereHas('plan.order', fn ($query) => $query->where('customer_id', $customer->id))
            ->orderBy('due_date')
            ->limit(5)
            ->get();

        foreach ($upcoming as $installment) {
            $allowed[] = $installment->uuid;
        }

        $serialized = implode("\n", [
            'CLIENTE_UUID: '.$customer->uuid,
            'RESUMO: tens '.count($planLines).' plano(s) e '.$openCents.' cêntimos em aberto.',
            'TOTAL EM ABERTO: '.$openCents.' cêntimos',
            'PRÓXIMA PRESTAÇÃO: '.($nextLine ?? 'não há prestações pendentes'),
            "PLANOS:\n".($planLines === [] ? '- nenhum' : implode("\n", $planLines)),
        ]);

        return new CustomerKnowledge(
            customerUuid: $customer->uuid,
            serialized: $serialized,
            allowedUuids: array_values(array_unique($allowed)),
            email: $customer->user?->email,
        );
    }
}
