<?php

declare(strict_types=1);

namespace App\Domain\Risk\DTOs;

final readonly class RiskFactor
{
    public function __construct(
        public string $code,
        public string $label,
        public int $weight,
        public int $contribution,
        public int|float|string|null $input,
        public bool $fraudFlag = false,
    ) {}

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'code' => $this->code,
            'label' => $this->label,
            'weight' => $this->weight,
            'contribution' => $this->contribution,
            'input' => $this->input,
            'fraud_flag' => $this->fraudFlag,
        ];
    }
}
