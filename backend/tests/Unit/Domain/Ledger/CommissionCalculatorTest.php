<?php

declare(strict_types=1);

use App\Domain\Ledger\Services\CommissionCalculator;

it('computes commission in cents without floats', function (int $total, string $rate, int $expected) {
    expect((new CommissionCalculator)->fee($total, $rate))->toBe($expected);
})->with([
    'exemplo documentado 600€ a 3%' => [60000, '0.0300', 1800],
    'taxa 3.5% do factory' => [40000, '0.0350', 1400],
    'sem comissão' => [10000, '0.0000', 0],
    'primo' => [10007, '0.0300', 300],
]);
