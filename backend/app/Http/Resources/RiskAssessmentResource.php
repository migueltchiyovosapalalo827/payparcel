<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Domain\Risk\Models\RiskAssessment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin RiskAssessment */
class RiskAssessmentResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'score' => $this->score,
            'level' => $this->level->value,
            'decision' => $this->decision->value,
            'factors' => $this->factors,
            'simulation' => true,
            'created_at' => $this->created_at?->toIso8601String(),
            'order' => $this->whenLoaded('order', fn () => [
                'uuid' => $this->order?->uuid,
                'reference' => $this->order?->reference,
                'total' => $this->order?->total,
                'currency' => $this->order?->currency,
                'status' => $this->order?->status?->value,
            ]),
            'customer' => $this->whenLoaded('customer', fn () => [
                'uuid' => $this->customer?->uuid,
                'full_name' => $this->customer?->full_name,
            ]),
        ];
    }
}
