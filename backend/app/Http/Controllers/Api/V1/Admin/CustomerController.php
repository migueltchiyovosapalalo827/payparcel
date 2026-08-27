<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Admin;

use App\Domain\Admin\Actions\UpdateCustomerStatus;
use App\Domain\Customers\Enums\CustomerStatus;
use App\Domain\Customers\Models\Customer;
use App\Http\Controllers\Concerns\ResolvesActors;
use App\Http\Controllers\Controller;
use App\Http\Resources\CustomerResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    use ResolvesActors;

    public function index(Request $request): AnonymousResourceCollection
    {
        $request->validate([
            'status' => ['sometimes', Rule::enum(CustomerStatus::class)],
        ]);

        $customers = Customer::query()
            ->with('user')
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->latest()
            ->paginate(min((int) $request->integer('per_page', 25), 100));

        return CustomerResource::collection($customers);
    }

    public function show(string $uuid): CustomerResource
    {
        $customer = Customer::query()
            ->where('uuid', $uuid)
            ->with('user')
            ->firstOrFail();

        return new CustomerResource($customer);
    }

    public function update(Request $request, string $uuid, UpdateCustomerStatus $updateCustomerStatus): CustomerResource
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in([
                CustomerStatus::Active->value,
                CustomerStatus::Suspended->value,
                CustomerStatus::Blocked->value,
            ])],
        ]);

        $customer = Customer::query()->where('uuid', $uuid)->with('user')->firstOrFail();

        $updated = $updateCustomerStatus->handle(
            $customer,
            CustomerStatus::from($validated['status']),
            $this->currentUser($request),
            $request->ip(),
            $request->userAgent(),
        );

        return new CustomerResource($updated);
    }
}
