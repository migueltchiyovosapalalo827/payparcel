<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Merchant;

use App\Domain\Payments\Models\Payment;
use App\Domain\Refunds\Actions\RequestRefund;
use App\Domain\Refunds\Models\Refund;
use App\Http\Controllers\Concerns\RequiresIdempotencyKey;
use App\Http\Controllers\Concerns\ResolvesActors;
use App\Http\Controllers\Controller;
use App\Http\Requests\Refunds\StoreRefundRequest;
use App\Http\Resources\RefundResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class RefundController extends Controller
{
    use RequiresIdempotencyKey, ResolvesActors;

    public function index(Request $request): AnonymousResourceCollection
    {
        $merchantUser = $this->currentMerchantUser($request);

        $refunds = Refund::query()
            ->whereHas('payment.order', fn ($query) => $query->where('merchant_id', $merchantUser->merchant_id))
            ->with('payment')
            ->latest()
            ->paginate(min((int) $request->integer('per_page', 25), 100));

        return RefundResource::collection($refunds);
    }

    public function store(StoreRefundRequest $request, RequestRefund $requestRefund): JsonResponse
    {
        $merchantUser = $this->currentMerchantUser($request);

        $this->authorize('requestRefund', $merchantUser);

        $payment = Payment::query()
            ->whereHas('order', fn ($query) => $query->where('merchant_id', $merchantUser->merchant_id))
            ->where('uuid', $request->string('payment_uuid')->toString())
            ->firstOrFail();

        $refund = $requestRefund->handle(
            $payment,
            $this->currentUser($request),
            $request->integer('amount'),
            $this->idempotencyKey($request),
            $request->filled('reason') ? $request->string('reason')->toString() : null,
        );

        $status = $refund->wasRecentlyCreated ? 201 : 200;

        return (new RefundResource($refund->load('payment')))->response()->setStatusCode($status);
    }
}
