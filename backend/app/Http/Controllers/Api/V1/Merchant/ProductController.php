<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Merchant;

use App\Domain\Merchants\Models\MerchantUser;
use App\Domain\Products\Actions\CreateProduct;
use App\Domain\Products\Actions\UpdateProduct;
use App\Domain\Products\DTOs\ProductData;
use App\Domain\Products\Enums\ProductStatus;
use App\Domain\Products\Models\Product;
use App\Http\Controllers\Concerns\ResolvesActors;
use App\Http\Controllers\Controller;
use App\Http\Requests\Merchant\ProductRequest;
use App\Http\Resources\ProductResource;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductController extends Controller
{
    use ResolvesActors;

    public function index(Request $request): AnonymousResourceCollection
    {
        $merchantUser = $this->currentMerchantUser($request);

        $products = Product::query()
            ->where('merchant_id', $merchantUser->merchant_id)
            ->latest()
            ->paginate(min((int) $request->integer('per_page', 25), 100));

        return ProductResource::collection($products);
    }

    public function store(ProductRequest $request, CreateProduct $createProduct): JsonResponse
    {
        $merchantUser = $this->currentMerchantUser($request);
        $this->assertCanManageProducts($merchantUser);

        $merchant = $merchantUser->merchant;

        if ($merchant === null) {
            throw new AuthorizationException;
        }

        $product = $createProduct->handle($merchant, $this->data($request));

        return (new ProductResource($product))->response()->setStatusCode(201);
    }

    public function update(ProductRequest $request, string $uuid, UpdateProduct $updateProduct): ProductResource
    {
        $merchantUser = $this->currentMerchantUser($request);
        $this->assertCanManageProducts($merchantUser);

        $product = $this->findProduct($merchantUser, $uuid);

        return new ProductResource($updateProduct->handle($product, $this->data($request)));
    }

    public function destroy(Request $request, string $uuid): JsonResponse
    {
        $merchantUser = $this->currentMerchantUser($request);
        $this->assertCanManageProducts($merchantUser);

        $this->findProduct($merchantUser, $uuid)->delete();

        return response()->json(['data' => ['message' => 'Produto removido.']]);
    }

    private function findProduct(MerchantUser $merchantUser, string $uuid): Product
    {
        return Product::query()
            ->where('merchant_id', $merchantUser->merchant_id)
            ->where('uuid', $uuid)
            ->firstOrFail();
    }

    private function assertCanManageProducts(MerchantUser $merchantUser): void
    {
        $this->authorize('manageProducts', $merchantUser);
    }

    private function data(ProductRequest $request): ProductData
    {
        return new ProductData(
            name: $request->string('name')->toString(),
            description: $request->filled('description') ? $request->string('description')->toString() : null,
            price: $request->integer('price'),
            status: $request->filled('status')
                ? ProductStatus::from($request->string('status')->toString())
                : ProductStatus::Active,
        );
    }
}
