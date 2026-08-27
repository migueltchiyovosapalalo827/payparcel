<?php

declare(strict_types=1);

use App\Domain\Installments\Actions\CreateInstallmentPlan;
use App\Domain\Orders\Models\Order;
use App\Domain\Shared\Exceptions\BusinessRuleException;
use Carbon\CarbonImmutable;

it('creates a plan whose installments sum to the order total', function () {
    $order = Order::factory()->approved()->create(['subtotal' => 10007, 'total' => 10007]);

    $plan = app(CreateInstallmentPlan::class)->handle($order, 3, CarbonImmutable::parse('2026-01-31'));

    expect($plan->installments)->toHaveCount(3)
        ->and($plan->installments->sum('amount'))->toBe(10007)
        ->and($plan->installments->firstWhere('number', 1)?->amount)->toBe(3337)
        ->and($plan->total_amount)->toBe(10007);

    expect($plan->installments->sortBy('number')->pluck('due_date')->map->toDateString()->values()->all())
        ->toBe(['2026-01-31', '2026-02-28', '2026-03-31']);

    $this->assertDatabaseHas('audit_logs', ['action' => 'INSTALLMENT_PLAN_CREATED']);
});

it('rejects a plan for a non-approved order', function () {
    $order = Order::factory()->create(); // draft

    app(CreateInstallmentPlan::class)->handle($order, 3);
})->throws(BusinessRuleException::class, 'Só é possível criar um plano para uma compra aprovada.');

it('rejects a second plan for the same order', function () {
    $order = Order::factory()->approved()->create();

    app(CreateInstallmentPlan::class)->handle($order, 4);
    app(CreateInstallmentPlan::class)->handle($order, 3);
})->throws(BusinessRuleException::class, 'Esta compra já tem um plano de prestações.');

it('rejects an invalid number of installments', function () {
    $order = Order::factory()->approved()->create();

    app(CreateInstallmentPlan::class)->handle($order, 5);
})->throws(BusinessRuleException::class);
