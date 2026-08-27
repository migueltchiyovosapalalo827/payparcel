<?php

declare(strict_types=1);

namespace App\Domain\Risk\Enums;

enum RiskLevel: string
{
    case Low = 'low';
    case Medium = 'medium';
    case High = 'high';

    public static function fromScore(int $score): self
    {
        return match (true) {
            $score >= 71 => self::High,
            $score >= 31 => self::Medium,
            default => self::Low,
        };
    }
}
