<?php

declare(strict_types=1);

namespace App\Domain\Admin\Actions;

use App\Domain\Customers\Models\Customer;
use App\Domain\Merchants\Models\Merchant;
use App\Domain\Orders\Enums\OrderStatus;
use App\Domain\Orders\Models\Order;
use App\Domain\Payments\Enums\PaymentStatus;
use App\Domain\Payments\Enums\WebhookStatus;
use App\Domain\Payments\Models\Payment;
use App\Domain\Payments\Models\Webhook;

final readonly class GetAdminDashboard
{
    /**
     * @return array<string, mixed>
     */
    public function handle(): array
    {
        return [
            'customers' => Customer::query()->count(),
            'merchants' => Merchant::query()->count(),
            'pending_orders' => Order::query()->where('status', OrderStatus::PendingApproval)->count(),
            'captured_payments' => Payment::query()->where('status', PaymentStatus::Captured)->count(),
            'failed_webhooks' => Webhook::query()->where('status', WebhookStatus::Failed)->count(),
            'currency' => 'EUR',
            'captured_volume' => (int) Payment::query()->where('status', PaymentStatus::Captured)->sum('amount'),
        ];
    }
}
