<?php

declare(strict_types=1);

use App\Domain\Payments\Enums\PaymentStatus;
use App\Domain\Payments\Models\Payment;
use App\Domain\Payments\Services\PaymentStateMachine;
use App\Domain\Shared\Exceptions\InvalidStateTransitionException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

it('throws on invalid payment transitions', function (PaymentStatus $from, PaymentStatus $to) {
    $payment = Payment::factory()->create(['status' => $from]);

    (new PaymentStateMachine)->transition($payment, $to);
})->with([
    'pending → captured' => [PaymentStatus::Pending, PaymentStatus::Captured],
    'pending → refunded' => [PaymentStatus::Pending, PaymentStatus::Refunded],
    'authorized → failed' => [PaymentStatus::Authorized, PaymentStatus::Failed],
    'authorized → pending' => [PaymentStatus::Authorized, PaymentStatus::Pending],
    'captured → cancelled' => [PaymentStatus::Captured, PaymentStatus::Cancelled],
    'captured → failed' => [PaymentStatus::Captured, PaymentStatus::Failed],
    'failed → pending' => [PaymentStatus::Failed, PaymentStatus::Pending],
    'failed → captured' => [PaymentStatus::Failed, PaymentStatus::Captured],
    'cancelled → pending' => [PaymentStatus::Cancelled, PaymentStatus::Pending],
    'refunded → captured' => [PaymentStatus::Refunded, PaymentStatus::Captured],
])->throws(InvalidStateTransitionException::class);
