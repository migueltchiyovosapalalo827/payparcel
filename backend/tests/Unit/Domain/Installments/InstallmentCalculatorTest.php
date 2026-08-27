<?php

declare(strict_types=1);

use App\Domain\Installments\Services\InstallmentCalculator;
use App\Domain\Shared\ValueObjects\Money;

// Teste de propriedade: SUM(prestações) = total para múltiplos valores,
// incluindo primos (97, 9973, 10007, 99991) — critério da Sprint 3.
it('preserves the invariant SUM(installments) = total', function (int $total, int $count) {
    $calculator = new InstallmentCalculator;

    $amounts = $calculator->split(Money::fromCents($total), $count);

    $sum = array_sum(array_map(fn (Money $amount) => $amount->amount, $amounts));
    $base = intdiv($total, $count);

    expect($amounts)->toHaveCount($count)
        ->and($sum)->toBe($total)
        ->and($amounts[0]->amount)->toBe($base + ($total - $base * $count));

    foreach (array_slice($amounts, 1) as $amount) {
        expect($amount->amount)->toBe($base)->and($amount->amount)->toBeGreaterThan(0);
    }
})->with(function () {
    $totals = [12, 97, 101, 9973, 10000, 10007, 12345, 60000, 99991, 123457];

    foreach ($totals as $total) {
        foreach (InstallmentCalculator::ALLOWED_COUNTS as $count) {
            if (intdiv($total, $count) >= 1) {
                yield "{$total} em {$count}x" => [$total, $count];
            }
        }
    }
});

it('matches the documented example: 10000 in 3x is 3334 + 3333 + 3333', function () {
    $amounts = (new InstallmentCalculator)->split(Money::fromCents(10000), 3);

    expect(array_map(fn (Money $amount) => $amount->amount, $amounts))->toBe([3334, 3333, 3333]);
});

it('rejects an invalid number of installments', function () {
    (new InstallmentCalculator)->split(Money::fromCents(10000), 5);
})->throws(InvalidArgumentException::class);

it('rejects a total too low for the plan', function () {
    (new InstallmentCalculator)->split(Money::fromCents(11), 12);
})->throws(InvalidArgumentException::class);
