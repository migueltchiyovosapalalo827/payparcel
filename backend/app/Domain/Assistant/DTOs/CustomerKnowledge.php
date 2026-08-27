<?php

declare(strict_types=1);

namespace App\Domain\Assistant\DTOs;

final readonly class CustomerKnowledge
{
    /**
     * @param  list<string>  $allowedUuids
     */
    public function __construct(
        public string $customerUuid,
        public string $serialized,
        public array $allowedUuids,
        public ?string $email,
    ) {}
}
