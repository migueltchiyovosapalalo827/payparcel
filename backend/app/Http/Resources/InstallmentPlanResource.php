<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Domain\Installments\Models\InstallmentPlan;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin InstallmentPlan */
class InstallmentPlanResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'number_of_installments' => $this->number_of_installments,
            'installment_amount' => $this->installment_amount,
            'total_amount' => $this->total_amount,
            'first_payment_at' => $this->first_payment_at->toDateString(),
            'status' => $this->status,
            'installments' => InstallmentResource::collection($this->whenLoaded('installments')),
        ];
    }
}
