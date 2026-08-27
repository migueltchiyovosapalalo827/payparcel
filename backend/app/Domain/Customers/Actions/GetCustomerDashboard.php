<?php

declare(strict_types=1);

namespace App\Domain\Customers\Actions;

use App\Domain\Customers\Models\Customer;
use App\Domain\Installments\Enums\InstallmentPlanStatus;
use App\Domain\Installments\Enums\InstallmentStatus;
use App\Domain\Installments\Models\Installment;
use App\Domain\Installments\Models\InstallmentPlan;
use App\Domain\Orders\Models\Order;

final readonly class GetCustomerDashboard
{
    /**
     * @return array<string, mixed>
     */
    public function handle(Customer $customer): array
    {
        $next = Installment::query()
            ->whereHas('plan.order', fn ($query) => $query->where('customer_id', $customer->id))
            ->whereIn('status', [InstallmentStatus::Pending, InstallmentStatus::Overdue, InstallmentStatus::Processing])
            ->with('plan.order.merchant')
            ->orderBy('due_date')
            ->orderBy('number')
            ->first();

        $installments = Installment::query()
            ->whereHas('plan.order', fn ($query) => $query->where('customer_id', $customer->id));

        $totalPaid = (int) (clone $installments)->where('status', InstallmentStatus::Paid)->sum('amount');
        $totalRemaining = (int) (clone $installments)
            ->whereIn('status', [InstallmentStatus::Pending, InstallmentStatus::Overdue, InstallmentStatus::Processing])
            ->sum('amount');

        $activePlans = (int) InstallmentPlan::query()
            ->whereHas('order', fn ($query) => $query->where('customer_id', $customer->id))
            ->where('status', InstallmentPlanStatus::Active)
            ->count();

        $recentOrders = Order::query()
            ->where('customer_id', $customer->id)
            ->with('merchant', 'installmentPlan')
            ->latest()
            ->limit(5)
            ->get();

        return [
            'next_payment' => $next === null ? null : [
                'uuid' => $next->uuid,
                'amount' => $next->amount,
                'currency' => $next->plan?->order->currency ?? 'EUR',
                'due_date' => $next->due_date->toDateString(),
                'status' => $next->status->value,
                'number' => $next->number,
                'order_uuid' => $next->plan?->order?->uuid,
                'order_reference' => $next->plan?->order?->reference,
                'merchant_name' => $next->plan?->order?->merchant?->name,
            ],
            'totals' => [
                'paid' => $totalPaid,
                'remaining' => $totalRemaining,
                'currency' => 'EUR',
            ],
            'active_plans' => $activePlans,
            'recent_orders' => $recentOrders,
        ];
    }
}
