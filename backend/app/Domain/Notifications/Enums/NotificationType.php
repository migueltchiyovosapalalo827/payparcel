<?php

declare(strict_types=1);

namespace App\Domain\Notifications\Enums;

enum NotificationType: string
{
    case PaymentCaptured = 'payment.captured';
    case PaymentFailed = 'payment.failed';
    case RefundCompleted = 'refund.completed';
    case InstallmentDueSoon = 'installment.due_soon';
}
