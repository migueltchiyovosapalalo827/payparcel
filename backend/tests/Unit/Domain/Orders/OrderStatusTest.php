<?php

declare(strict_types=1);

use App\Domain\Orders\Enums\OrderStatus;

it('allows only documented transitions', function () {
    expect(OrderStatus::Draft->canTransitionTo(OrderStatus::PendingApproval))->toBeTrue()
        ->and(OrderStatus::Draft->canTransitionTo(OrderStatus::Cancelled))->toBeTrue()
        ->and(OrderStatus::Draft->canTransitionTo(OrderStatus::Approved))->toBeFalse()
        ->and(OrderStatus::PendingApproval->canTransitionTo(OrderStatus::Approved))->toBeTrue()
        ->and(OrderStatus::PendingApproval->canTransitionTo(OrderStatus::Declined))->toBeTrue()
        ->and(OrderStatus::PendingApproval->canTransitionTo(OrderStatus::Completed))->toBeFalse()
        ->and(OrderStatus::Approved->canTransitionTo(OrderStatus::Active))->toBeTrue()
        ->and(OrderStatus::Active->canTransitionTo(OrderStatus::Completed))->toBeTrue()
        ->and(OrderStatus::Active->canTransitionTo(OrderStatus::Cancelled))->toBeFalse();
});

it('treats declined, completed and cancelled as final states', function () {
    foreach ([OrderStatus::Declined, OrderStatus::Completed, OrderStatus::Cancelled] as $final) {
        expect($final->isFinal())->toBeTrue();

        foreach (OrderStatus::cases() as $target) {
            expect($final->canTransitionTo($target))->toBeFalse();
        }
    }
});
