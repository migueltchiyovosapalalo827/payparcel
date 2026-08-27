<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Domain\Ledger\Models\LedgerEntry;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin LedgerEntry */
class LedgerEntryResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'direction' => $this->direction,
            'amount' => $this->amount,
            'currency' => $this->currency,
            'created_at' => $this->created_at->toIso8601String(),
            'account' => $this->whenLoaded('account', fn () => [
                'uuid' => $this->account?->uuid,
                'owner_type' => $this->account?->owner_type,
                'type' => $this->account?->type,
            ]),
        ];
    }
}
