<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Domain\Orders\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Order */
class OrderResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'reference' => $this->reference,
            'subtotal' => $this->subtotal,
            'discount' => $this->discount,
            'total' => $this->total,
            'currency' => $this->currency,
            'status' => $this->status,
            'approved_at' => $this->approved_at?->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String(),
            'items' => OrderItemResource::collection($this->whenLoaded('items')),
            'installment_plan' => new InstallmentPlanResource($this->whenLoaded('installmentPlan')),
            'payments' => PaymentResource::collection($this->whenLoaded('payments')),
            'merchant' => $this->whenLoaded('merchant', fn () => [
                'uuid' => $this->merchant?->uuid,
                'name' => $this->merchant?->name,
            ]),
            'customer' => $this->whenLoaded('customer', fn () => [
                'uuid' => $this->customer?->uuid,
                'full_name' => $this->customer?->full_name,
            ]),
        ];
    }
}
