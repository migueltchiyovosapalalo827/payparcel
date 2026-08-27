<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Checkout;

use App\Domain\Customers\Models\Customer;
use App\Domain\Installments\Services\InstallmentCalculator;
use App\Domain\Orders\Actions\CancelOrder;
use App\Domain\Orders\Actions\ConfirmOrder;
use App\Domain\Orders\Actions\CreateOrder;
use App\Domain\Orders\Actions\SubmitOrder;
use App\Domain\Orders\DTOs\CreateOrderData;
use App\Domain\Orders\DTOs\OrderItemData;
use App\Domain\Orders\Models\Order;
use App\Domain\Payments\Enums\PaymentMethodStatus;
use App\Domain\Payments\Models\PaymentMethod;
use App\Http\Controllers\Concerns\RequiresIdempotencyKey;
use App\Http\Controllers\Concerns\ResolvesActors;
use App\Http\Controllers\Controller;
use App\Http\Requests\Checkout\CreateOrderRequest;
use App\Http\Resources\OrderResource;
use App\Http\Resources\PaymentResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    use RequiresIdempotencyKey, ResolvesActors;

    public function store(CreateOrderRequest $request, CreateOrder $createOrder): JsonResponse
    {
        $customer = $this->currentCustomer($request);

        /** @var list<array{product_uuid: string, quantity: int}> $items */
        $items = $request->validated('items');

        $order = $createOrder->handle($customer, new CreateOrderData(
            merchantUuid: (string) $request->validated('merchant_uuid'),
            items: array_map(
                fn (array $item) => new OrderItemData($item['product_uuid'], $item['quantity']),
                $items,
            ),
            ipAddress: $request->ip(),
            userAgent: $request->userAgent(),
        ));

        return (new OrderResource($order->load('items', 'merchant')))->response()->setStatusCode(201);
    }

    public function submit(Request $request, string $uuid, SubmitOrder $submitOrder): OrderResource
    {
        $customer = $this->currentCustomer($request);
        $order = $this->findOrder($customer, $uuid);

        $submitOrder->handle($order, $this->currentUser($request), $request->ip(), $request->userAgent());

        return new OrderResource($order->load('items', 'merchant'));
    }

    public function cancel(Request $request, string $uuid, CancelOrder $cancelOrder): OrderResource
    {
        $customer = $this->currentCustomer($request);
        $order = $this->findOrder($customer, $uuid);

        $cancelOrder->handle($order, $this->currentUser($request), $request->ip(), $request->userAgent());

        return new OrderResource($order->load('items', 'merchant'));
    }

    public function confirm(Request $request, string $uuid, ConfirmOrder $confirmOrder): PaymentResource
    {
        $request->validate([
            'number_of_installments' => ['required', 'integer', Rule::in(InstallmentCalculator::ALLOWED_COUNTS)],
            'payment_method_uuid' => ['required', 'uuid'],
        ]);

        $idempotencyKey = $this->idempotencyKey($request);
        $customer = $this->currentCustomer($request);
        $order = $this->findOrder($customer, $uuid);

        $method = PaymentMethod::query()
            ->where('customer_id', $customer->id)
            ->where('status', PaymentMethodStatus::Active)
            ->where('uuid', $request->string('payment_method_uuid')->toString())
            ->firstOrFail();

        $payment = $confirmOrder->handle(
            $order,
            $request->integer('number_of_installments'),
            $method,
            $idempotencyKey,
        );

        return new PaymentResource($payment->load('installment.plan', 'paymentMethod', 'order'));
    }

    private function findOrder(Customer $customer, string $uuid): Order
    {
        return Order::query()
            ->where('customer_id', $customer->id)
            ->where('uuid', $uuid)
            ->firstOrFail();
    }
}
