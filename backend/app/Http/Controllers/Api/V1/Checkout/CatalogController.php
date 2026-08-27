<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Checkout;

use App\Domain\Products\Enums\ProductStatus;
use App\Domain\Products\Models\Product;
use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CatalogController extends Controller
{
    public function __invoke(): AnonymousResourceCollection
    {
        $products = Product::query()
            ->where('status', ProductStatus::Active)
            ->with('merchant')
            ->orderBy('name')
            ->get();

        return ProductResource::collection($products);
    }
}
