<?php

declare(strict_types=1);

namespace App\Domain\Orders\DTOs;

final readonly class OrderItemData
{
    public function __construct(
        public string $productUuid,
        public int $quantity,
    ) {}
}
