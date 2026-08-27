<?php

declare(strict_types=1);

namespace App\Domain\Payments\Providers;

enum ProviderPaymentStatus: string
{
    case Captured = 'captured';
    case Authorized = 'authorized';
    case Pending = 'pending';
    case Failed = 'failed';
}
