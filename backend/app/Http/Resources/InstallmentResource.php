<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Domain\Installments\Models\Installment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Installment */
class InstallmentResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'number' => $this->number,
            'amount' => $this->amount,
            'due_date' => $this->due_date->toDateString(),
            'paid_at' => $this->paid_at?->toIso8601String(),
            'status' => $this->status,
            'plan' => $this->whenLoaded('plan', fn () => [
                'uuid' => $this->plan?->uuid,
                'number_of_installments' => $this->plan?->number_of_installments,
            ]),
        ];
    }
}
