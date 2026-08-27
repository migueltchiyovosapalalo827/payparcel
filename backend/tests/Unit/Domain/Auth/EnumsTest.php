<?php

declare(strict_types=1);

use App\Domain\Auth\Enums\UserRole;
use App\Domain\Auth\Enums\UserStatus;
use App\Domain\Customers\Enums\CustomerStatus;
use App\Domain\Merchants\Enums\MerchantStatus;

it('only allows active users to authenticate', function () {
    expect(UserStatus::Active->canAuthenticate())->toBeTrue()
        ->and(UserStatus::Suspended->canAuthenticate())->toBeFalse()
        ->and(UserStatus::Blocked->canAuthenticate())->toBeFalse();
});

it('maps user roles to token abilities', function () {
    expect(UserRole::Customer->tokenAbility())->toBe('role:customer')
        ->and(UserRole::MerchantUser->tokenAbility())->toBe('role:merchant_user')
        ->and(UserRole::Admin->tokenAbility())->toBe('role:admin');
});

it('only allows active customers to create orders', function () {
    expect(CustomerStatus::Active->canCreateOrders())->toBeTrue()
        ->and(CustomerStatus::PendingVerification->canCreateOrders())->toBeFalse()
        ->and(CustomerStatus::Suspended->canCreateOrders())->toBeFalse()
        ->and(CustomerStatus::Blocked->canCreateOrders())->toBeFalse();
});

it('only allows active merchants to sell', function () {
    expect(MerchantStatus::Active->canSell())->toBeTrue()
        ->and(MerchantStatus::Pending->canSell())->toBeFalse()
        ->and(MerchantStatus::Suspended->canSell())->toBeFalse();
});
