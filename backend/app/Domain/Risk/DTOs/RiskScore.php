<?php

declare(strict_types=1);

namespace App\Domain\Risk\DTOs;

use App\Domain\Risk\Enums\RiskDecision;
use App\Domain\Risk\Enums\RiskLevel;

final readonly class RiskScore
{
    /**
     * @param  list<RiskFactor>  $factors
     * @param  list<string>  $fraudFlags
     */
    public function __construct(
        public int $score,
        public RiskLevel $level,
        public RiskDecision $decision,
        public array $factors,
        public array $fraudFlags,
    ) {}

    /** @return list<array<string, mixed>> */
    public function factorsPayload(): array
    {
        $payload = array_map(static fn (RiskFactor $factor): array => $factor->toArray(), $this->factors);
        $payload[] = [
            'code' => 'fraud_flags',
            'label' => 'Sinalizadores de fraude (simulação)',
            'weight' => 0,
            'contribution' => 0,
            'input' => $this->fraudFlags,
            'fraud_flag' => $this->fraudFlags !== [],
        ];

        return $payload;
    }
}
