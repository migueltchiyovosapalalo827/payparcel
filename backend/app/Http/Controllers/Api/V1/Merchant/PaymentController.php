<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Merchant;

use App\Domain\Payments\Models\Payment;
use App\Http\Controllers\Concerns\ResolvesActors;
use App\Http\Controllers\Controller;
use App\Http\Resources\PaymentResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PaymentController extends Controller
{
    use ResolvesActors;

    public function index(Request $request): AnonymousResourceCollection
    {
        $merchantUser = $this->currentMerchantUser($request);

        $payments = Payment::query()
            ->whereHas('order', fn ($query) => $query->where('merchant_id', $merchantUser->merchant_id))
            ->with('order', 'installment')
            ->latest()
            ->paginate(min((int) $request->integer('per_page', 25), 100));

        return PaymentResource::collection($payments);
    }
}
