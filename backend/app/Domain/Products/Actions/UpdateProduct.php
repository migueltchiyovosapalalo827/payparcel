<?php

declare(strict_types=1);

namespace App\Domain\Products\Actions;

use App\Domain\Products\DTOs\ProductData;
use App\Domain\Products\Models\Product;

final readonly class UpdateProduct
{
    public function handle(Product $product, ProductData $data): Product
    {
        $product->update([
            'name' => $data->name,
            'description' => $data->description,
            'price' => $data->price,
            'status' => $data->status,
        ]);

        return $product;
    }
}
