<?php

declare(strict_types=1);

namespace App\Domain\Audit\Enums;

enum AuditAction: string
{
    case UserRegistered = 'USER_REGISTERED';
    case EmailVerified = 'EMAIL_VERIFIED';
    case LoginSucceeded = 'LOGIN_SUCCEEDED';
    case LoginFailed = 'LOGIN_FAILED';
    case LoggedOut = 'LOGGED_OUT';
    case PasswordResetRequested = 'PASSWORD_RESET_REQUESTED';
    case PasswordReset = 'PASSWORD_RESET';
    case OrderCreated = 'ORDER_CREATED';
    case OrderSubmitted = 'ORDER_SUBMITTED';
    case OrderApproved = 'ORDER_APPROVED';
    case OrderDeclined = 'ORDER_DECLINED';
    case OrderCancelled = 'ORDER_CANCELLED';
    case InstallmentPlanCreated = 'INSTALLMENT_PLAN_CREATED';
    case PaymentCaptured = 'PAYMENT_CAPTURED';
    case PaymentFailed = 'PAYMENT_FAILED';
    case PaymentMethodAdded = 'PAYMENT_METHOD_ADDED';
    case PaymentMethodRemoved = 'PAYMENT_METHOD_REMOVED';
    case RefundRequested = 'REFUND_REQUESTED';
    case RefundCompleted = 'REFUND_COMPLETED';
    case RefundFailed = 'REFUND_FAILED';
    case TwoFactorEnabled = 'TWO_FACTOR_ENABLED';
    case CustomerStatusChanged = 'CUSTOMER_STATUS_CHANGED';
    case MerchantStatusChanged = 'MERCHANT_STATUS_CHANGED';
    case WebhookReprocessed = 'WEBHOOK_REPROCESSED';
    case LedgerViewed = 'LEDGER_VIEWED';
    case RiskAssessed = 'RISK_ASSESSED';
    case AssistantQueried = 'ASSISTANT_QUERIED';
}
