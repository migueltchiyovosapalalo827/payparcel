<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Domain\Ledger\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Account */
class AccountResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'owner_type' => $this->owner_type,
            'type' => $this->type,
            'currency' => $this->currency,
        ];
    }
}
