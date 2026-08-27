<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Merchant;

use App\Domain\Merchants\Actions\GetMerchantSalesReport;
use App\Http\Controllers\Concerns\ResolvesActors;
use App\Http\Controllers\Controller;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    use ResolvesActors;

    public function sales(Request $request, GetMerchantSalesReport $getMerchantSalesReport): JsonResponse
    {
        $request->validate([
            'from' => ['required', 'date'],
            'to' => ['required', 'date', 'after_or_equal:from'],
        ]);

        $merchantUser = $this->currentMerchantUser($request);
        $merchant = $merchantUser->merchant;

        if ($merchant === null) {
            abort(403);
        }

        $from = CarbonImmutable::parse($request->string('from')->toString());
        $to = CarbonImmutable::parse($request->string('to')->toString());

        return response()->json([
            'data' => $getMerchantSalesReport->handle($merchant, $from, $to),
        ]);
    }
}
