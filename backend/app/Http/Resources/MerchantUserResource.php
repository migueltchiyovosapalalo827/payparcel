<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Domain\Merchants\Models\MerchantUser;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin MerchantUser */
class MerchantUserResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->user?->uuid,
            'name' => $this->user?->name,
            'email' => $this->user?->email,
            'role' => $this->role,
            'status' => $this->user?->status,
        ];
    }
}
