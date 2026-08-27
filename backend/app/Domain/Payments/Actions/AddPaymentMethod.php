<?php

declare(strict_types=1);

namespace App\Domain\Payments\Actions;

use App\Domain\Audit\Actions\RecordAuditLog;
use App\Domain\Audit\Enums\AuditAction;
use App\Domain\Customers\Models\Customer;
use App\Domain\Payments\Enums\PaymentMethodStatus;
use App\Domain\Payments\Models\PaymentMethod;
use App\Domain\Payments\Providers\PaymentProviderInterface;
use App\Domain\Shared\Exceptions\BusinessRuleException;
use Illuminate\Support\Facades\DB;

final readonly class AddPaymentMethod
{
    public function __construct(
        private PaymentProviderInterface $provider,
        private RecordAuditLog $recordAuditLog,
    ) {}

    /**
     * @param  array{provider_token: string, brand: string, last_four: string, expiry_month: int, expiry_year: int}  $data
     */
    public function handle(Customer $customer, array $data): PaymentMethod
    {
        $exists = PaymentMethod::query()
            ->where('provider', $this->provider->name())
            ->where('provider_token', $data['provider_token'])
            ->exists();

        if ($exists) {
            throw new BusinessRuleException('payment_method_already_exists', 'Este cartão já está registado.');
        }

        return DB::transaction(function () use ($customer, $data): PaymentMethod {
            $isFirst = PaymentMethod::query()
                ->where('customer_id', $customer->id)
                ->where('status', PaymentMethodStatus::Active)
                ->doesntExist();

            $method = PaymentMethod::create([
                'customer_id' => $customer->id,
                'provider' => $this->provider->name(),
                'provider_token' => $data['provider_token'],
                'brand' => $data['brand'],
                'last_four' => $data['last_four'],
                'expiry_month' => $data['expiry_month'],
                'expiry_year' => $data['expiry_year'],
                'is_default' => $isFirst,
                'status' => PaymentMethodStatus::Active,
            ]);

            $this->recordAuditLog->handle(
                action: AuditAction::PaymentMethodAdded,
                actor: $customer->user,
                entity: $method,
                newValues: ['brand' => $method->brand, 'last_four' => $method->last_four],
            );

            return $method;
        });
    }
}
