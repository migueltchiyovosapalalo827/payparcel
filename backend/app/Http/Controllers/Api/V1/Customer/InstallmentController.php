<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Customer;

use App\Domain\Customers\Models\Customer;
use App\Domain\Installments\Enums\InstallmentStatus;
use App\Domain\Installments\Models\Installment;
use App\Domain\Payments\Actions\ChargeInstallment;
use App\Domain\Payments\Enums\PaymentMethodStatus;
use App\Domain\Payments\Models\PaymentMethod;
use App\Domain\Shared\Exceptions\BusinessRuleException;
use App\Http\Controllers\Concerns\RequiresIdempotencyKey;
use App\Http\Controllers\Concerns\ResolvesActors;
use App\Http\Controllers\Controller;
use App\Http\Resources\InstallmentResource;
use App\Http\Resources\PaymentResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\Rule;

class InstallmentController extends Controller
{
    use RequiresIdempotencyKey, ResolvesActors;

    public function index(Request $request): AnonymousResourceCollection
    {
        $request->validate([
            'status' => ['sometimes', Rule::enum(InstallmentStatus::class)],
        ]);

        $customer = $this->currentCustomer($request);

        $installments = Installment::query()
            ->whereHas('plan.order', fn ($query) => $query->where('customer_id', $customer->id))
            ->when(
                $request->filled('status'),
                fn ($query) => $query->where('status', $request->string('status')->toString()),
            )
            ->with('plan')
            ->orderBy('due_date')
            ->orderBy('number')
            ->paginate(min((int) $request->integer('per_page', 25), 100));

        return InstallmentResource::collection($installments);
    }

    public function pay(Request $request, string $uuid, ChargeInstallment $chargeInstallment): PaymentResource
    {
        $request->validate([
            'payment_method_uuid' => ['sometimes', 'uuid'],
        ]);

        $idempotencyKey = $this->idempotencyKey($request);
        $customer = $this->currentCustomer($request);

        $installment = Installment::query()
            ->whereHas('plan.order', fn ($query) => $query->where('customer_id', $customer->id))
            ->where('uuid', $uuid)
            ->firstOrFail();

        $method = $this->resolvePaymentMethod($request, $customer);

        $payment = $chargeInstallment->handle($installment, $method, $idempotencyKey);

        return new PaymentResource($payment->load('installment', 'paymentMethod'));
    }

    private function resolvePaymentMethod(Request $request, Customer $customer): PaymentMethod
    {
        $query = PaymentMethod::query()
            ->where('customer_id', $customer->id)
            ->where('status', PaymentMethodStatus::Active);

        if ($request->filled('payment_method_uuid')) {
            return $query->where('uuid', $request->string('payment_method_uuid')->toString())->firstOrFail();
        }

        $default = $query->where('is_default', true)->first();

        if ($default === null) {
            throw new BusinessRuleException('no_default_payment_method', 'Não tens nenhum cartão por omissão. Indica o cartão a usar.');
        }

        return $default;
    }
}
