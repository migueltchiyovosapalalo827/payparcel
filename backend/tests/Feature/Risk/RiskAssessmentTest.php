<?php

declare(strict_types=1);

use App\Domain\Auth\Models\User;
use App\Domain\Customers\Models\Customer;
use App\Domain\Installments\Enums\InstallmentStatus;
use App\Domain\Orders\Models\Order;
use App\Domain\Risk\Enums\RiskDecision;
use App\Domain\Risk\Models\RiskAssessment;

it('approves a low-risk first order and persists explainable factors', function () {
    $customer = Customer::factory()->create(['created_at' => now()->subYear()]);
    $order = Order::factory()->for($customer, 'customer')->create([
        'subtotal' => 40000,
        'discount' => 0,
        'total' => 40000,
    ]);

    $this->withToken(tokenFor($customer->user))
        ->postJson("/api/v1/checkout/orders/{$order->uuid}/submit")
        ->assertOk()
        ->assertJsonPath('data.status', 'approved');

    $assessment = RiskAssessment::query()->where('order_id', $order->id)->first();

    expect($assessment)->not->toBeNull()
        ->and($assessment?->decision)->toBe(RiskDecision::Approved)
        ->and($assessment?->factors)->toBeArray()
        ->and($assessment?->factors[0])->toHaveKeys(['code', 'label', 'weight', 'contribution', 'input']);

    $this->assertDatabaseHas('audit_logs', ['action' => 'RISK_ASSESSED']);
    $this->assertDatabaseHas('audit_logs', ['action' => 'ORDER_SUBMITTED']);
    $this->assertDatabaseHas('audit_logs', ['action' => 'ORDER_APPROVED']);
});

it('keeps a medium-risk over-limit order in manual review', function () {
    $customer = Customer::factory()->create(['created_at' => now()->subDays(10)]);
    $past = approvedOrderWithPlan($customer, 30000);
    $past->installmentPlan?->installments->take(2)->each(function ($installment): void {
        $installment->update(['status' => InstallmentStatus::Overdue]);
    });

    $order = Order::factory()->for($customer, 'customer')->create([
        'subtotal' => 200000,
        'discount' => 0,
        'total' => 200000,
    ]);

    $this->withToken(tokenFor($customer->user))
        ->postJson("/api/v1/checkout/orders/{$order->uuid}/submit")
        ->assertOk()
        ->assertJsonPath('data.status', 'pending_approval');

    expect(RiskAssessment::query()->where('order_id', $order->id)->value('decision'))
        ->toBe(RiskDecision::ManualReview);
});

it('lists assessments for admins with fraud flags visible', function () {
    $admin = User::factory()->admin()->create();
    $customer = Customer::factory()->create();
    $order = Order::factory()->for($customer, 'customer')->create();
    RiskAssessment::factory()->create([
        'order_id' => $order->id,
        'customer_id' => $customer->id,
        'score' => 88,
        'level' => 'high',
        'decision' => 'declined',
        'factors' => [
            [
                'code' => 'purchase_velocity',
                'label' => 'Velocidade de compras (24h)',
                'weight' => 20,
                'contribution' => 15,
                'input' => 3,
                'fraud_flag' => true,
            ],
            [
                'code' => 'fraud_flags',
                'label' => 'Sinalizadores de fraude (simulação)',
                'weight' => 0,
                'contribution' => 0,
                'input' => ['purchase_velocity'],
                'fraud_flag' => true,
            ],
        ],
    ]);

    $this->withToken(tokenFor($admin))
        ->getJson('/api/v1/admin/risk-assessments')
        ->assertOk()
        ->assertJsonPath('data.0.score', 88)
        ->assertJsonPath('data.0.simulation', true)
        ->assertJsonPath('data.0.factors.0.fraud_flag', true);
});
