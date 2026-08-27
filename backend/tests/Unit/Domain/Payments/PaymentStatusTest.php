<?php

declare(strict_types=1);

use App\Domain\Payments\Enums\PaymentStatus;

it('allows only documented transitions', function () {
    expect(PaymentStatus::Pending->canTransitionTo(PaymentStatus::Authorized))->toBeTrue()
        ->and(PaymentStatus::Pending->canTransitionTo(PaymentStatus::Failed))->toBeTrue()
        ->and(PaymentStatus::Pending->canTransitionTo(PaymentStatus::Cancelled))->toBeTrue()
        ->and(PaymentStatus::Pending->canTransitionTo(PaymentStatus::Captured))->toBeFalse()
        ->and(PaymentStatus::Authorized->canTransitionTo(PaymentStatus::Captured))->toBeTrue()
        ->and(PaymentStatus::Authorized->canTransitionTo(PaymentStatus::Cancelled))->toBeTrue()
        ->and(PaymentStatus::Authorized->canTransitionTo(PaymentStatus::Failed))->toBeFalse()
        ->and(PaymentStatus::Captured->canTransitionTo(PaymentStatus::Refunded))->toBeTrue()
        ->and(PaymentStatus::Captured->canTransitionTo(PaymentStatus::Failed))->toBeFalse();
});

it('rejects every transition out of terminal states', function (PaymentStatus $from, PaymentStatus $to) {
    expect($from->canTransitionTo($to))->toBeFalse()
        ->and($from->isFinal())->toBeTrue();
})->with(function () {
    foreach ([PaymentStatus::Failed, PaymentStatus::Cancelled, PaymentStatus::Refunded] as $from) {
        foreach (PaymentStatus::cases() as $to) {
            yield "{$from->value} → {$to->value}" => [$from, $to];
        }
    }
});
