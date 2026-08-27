<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Customer;

use App\Domain\Customers\Actions\UpdateCustomerProfile;
use App\Http\Controllers\Concerns\ResolvesActors;
use App\Http\Controllers\Controller;
use App\Http\Resources\CustomerProfileResource;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    use ResolvesActors;

    public function show(Request $request): CustomerProfileResource
    {
        return new CustomerProfileResource($this->currentCustomer($request)->load('user'));
    }

    public function update(Request $request, UpdateCustomerProfile $updateCustomerProfile): CustomerProfileResource
    {
        $validated = $request->validate([
            'full_name' => ['sometimes', 'string', 'max:150'],
            'phone' => ['sometimes', 'nullable', 'string', 'max:30'],
            'tax_number' => ['sometimes', 'nullable', 'string', 'max:20'],
        ]);

        $customer = $updateCustomerProfile->handle($this->currentCustomer($request), $validated);

        return new CustomerProfileResource($customer);
    }
}
