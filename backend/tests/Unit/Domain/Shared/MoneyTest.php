<?php

declare(strict_types=1);

use App\Domain\Shared\ValueObjects\Money;

it('adds, subtracts and multiplies amounts in cents', function () {
    $a = Money::fromCents(10000);
    $b = Money::fromCents(2550);

    expect($a->add($b)->amount)->toBe(12550)
        ->and($a->subtract($b)->amount)->toBe(7450)
        ->and($b->multiply(3)->amount)->toBe(7650);
});

it('rejects negative amounts', function () {
    Money::fromCents(-1);
})->throws(InvalidArgumentException::class);

it('rejects subtraction that goes negative', function () {
    Money::fromCents(100)->subtract(Money::fromCents(200));
})->throws(InvalidArgumentException::class);

it('rejects operations between different currencies', function () {
    Money::fromCents(100, 'EUR')->add(Money::fromCents(100, 'USD'));
})->throws(InvalidArgumentException::class);

it('compares equality by amount and currency', function () {
    expect(Money::fromCents(100)->equals(Money::fromCents(100)))->toBeTrue()
        ->and(Money::fromCents(100)->equals(Money::fromCents(101)))->toBeFalse();
});

it('formats amounts in euros without using floats', function () {
    expect(Money::fromCents(60000)->formatted())->toBe('€600,00')
        ->and(Money::fromCents(2550)->formatted())->toBe('€25,50');
});
