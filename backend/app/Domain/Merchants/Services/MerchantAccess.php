<?php

declare(strict_types=1);

namespace App\Domain\Merchants\Services;

use App\Domain\Merchants\Enums\MerchantUserRole;
use App\Domain\Merchants\Models\MerchantUser;

final class MerchantAccess
{
    public function canManageUsers(MerchantUser $actor): bool
    {
        return $actor->role === MerchantUserRole::Admin;
    }

    public function canRequestRefund(MerchantUser $actor): bool
    {
        return $actor->role !== MerchantUserRole::Operator;
    }

    public function canManageProducts(MerchantUser $actor): bool
    {
        return $actor->role !== MerchantUserRole::Operator;
    }
}
