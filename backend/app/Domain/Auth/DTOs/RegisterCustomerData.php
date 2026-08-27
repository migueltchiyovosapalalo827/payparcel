<?php

declare(strict_types=1);

namespace App\Domain\Auth\DTOs;

final readonly class RegisterCustomerData
{
    public function __construct(
        public string $name,
        public string $email,
        public string $password,
        public ?string $ipAddress = null,
        public ?string $userAgent = null,
    ) {}
}
