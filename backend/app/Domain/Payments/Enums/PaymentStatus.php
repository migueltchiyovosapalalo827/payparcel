<?php

declare(strict_types=1);

namespace App\Domain\Payments\Enums;

enum PaymentStatus: string
{
    case Pending = 'pending';
    case Authorized = 'authorized';
    case Captured = 'captured';
    case Failed = 'failed';
    case Cancelled = 'cancelled';
    case Refunded = 'refunded';

    public function canTransitionTo(self $target): bool
    {
        return in_array($target, match ($this) {
            self::Pending => [self::Authorized, self::Failed, self::Cancelled],
            self::Authorized => [self::Captured, self::Cancelled],
            self::Captured => [self::Refunded],
            self::Failed, self::Cancelled, self::Refunded => [],
        }, true);
    }

    public function isFinal(): bool
    {
        return in_array($this, [self::Failed, self::Cancelled, self::Refunded], true);
    }
}
