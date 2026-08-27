<?php

declare(strict_types=1);

use App\Domain\Customers\Models\Customer;
use App\Domain\Installments\Models\Installment;
use App\Domain\Installments\Models\InstallmentPlan;
use App\Domain\Orders\Models\Order;

function planFor(Customer $customer): InstallmentPlan
{
    return InstallmentPlan::factory()
        ->for(Order::factory()->approved()->for($customer, 'customer'), 'order')
        ->create();
}

it('lists only the own installments ordered by due date', function () {
    $customer = Customer::factory()->create();
    $plan = planFor($customer);

    Installment::factory()->for($plan, 'plan')->create(['number' => 2, 'due_date' => today()->addMonths(2)]);
    Installment::factory()->for($plan, 'plan')->create(['number' => 1, 'due_date' => today()->addMonth()]);
    Installment::factory()->create(); // de outro cliente

    $response = $this->withToken(tokenFor($customer->user))
        ->getJson('/api/v1/customer/installments');

    $response->assertOk()->assertJsonCount(2, 'data');

    expect($response->json('data.0.number'))->toBe(1)
        ->and($response->json('data.1.number'))->toBe(2);
});

it('filters installments by status', function () {
    $customer = Customer::factory()->create();
    $plan = planFor($customer);

    Installment::factory()->for($plan, 'plan')->create(['number' => 1]);
    Installment::factory()->overdue()->for($plan, 'plan')->create(['number' => 2]);

    $this->withToken(tokenFor($customer->user))
        ->getJson('/api/v1/customer/installments?status=overdue')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.status', 'overdue');
});

it('includes the plan and installments in the customer order detail', function () {
    $customer = Customer::factory()->create();
    $plan = planFor($customer);
    Installment::factory()->for($plan, 'plan')->count(1)->create();

    $order = $plan->order;

    $this->withToken(tokenFor($customer->user))
        ->getJson("/api/v1/customer/orders/{$order?->uuid}")
        ->assertOk()
        ->assertJsonPath('data.installment_plan.number_of_installments', 4)
        ->assertJsonCount(1, 'data.installment_plan.installments');
});
