<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Admin;

use App\Domain\Payments\Models\Payment;
use App\Http\Controllers\Controller;
use App\Http\Resources\PaymentResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PaymentController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $payments = Payment::query()
            ->with('order', 'customer', 'installment')
            ->latest()
            ->paginate(min((int) $request->integer('per_page', 25), 100));

        return PaymentResource::collection($payments);
    }

    public function show(string $uuid): PaymentResource
    {
        $payment = Payment::query()
            ->where('uuid', $uuid)
            ->with('order', 'customer', 'installment', 'attempts', 'paymentMethod')
            ->firstOrFail();

        return new PaymentResource($payment);
    }
}
