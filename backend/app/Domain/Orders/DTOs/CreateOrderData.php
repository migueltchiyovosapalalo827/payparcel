<?php

declare(strict_types=1);

namespace App\Domain\Orders\DTOs;

final readonly class CreateOrderData
{
    /**
     * @param  list<OrderItemData>  $items
     */
    public function __construct(
        public string $merchantUuid,
        public array $items,
        public ?string $ipAddress = null,
        public ?string $userAgent = null,
    ) {}
}
