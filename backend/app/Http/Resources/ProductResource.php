<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Domain\Products\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Product */
class ProductResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'name' => $this->name,
            'description' => $this->description,
            'price' => $this->price,
            'currency' => $this->currency,
            'status' => $this->status,
            'created_at' => $this->created_at?->toIso8601String(),
            'merchant' => $this->whenLoaded('merchant', fn () => [
                'uuid' => $this->merchant?->uuid,
                'name' => $this->merchant?->name,
            ]),
        ];
    }
}
