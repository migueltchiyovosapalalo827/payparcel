<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Merchant;

use App\Domain\Merchants\Actions\GetMerchantDashboard;
use App\Http\Controllers\Concerns\ResolvesActors;
use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    use ResolvesActors;

    public function __invoke(Request $request, GetMerchantDashboard $getMerchantDashboard): JsonResponse
    {
        $merchantUser = $this->currentMerchantUser($request);
        $merchant = $merchantUser->merchant;

        if ($merchant === null) {
            abort(403);
        }

        $dashboard = $getMerchantDashboard->handle($merchant);

        return response()->json([
            'data' => [
                'sales_captured' => $dashboard['sales_captured'],
                'payments_captured' => $dashboard['payments_captured'],
                'currency' => $dashboard['currency'],
                'pending_orders' => $dashboard['pending_orders'],
                'open_refunds' => $dashboard['open_refunds'],
                'recent_orders' => OrderResource::collection($dashboard['recent_orders'])->resolve(),
            ],
        ]);
    }
}
