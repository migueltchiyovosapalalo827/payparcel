<?php

declare(strict_types=1);

namespace App\Domain\Risk\DTOs;

final readonly class RiskSignals
{
    public function __construct(
        public int $overdueInstallments,
        public int $activePlans,
        public int $requestedAmount,
        public ?int $historicalAverage,
        public int $accountAgeDays,
        public int $successfulPurchases,
        public int $submissionsLast24h,
        public int $mediumMaxAutoApproveCents,
    ) {}
}
