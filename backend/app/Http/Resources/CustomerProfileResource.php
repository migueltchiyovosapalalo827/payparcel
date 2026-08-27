<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Domain\Customers\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Customer */
class CustomerProfileResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'full_name' => $this->full_name,
            'phone' => $this->phone,
            'tax_number' => $this->tax_number,
            'date_of_birth' => $this->date_of_birth?->toDateString(),
            'status' => $this->status,
            'email' => $this->user?->email,
            'two_factor_enabled' => (bool) $this->user?->two_factor_enabled,
        ];
    }
}
