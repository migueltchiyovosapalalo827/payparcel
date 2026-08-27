<?php

declare(strict_types=1);

use App\Domain\Installments\Models\Installment;

it('marks pending installments due in the past as overdue', function () {
    $dueYesterday = Installment::factory()->create(['due_date' => today()->subDay()]);
    $dueToday = Installment::factory()->create(['due_date' => today()]);
    $dueTomorrow = Installment::factory()->create(['due_date' => today()->addDay()]);
    $alreadyPaid = Installment::factory()->paid()->create(['due_date' => today()->subDays(10)]);

    $this->artisan('payparcel:mark-overdue-installments')
        ->expectsOutputToContain('1 prestação(ões)')
        ->assertSuccessful();

    expect($dueYesterday->refresh()->status->value)->toBe('overdue')
        ->and($dueToday->refresh()->status->value)->toBe('pending')
        ->and($dueTomorrow->refresh()->status->value)->toBe('pending')
        ->and($alreadyPaid->refresh()->status->value)->toBe('paid');
});

it('is idempotent when run twice', function () {
    Installment::factory()->create(['due_date' => today()->subDay()]);

    $this->artisan('payparcel:mark-overdue-installments')->assertSuccessful();
    $this->artisan('payparcel:mark-overdue-installments')
        ->expectsOutputToContain('0 prestação(ões)')
        ->assertSuccessful();
});
