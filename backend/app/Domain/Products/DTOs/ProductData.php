<?php

declare(strict_types=1);

namespace App\Domain\Products\DTOs;

use App\Domain\Products\Enums\ProductStatus;

final readonly class ProductData
{
    public function __construct(
        public string $name,
        public ?string $description,
        public int $price,
        public ProductStatus $status = ProductStatus::Active,
    ) {}
}
