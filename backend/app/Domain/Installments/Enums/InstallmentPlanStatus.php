<?php

declare(strict_types=1);

namespace App\Domain\Installments\Enums;

enum InstallmentPlanStatus: string
{
    case Active = 'active';
    case Completed = 'completed';
    case Cancelled = 'cancelled';
    case Defaulted = 'defaulted';
}
