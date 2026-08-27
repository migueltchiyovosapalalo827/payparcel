<?php

declare(strict_types=1);

namespace App\Policies;

use App\Domain\Auth\Models\User;
use App\Domain\Merchants\Models\MerchantUser;
use App\Domain\Merchants\Services\MerchantAccess;

final class MerchantUserPolicy
{
    public function __construct(
        private MerchantAccess $access,
    ) {}

    public function manageUsers(User $user, MerchantUser $actor): bool
    {
        return $user->id === $actor->user_id && $this->access->canManageUsers($actor);
    }

    public function requestRefund(User $user, MerchantUser $actor): bool
    {
        return $user->id === $actor->user_id && $this->access->canRequestRefund($actor);
    }

    public function manageProducts(User $user, MerchantUser $actor): bool
    {
        return $user->id === $actor->user_id && $this->access->canManageProducts($actor);
    }
}
