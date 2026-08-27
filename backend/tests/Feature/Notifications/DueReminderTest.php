<?php

declare(strict_types=1);

use App\Domain\Customers\Models\Customer;
use App\Domain\Installments\Models\Installment;
use App\Domain\Installments\Models\InstallmentPlan;
use App\Domain\Notifications\Enums\NotificationChannel;
use App\Domain\Notifications\Enums\NotificationType;
use App\Domain\Notifications\Models\Notification;
use App\Domain\Orders\Models\Order;

it('sends D-3 and D-1 reminders only for the matching pending installments', function () {
    $this->travelTo('2026-03-15 09:00:00');

    $customer = Customer::factory()->create();
    $plan = InstallmentPlan::factory()
        ->for(Order::factory()->approved()->for($customer, 'customer'), 'order')
        ->create();

    $dueInThreeDays = Installment::factory()->for($plan, 'plan')->create([
        'number' => 1,
        'due_date' => '2026-03-18',
    ]);
    $dueTomorrow = Installment::factory()->for($plan, 'plan')->create([
        'number' => 2,
        'due_date' => '2026-03-16',
    ]);
    Installment::factory()->for($plan, 'plan')->create([
        'number' => 3,
        'due_date' => '2026-03-15',
    ]);
    Installment::factory()->paid()->for($plan, 'plan')->create([
        'number' => 4,
        'due_date' => '2026-03-18',
    ]);

    $this->artisan('payparcel:send-due-reminders')
        ->expectsOutputToContain('2 lembrete(s)')
        ->assertSuccessful();

    $inApp = Notification::query()
        ->where('user_id', $customer->user_id)
        ->where('type', NotificationType::InstallmentDueSoon)
        ->where('channel', NotificationChannel::InApp)
        ->get();

    $keys = $inApp->map(fn (Notification $notification): string => (string) ($notification->data['dedupe_key'] ?? ''));

    expect($inApp)->toHaveCount(2)
        ->and($keys->all())->toContain("installment.due_soon:{$dueInThreeDays->uuid}:d3")
        ->and($keys->all())->toContain("installment.due_soon:{$dueTomorrow->uuid}:d1");
});

it('does not duplicate due reminders when the job runs twice', function () {
    $this->travelTo('2026-03-15 09:00:00');

    $customer = Customer::factory()->create();
    $plan = InstallmentPlan::factory()
        ->for(Order::factory()->approved()->for($customer, 'customer'), 'order')
        ->create();

    Installment::factory()->for($plan, 'plan')->create([
        'number' => 1,
        'due_date' => '2026-03-16',
    ]);

    $this->artisan('payparcel:send-due-reminders')->assertSuccessful();
    $this->artisan('payparcel:send-due-reminders')->assertSuccessful();

    expect(Notification::query()->where('user_id', $customer->user_id)->count())->toBe(2);
});
