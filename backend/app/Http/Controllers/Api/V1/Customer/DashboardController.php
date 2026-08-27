<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Customer;

use App\Domain\Customers\Actions\GetCustomerDashboard;
use App\Domain\Orders\Models\Order;
use App\Http\Controllers\Concerns\ResolvesActors;
use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class DashboardController extends Controller
{
    use ResolvesActors;

    public function __invoke(Request $request, GetCustomerDashboard $getCustomerDashboard): JsonResponse
    {
        $dashboard = $getCustomerDashboard->handle($this->currentCustomer($request));

        /** @var Collection<int, Order> $orders */
        $orders = $dashboard['recent_orders'];

        return response()->json([
            'data' => [
                'next_payment' => $dashboard['next_payment'],
                'totals' => $dashboard['totals'],
                'active_plans' => $dashboard['active_plans'],
                'recent_orders' => OrderResource::collection($orders)->resolve(),
            ],
        ]);
    }
}
