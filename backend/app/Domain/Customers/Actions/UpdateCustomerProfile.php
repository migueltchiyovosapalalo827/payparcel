<?php

declare(strict_types=1);

namespace App\Domain\Customers\Actions;

use App\Domain\Customers\Models\Customer;

final readonly class UpdateCustomerProfile
{
    /**
     * @param  array{full_name?: string, phone?: string|null, tax_number?: string|null}  $data
     */
    public function handle(Customer $customer, array $data): Customer
    {
        if (array_key_exists('full_name', $data) && $data['full_name'] !== '') {
            $customer->full_name = $data['full_name'];
            $customer->user?->update(['name' => $data['full_name']]);
        }

        if (array_key_exists('phone', $data)) {
            $customer->phone = $data['phone'];
        }

        if (array_key_exists('tax_number', $data)) {
            $customer->tax_number = $data['tax_number'];
        }

        $customer->save();

        return $customer->load('user');
    }
}
