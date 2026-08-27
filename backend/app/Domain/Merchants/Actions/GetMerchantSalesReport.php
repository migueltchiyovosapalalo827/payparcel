<?php

declare(strict_types=1);

namespace App\Domain\Merchants\Actions;

use App\Domain\Merchants\Models\Merchant;
use App\Domain\Payments\Enums\PaymentStatus;
use App\Domain\Payments\Models\Payment;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;

final readonly class GetMerchantSalesReport
{
    /**
     * @return array<string, mixed>
     */
    public function handle(Merchant $merchant, CarbonImmutable $from, CarbonImmutable $to): array
    {
        $rows = Payment::query()
            ->whereHas('order', fn ($query) => $query->where('merchant_id', $merchant->id))
            ->where('status', PaymentStatus::Captured)
            ->whereBetween('paid_at', [$from->startOfDay(), $to->endOfDay()])
            ->selectRaw('DATE(paid_at) as day, COUNT(*) as payments, SUM(amount) as total')
            ->groupBy(DB::raw('DATE(paid_at)'))
            ->orderBy('day')
            ->get();

        return [
            'from' => $from->toDateString(),
            'to' => $to->toDateString(),
            'currency' => 'EUR',
            'total' => (int) $rows->sum('total'),
            'payments' => (int) $rows->sum('payments'),
            'days' => $rows->map(function (Payment $row): array {
                return [
                    'date' => (string) $row->getAttribute('day'),
                    'payments' => (int) $row->getAttribute('payments'),
                    'total' => (int) $row->getAttribute('total'),
                ];
            })->all(),
        ];
    }
}
