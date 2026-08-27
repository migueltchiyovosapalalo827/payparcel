<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Customer;

use App\Domain\Orders\Models\Order;
use App\Http\Controllers\Concerns\ResolvesActors;
use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class OrderController extends Controller
{
    use ResolvesActors;

    public function index(Request $request): AnonymousResourceCollection
    {
        $customer = $this->currentCustomer($request);

        $orders = Order::query()
            ->where('customer_id', $customer->id)
            ->with('merchant')
            ->latest()
            ->paginate(min((int) $request->integer('per_page', 25), 100));

        return OrderResource::collection($orders);
    }

    public function show(Request $request, string $uuid): OrderResource
    {
        $customer = $this->currentCustomer($request);

        $order = Order::query()
            ->where('customer_id', $customer->id)
            ->where('uuid', $uuid)
            ->with('items', 'merchant', 'installmentPlan.installments')
            ->firstOrFail();

        return new OrderResource($order);
    }
}
