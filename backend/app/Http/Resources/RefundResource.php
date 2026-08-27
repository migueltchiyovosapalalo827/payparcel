<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Domain\Refunds\Models\Refund;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Refund */
class RefundResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'amount' => $this->amount,
            'currency' => $this->currency,
            'reason' => $this->reason,
            'status' => $this->status,
            'completed_at' => $this->completed_at?->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String(),
            'payment' => $this->whenLoaded('payment', fn () => [
                'uuid' => $this->payment?->uuid,
                'amount' => $this->payment?->amount,
                'status' => $this->payment?->status,
            ]),
        ];
    }
}
