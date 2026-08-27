<?php

declare(strict_types=1);

namespace App\Domain\Installments\Enums;

enum InstallmentStatus: string
{
    case Pending = 'pending';
    case Processing = 'processing';
    case Paid = 'paid';
    case Overdue = 'overdue';
    case Cancelled = 'cancelled';

    public function canTransitionTo(self $target): bool
    {
        return in_array($target, match ($this) {
            self::Pending => [self::Processing, self::Overdue, self::Cancelled],
            self::Processing => [self::Paid, self::Pending],
            self::Overdue => [self::Processing, self::Cancelled],
            self::Paid, self::Cancelled => [],
        }, true);
    }

    public function isFinal(): bool
    {
        return in_array($this, [self::Paid, self::Cancelled], true);
    }
}
