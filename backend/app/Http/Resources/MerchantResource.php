<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Domain\Merchants\Models\Merchant;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Merchant */
class MerchantResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'name' => $this->name,
            'legal_name' => $this->legal_name,
            'tax_number' => $this->tax_number,
            'email' => $this->email,
            'phone' => $this->phone,
            'status' => $this->status,
            'commission_rate' => $this->commission_rate,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
