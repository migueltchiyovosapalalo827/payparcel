<?php

declare(strict_types=1);

namespace App\Domain\Products\Enums;

enum ProductStatus: string
{
    case Active = 'active';
    case Inactive = 'inactive';

    public function isOrderable(): bool
    {
        return $this === self::Active;
    }
}
