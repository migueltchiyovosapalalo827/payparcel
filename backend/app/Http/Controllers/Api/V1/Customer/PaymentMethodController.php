<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Customer;

use App\Domain\Customers\Models\Customer;
use App\Domain\Payments\Actions\AddPaymentMethod;
use App\Domain\Payments\Actions\RemovePaymentMethod;
use App\Domain\Payments\Actions\SetDefaultPaymentMethod;
use App\Domain\Payments\Enums\PaymentMethodStatus;
use App\Domain\Payments\Models\PaymentMethod;
use App\Http\Controllers\Concerns\ResolvesActors;
use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\StorePaymentMethodRequest;
use App\Http\Resources\PaymentMethodResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PaymentMethodController extends Controller
{
    use ResolvesActors;

    public function index(Request $request): AnonymousResourceCollection
    {
        $customer = $this->currentCustomer($request);

        $methods = PaymentMethod::query()
            ->where('customer_id', $customer->id)
            ->where('status', '!=', PaymentMethodStatus::Removed)
            ->orderByDesc('is_default')
            ->latest()
            ->get();

        return PaymentMethodResource::collection($methods);
    }

    public function store(StorePaymentMethodRequest $request, AddPaymentMethod $addPaymentMethod): JsonResponse
    {
        $customer = $this->currentCustomer($request);

        /** @var array{provider_token: string, brand: string, last_four: string, expiry_month: int, expiry_year: int} $data */
        $data = [
            'provider_token' => (string) $request->validated('provider_token'),
            'brand' => (string) $request->validated('brand'),
            'last_four' => (string) $request->validated('last_four'),
            'expiry_month' => (int) $request->validated('expiry_month'),
            'expiry_year' => (int) $request->validated('expiry_year'),
        ];

        $method = $addPaymentMethod->handle($customer, $data);

        return (new PaymentMethodResource($method))->response()->setStatusCode(201);
    }

    public function destroy(Request $request, string $uuid, RemovePaymentMethod $removePaymentMethod): JsonResponse
    {
        $method = $this->findMethod($this->currentCustomer($request), $uuid);

        $removePaymentMethod->handle($method);

        return response()->json(['data' => ['message' => 'Cartão removido.']]);
    }

    public function setDefault(Request $request, string $uuid, SetDefaultPaymentMethod $setDefaultPaymentMethod): PaymentMethodResource
    {
        $method = $this->findMethod($this->currentCustomer($request), $uuid);

        return new PaymentMethodResource($setDefaultPaymentMethod->handle($method));
    }

    private function findMethod(Customer $customer, string $uuid): PaymentMethod
    {
        return PaymentMethod::query()
            ->where('customer_id', $customer->id)
            ->where('uuid', $uuid)
            ->where('status', '!=', PaymentMethodStatus::Removed)
            ->firstOrFail();
    }
}
