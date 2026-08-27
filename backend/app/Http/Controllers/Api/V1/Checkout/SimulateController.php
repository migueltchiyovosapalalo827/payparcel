<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Checkout;

use App\Domain\Installments\Actions\SimulateInstallmentPlans;
use App\Domain\Shared\ValueObjects\Money;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SimulateController extends Controller
{
    public function __invoke(Request $request, SimulateInstallmentPlans $simulate): JsonResponse
    {
        $request->validate([
            'total' => ['required', 'integer', 'min:12', 'max:100000000'],
        ]);

        $total = Money::fromCents($request->integer('total'));

        return response()->json([
            'data' => [
                'total' => $total->amount,
                'currency' => $total->currency,
                'plans' => $simulate->handle($total),
            ],
        ]);
    }
}
