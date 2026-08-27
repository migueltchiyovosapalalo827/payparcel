<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Domain\Payments\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Payment */
class PaymentResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'amount' => $this->amount,
            'currency' => $this->currency,
            'status' => $this->status,
            'failure_reason' => $this->failure_reason,
            'paid_at' => $this->paid_at?->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String(),
            'installment' => new InstallmentResource($this->whenLoaded('installment')),
            'payment_method' => new PaymentMethodResource($this->whenLoaded('paymentMethod')),
            'order' => $this->whenLoaded('order', fn () => [
                'uuid' => $this->order?->uuid,
                'reference' => $this->order?->reference,
            ]),
            'attempts' => PaymentAttemptResource::collection($this->whenLoaded('attempts')),
            'customer' => $this->whenLoaded('customer', fn () => [
                'uuid' => $this->customer?->uuid,
                'full_name' => $this->customer?->full_name,
            ]),
        ];
    }
}
