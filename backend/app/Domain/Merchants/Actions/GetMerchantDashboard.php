<?php

declare(strict_types=1);

namespace App\Domain\Merchants\Actions;

use App\Domain\Merchants\Models\Merchant;
use App\Domain\Orders\Enums\OrderStatus;
use App\Domain\Orders\Models\Order;
use App\Domain\Payments\Enums\PaymentStatus;
use App\Domain\Payments\Models\Payment;
use App\Domain\Refunds\Enums\RefundStatus;
use App\Domain\Refunds\Models\Refund;

final readonly class GetMerchantDashboard
{
    /**
     * @return array<string, mixed>
     */
    public function handle(Merchant $merchant): array
    {
        $captured = (int) Payment::query()
            ->whereHas('order', fn ($query) => $query->where('merchant_id', $merchant->id))
            ->where('status', PaymentStatus::Captured)
            ->sum('amount');

        $pendingOrders = Order::query()
            ->where('merchant_id', $merchant->id)
            ->where('status', OrderStatus::PendingApproval)
            ->count();

        $openRefunds = Refund::query()
            ->whereHas('payment.order', fn ($query) => $query->where('merchant_id', $merchant->id))
            ->whereIn('status', [RefundStatus::Pending, RefundStatus::Processing])
            ->count();

        $recent = Order::query()
            ->where('merchant_id', $merchant->id)
            ->with('customer')
            ->latest()
            ->limit(8)
            ->get();

        $paymentsCaptured = Payment::query()
            ->whereHas('order', fn ($query) => $query->where('merchant_id', $merchant->id))
            ->where('status', PaymentStatus::Captured)
            ->count();

        return [
            'sales_captured' => $captured,
            'payments_captured' => $paymentsCaptured,
            'currency' => 'EUR',
            'pending_orders' => $pendingOrders,
            'open_refunds' => $openRefunds,
            'recent_orders' => $recent,
        ];
    }
}
