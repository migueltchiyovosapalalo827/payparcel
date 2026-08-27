<?php

declare(strict_types=1);

namespace App\Domain\Orders\Enums;

enum OrderStatus: string
{
    case Draft = 'draft';
    case PendingApproval = 'pending_approval';
    case Approved = 'approved';
    case Declined = 'declined';
    case Active = 'active';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function canTransitionTo(self $target): bool
    {
        return in_array($target, match ($this) {
            self::Draft => [self::PendingApproval, self::Cancelled],
            self::PendingApproval => [self::Approved, self::Declined, self::Cancelled],
            self::Approved => [self::Active, self::Cancelled],
            self::Active => [self::Completed],
            self::Declined, self::Completed, self::Cancelled => [],
        }, true);
    }

    public function isFinal(): bool
    {
        return in_array($this, [self::Declined, self::Completed, self::Cancelled], true);
    }
}
