<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Domain\Auth\Enums\UserRole;
use App\Domain\Auth\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin User */
class UserResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            'status' => $this->status,
            'email_verified' => $this->hasVerifiedEmail(),
            'two_factor_enabled' => $this->two_factor_enabled,
            'merchant' => $this->when(
                $this->role === UserRole::MerchantUser,
                function () {
                    $link = $this->merchantUsers->first();

                    return [
                        'role' => $link?->role,
                        'uuid' => $link?->merchant?->uuid,
                        'name' => $link?->merchant?->name,
                    ];
                },
            ),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
