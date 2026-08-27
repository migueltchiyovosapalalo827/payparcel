<?php

declare(strict_types=1);

namespace App\Domain\Products\Actions;

use App\Domain\Merchants\Models\Merchant;
use App\Domain\Products\DTOs\ProductData;
use App\Domain\Products\Models\Product;

final readonly class CreateProduct
{
    public function handle(Merchant $merchant, ProductData $data): Product
    {
        return Product::create([
            'merchant_id' => $merchant->id,
            'name' => $data->name,
            'description' => $data->description,
            'price' => $data->price,
            'status' => $data->status,
        ]);
    }
}
