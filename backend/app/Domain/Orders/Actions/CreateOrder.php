<?php

declare(strict_types=1);

namespace App\Domain\Orders\Actions;

use App\Domain\Audit\Actions\RecordAuditLog;
use App\Domain\Audit\Enums\AuditAction;
use App\Domain\Customers\Models\Customer;
use App\Domain\Merchants\Models\Merchant;
use App\Domain\Orders\DTOs\CreateOrderData;
use App\Domain\Orders\Enums\OrderStatus;
use App\Domain\Orders\Models\Order;
use App\Domain\Orders\Services\OrderReferenceGenerator;
use App\Domain\Products\Models\Product;
use App\Domain\Shared\Exceptions\BusinessRuleException;
use App\Domain\Shared\ValueObjects\Money;
use Illuminate\Support\Facades\DB;

final readonly class CreateOrder
{
    public function __construct(
        private OrderReferenceGenerator $referenceGenerator,
        private RecordAuditLog $recordAuditLog,
    ) {}

    public function handle(Customer $customer, CreateOrderData $data): Order
    {
        if (! $customer->status->canCreateOrders()) {
            throw new BusinessRuleException('customer_not_eligible', 'A tua conta não pode criar compras neste momento.', 403);
        }

        $merchant = Merchant::query()->where('uuid', $data->merchantUuid)->first();

        if ($merchant === null || ! $merchant->status->canSell()) {
            throw new BusinessRuleException('merchant_not_available', 'A loja não está disponível.');
        }

        $products = $this->resolveProducts($merchant, $data);

        return DB::transaction(function () use ($customer, $merchant, $products, $data): Order {
            $subtotal = Money::zero();
            $lines = [];

            foreach ($data->items as $item) {
                $product = $products[$item->productUuid];
                $lineTotal = Money::fromCents($product->price)->multiply($item->quantity);
                $subtotal = $subtotal->add($lineTotal);

                $lines[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit_price' => $product->price,
                    'quantity' => $item->quantity,
                    'line_total' => $lineTotal->amount,
                ];
            }

            $discount = Money::zero();
            $total = $subtotal->subtract($discount);

            $order = Order::create([
                'reference' => $this->referenceGenerator->next(),
                'customer_id' => $customer->id,
                'merchant_id' => $merchant->id,
                'subtotal' => $subtotal->amount,
                'discount' => $discount->amount,
                'total' => $total->amount,
                'currency' => $subtotal->currency,
                'status' => OrderStatus::Draft,
            ]);

            $order->items()->createMany($lines);

            $this->recordAuditLog->handle(
                action: AuditAction::OrderCreated,
                actor: $customer->user,
                entity: $order,
                newValues: ['reference' => $order->reference, 'total' => $order->total],
                ipAddress: $data->ipAddress,
                userAgent: $data->userAgent,
            );

            return $order;
        });
    }

    /**
     * @return array<string, Product>
     */
    private function resolveProducts(Merchant $merchant, CreateOrderData $data): array
    {
        if ($data->items === []) {
            throw new BusinessRuleException('order_empty', 'A compra tem de ter pelo menos um produto.');
        }

        $uuids = array_map(fn ($item) => $item->productUuid, $data->items);

        $products = Product::query()
            ->where('merchant_id', $merchant->id)
            ->whereIn('uuid', $uuids)
            ->get()
            ->keyBy('uuid');

        foreach ($data->items as $item) {
            $product = $products->get($item->productUuid);

            if ($product === null) {
                throw new BusinessRuleException('product_not_available', 'Um dos produtos não existe nesta loja.');
            }

            if (! $product->status->isOrderable()) {
                throw new BusinessRuleException('product_not_available', "O produto \"{$product->name}\" não está disponível.");
            }
        }

        return $products->all();
    }
}
