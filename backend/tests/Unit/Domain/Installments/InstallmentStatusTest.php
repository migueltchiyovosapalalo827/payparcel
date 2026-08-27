<?php

declare(strict_types=1);

use App\Domain\Installments\Enums\InstallmentStatus;

it('allows only documented transitions', function () {
    expect(InstallmentStatus::Pending->canTransitionTo(InstallmentStatus::Processing))->toBeTrue()
        ->and(InstallmentStatus::Pending->canTransitionTo(InstallmentStatus::Overdue))->toBeTrue()
        ->and(InstallmentStatus::Pending->canTransitionTo(InstallmentStatus::Paid))->toBeFalse()
        ->and(InstallmentStatus::Processing->canTransitionTo(InstallmentStatus::Paid))->toBeTrue()
        ->and(InstallmentStatus::Processing->canTransitionTo(InstallmentStatus::Pending))->toBeTrue()
        ->and(InstallmentStatus::Overdue->canTransitionTo(InstallmentStatus::Processing))->toBeTrue()
        ->and(InstallmentStatus::Overdue->canTransitionTo(InstallmentStatus::Cancelled))->toBeTrue();
});

it('treats paid and cancelled as final states', function () {
    foreach ([InstallmentStatus::Paid, InstallmentStatus::Cancelled] as $final) {
        expect($final->isFinal())->toBeTrue();

        foreach (InstallmentStatus::cases() as $target) {
            expect($final->canTransitionTo($target))->toBeFalse();
        }
    }
});
