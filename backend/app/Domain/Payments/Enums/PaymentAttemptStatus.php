<?php

declare(strict_types=1);

namespace App\Domain\Payments\Enums;

enum PaymentAttemptStatus: string
{
    case Succeeded = 'succeeded';
    case Failed = 'failed';
}
