<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Admin;

use App\Domain\Orders\Actions\ApproveOrder;
use App\Domain\Orders\Actions\DeclineOrder;
use App\Domain\Orders\Enums\OrderStatus;
use App\Domain\Orders\Models\Order;
use App\Http\Controllers\Concerns\ResolvesActors;
use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    use ResolvesActors;

    public function index(Request $request): AnonymousResourceCollection
    {
        $request->validate([
            'status' => ['sometimes', Rule::enum(OrderStatus::class)],
        ]);

        $orders = Order::query()
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->with('customer', 'merchant')
            ->latest()
            ->paginate(min((int) $request->integer('per_page', 25), 100));

        return OrderResource::collection($orders);
    }

    public function show(string $uuid): OrderResource
    {
        $order = Order::query()
            ->where('uuid', $uuid)
            ->with('items', 'customer', 'merchant', 'installmentPlan.installments', 'payments')
            ->firstOrFail();

        return new OrderResource($order);
    }

    public function approve(Request $request, string $uuid, ApproveOrder $approveOrder): OrderResource
    {
        $order = Order::query()->where('uuid', $uuid)->firstOrFail();

        $approveOrder->handle($order, $this->currentUser($request), $request->ip(), $request->userAgent());

        return new OrderResource($order->load('items', 'customer', 'merchant'));
    }

    public function decline(Request $request, string $uuid, DeclineOrder $declineOrder): OrderResource
    {
        $order = Order::query()->where('uuid', $uuid)->firstOrFail();

        $declineOrder->handle($order, $this->currentUser($request), $request->ip(), $request->userAgent());

        return new OrderResource($order->load('items', 'customer', 'merchant'));
    }
}
