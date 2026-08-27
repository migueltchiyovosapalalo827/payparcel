<?php

declare(strict_types=1);

namespace App\Domain\Payments\Actions;

use App\Domain\Payments\Models\PaymentMethod;
use App\Domain\Shared\Exceptions\BusinessRuleException;
use Illuminate\Support\Facades\DB;

final readonly class SetDefaultPaymentMethod
{
    public function handle(PaymentMethod $method): PaymentMethod
    {
        if (! $method->status->isUsable()) {
            throw new BusinessRuleException('payment_method_not_available', 'O método de pagamento não está activo.');
        }

        return DB::transaction(function () use ($method): PaymentMethod {
            // Unset primeiro: o índice parcial UNIQUE(customer_id) WHERE is_default
            // só permite um default por cliente.
            PaymentMethod::query()
                ->where('customer_id', $method->customer_id)
                ->where('is_default', true)
                ->where('id', '!=', $method->id)
                ->update(['is_default' => false]);

            $method->is_default = true;
            $method->save();

            return $method;
        });
    }
}
