<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Merchant;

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
        $merchantUser = $this->currentMerchantUser($request);

        $orders = Order::query()
            ->where('merchant_id', $merchantUser->merchant_id)
            ->with('customer')
            ->latest()
            ->paginate(min((int) $request->integer('per_page', 25), 100));

        return OrderResource::collection($orders);
    }

    public function show(Request $request, string $uuid): OrderResource
    {
        $merchantUser = $this->currentMerchantUser($request);

        $order = Order::query()
            ->where('merchant_id', $merchantUser->merchant_id)
            ->where('uuid', $uuid)
            ->with('items', 'customer', 'installmentPlan.installments', 'payments')
            ->firstOrFail();

        return new OrderResource($order);
    }
}
