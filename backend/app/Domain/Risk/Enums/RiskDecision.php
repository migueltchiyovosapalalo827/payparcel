<?php

declare(strict_types=1);

namespace App\Domain\Risk\Enums;

enum RiskDecision: string
{
    case Approved = 'approved';
    case Declined = 'declined';
    case ManualReview = 'manual_review';
}
