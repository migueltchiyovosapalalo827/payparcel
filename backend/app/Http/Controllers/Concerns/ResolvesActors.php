<?php

declare(strict_types=1);

namespace App\Http\Controllers\Concerns;

use App\Domain\Auth\Models\User;
use App\Domain\Customers\Models\Customer;
use App\Domain\Merchants\Models\MerchantUser;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;

trait ResolvesActors
{
    protected function currentUser(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    protected function currentCustomer(Request $request): Customer
    {
        $customer = $this->currentUser($request)->customer;

        if ($customer === null) {
            throw new AuthorizationException;
        }

        return $customer;
    }

    protected function currentMerchantUser(Request $request): MerchantUser
    {
        $merchantUser = $this->currentUser($request)->merchantUsers()->first();

        if ($merchantUser === null) {
            throw new AuthorizationException;
        }

        return $merchantUser;
    }
}
