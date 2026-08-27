<?php

declare(strict_types=1);

namespace App\Domain\Risk\Actions;

use App\Domain\Installments\Enums\InstallmentPlanStatus;
use App\Domain\Installments\Enums\InstallmentStatus;
use App\Domain\Installments\Models\Installment;
use App\Domain\Installments\Models\InstallmentPlan;
use App\Domain\Orders\Enums\OrderStatus;
use App\Domain\Orders\Models\Order;
use App\Domain\Payments\Enums\PaymentStatus;
use App\Domain\Payments\Models\Payment;
use App\Domain\Risk\DTOs\RiskSignals;
use App\Domain\Risk\Models\RiskAssessment;
use App\Domain\Risk\Services\RuleBasedRiskEngine;

final readonly class AssessOrderRisk
{
    public function __construct(
        private RuleBasedRiskEngine $engine,
    ) {}

    public function handle(Order $order): RiskAssessment
    {
        $order->loadMissing('customer');
        $customer = $order->customer;
        $customerId = $order->customer_id;

        $historicalAverage = Order::query()
            ->where('customer_id', $customerId)
            ->where('id', '!=', $order->id)
            ->whereIn('status', [
                OrderStatus::Approved->value,
                OrderStatus::Active->value,
                OrderStatus::Completed->value,
            ])
            ->avg('total');

        $signals = new RiskSignals(
            overdueInstallments: Installment::query()
                ->where('status', InstallmentStatus::Overdue)
                ->whereHas('plan.order', fn ($query) => $query->where('customer_id', $customerId))
                ->count(),
            activePlans: InstallmentPlan::query()
                ->where('status', InstallmentPlanStatus::Active)
                ->whereHas('order', fn ($query) => $query->where('customer_id', $customerId))
                ->count(),
            requestedAmount: $order->total,
            historicalAverage: $historicalAverage === null ? null : (int) round((float) $historicalAverage),
            accountAgeDays: (int) ($customer?->created_at?->diffInDays(now()) ?? 0),
            successfulPurchases: Payment::query()
                ->where('customer_id', $customerId)
                ->where('status', PaymentStatus::Captured)
                ->count(),
            submissionsLast24h: Order::query()
                ->where('customer_id', $customerId)
                ->where('id', '!=', $order->id)
                ->where('status', '!=', OrderStatus::Draft->value)
                ->where('created_at', '>=', now()->subDay())
                ->count(),
            mediumMaxAutoApproveCents: (int) config('payparcel.risk.medium_max_auto_approve_cents', 150000),
        );

        $score = $this->engine->score($signals);

        return RiskAssessment::query()->create([
            'order_id' => $order->id,
            'customer_id' => $customerId,
            'score' => $score->score,
            'level' => $score->level,
            'decision' => $score->decision,
            'factors' => $score->factorsPayload(),
        ]);
    }
}
