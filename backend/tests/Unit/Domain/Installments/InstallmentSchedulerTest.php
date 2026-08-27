<?php

declare(strict_types=1);

use App\Domain\Installments\Services\InstallmentScheduler;
use Carbon\CarbonImmutable;

it('anchors due dates to the original day, clamping to the last day of shorter months', function () {
    $dates = (new InstallmentScheduler)->schedule(CarbonImmutable::parse('2026-01-31'), 4);

    expect(array_map(fn (CarbonImmutable $date) => $date->toDateString(), $dates))->toBe([
        '2026-01-31',
        '2026-02-28', // Fev 2026 não tem dia 31
        '2026-03-31', // volta a ancorar ao dia 31
        '2026-04-30', // Abr não tem dia 31
    ]);
});

it('uses 29 February in leap years', function () {
    $dates = (new InstallmentScheduler)->schedule(CarbonImmutable::parse('2024-01-31'), 3);

    expect($dates[1]->toDateString())->toBe('2024-02-29');
});

it('keeps the same day when every month has it', function () {
    $dates = (new InstallmentScheduler)->schedule(CarbonImmutable::parse('2026-03-15'), 3);

    expect(array_map(fn (CarbonImmutable $date) => $date->toDateString(), $dates))->toBe([
        '2026-03-15',
        '2026-04-15',
        '2026-05-15',
    ]);
});
