<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Domain\Auth\Enums\UserRole;
use App\Domain\Auth\Models\User;
use App\Domain\Customers\Models\Customer;
use App\Domain\Installments\Actions\CreateInstallmentPlan;
use App\Domain\Ledger\Actions\EnsureAccount;
use App\Domain\Ledger\Actions\RecordSaleInLedger;
use App\Domain\Ledger\Enums\AccountOwnerType;
use App\Domain\Ledger\Enums\AccountType;
use App\Domain\Merchants\Models\Merchant;
use App\Domain\Merchants\Models\MerchantUser;
use App\Domain\Orders\Enums\OrderStatus;
use App\Domain\Orders\Models\Order;
use App\Domain\Payments\Models\PaymentMethod;
use App\Domain\Products\Models\Product;
use Illuminate\Database\Seeder;

/**
 * Dados de demonstração: 1 admin, 2 clientes, 1 merchant com 2 utilizadores.
 * Password de todas as contas: "password". Idempotente para volumes Docker antigos.
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        if (User::query()->where('email', 'admin@payparcel.test')->doesntExist()) {
            User::factory()->admin()->create([
                'name' => 'Admin PayParcel',
                'email' => 'admin@payparcel.test',
            ]);
        }

        $miguel = $this->customer('Miguel Sapalo', 'miguel@demo.test');
        $this->customer('Ana Costa', 'ana@demo.test');

        $merchant = Merchant::query()->where('email', 'geral@techstore.test')->first()
            ?? Merchant::factory()->create([
                'name' => 'TechStore',
                'legal_name' => 'TechStore Electrónica, Lda.',
                'email' => 'geral@techstore.test',
            ]);

        $this->merchantUser($merchant, 'Gestor TechStore', 'gestor@techstore.test', admin: true);
        $this->merchantUser($merchant, 'Operador TechStore', 'operador@techstore.test', admin: false);

        foreach ([
            ['name' => 'MacBook Air M4', 'description' => 'Portátil Apple 13"', 'price' => 120000],
            ['name' => 'iPhone 17', 'description' => 'Smartphone Apple 256GB', 'price' => 90000],
            ['name' => 'Monitor Dell 27"', 'description' => 'Monitor QHD IPS', 'price' => 35000],
            ['name' => 'Teclado mecânico', 'description' => 'Layout PT, switches red', 'price' => 9000],
        ] as $item) {
            if (Product::query()->where('merchant_id', $merchant->id)->where('name', $item['name'])->doesntExist()) {
                Product::factory()->for($merchant, 'merchant')->create($item);
            }
        }

        if (! PaymentMethod::query()->where('customer_id', $miguel->id)->exists()) {
            PaymentMethod::factory()->for($miguel, 'customer')->card('4242')->create([
                'is_default' => true,
            ]);
        }

        $monitor = Product::query()->where('name', 'Monitor Dell 27"')->firstOrFail();

        if (! Order::query()->where('customer_id', $miguel->id)->exists()) {
            $order = Order::factory()
                ->for($miguel, 'customer')
                ->for($merchant, 'merchant')
                ->approved()
                ->create([
                    'subtotal' => $monitor->price,
                    'discount' => 0,
                    'total' => $monitor->price,
                    'status' => OrderStatus::Approved,
                ]);

            $order->items()->create([
                'product_id' => $monitor->id,
                'product_name' => $monitor->name,
                'unit_price' => $monitor->price,
                'quantity' => 1,
                'line_total' => $monitor->price,
            ]);

            app(CreateInstallmentPlan::class)->handle($order, 4);
            app(RecordSaleInLedger::class)->handle($order);
        }

        app(EnsureAccount::class)->handle(AccountOwnerType::Platform, AccountType::Clearing);
        app(EnsureAccount::class)->handle(AccountOwnerType::Platform, AccountType::Revenue);
    }

    private function customer(string $name, string $email): Customer
    {
        $user = User::query()->where('email', $email)->first()
            ?? User::factory()->create(['name' => $name, 'email' => $email, 'role' => UserRole::Customer]);

        return $user->customer
            ?? Customer::factory()->for($user, 'user')->create(['full_name' => $name]);
    }

    private function merchantUser(Merchant $merchant, string $name, string $email, bool $admin): void
    {
        $user = User::query()->where('email', $email)->first()
            ?? User::factory()->merchantUser()->create(['name' => $name, 'email' => $email]);

        if (MerchantUser::query()->where('merchant_id', $merchant->id)->where('user_id', $user->id)->exists()) {
            return;
        }

        $factory = MerchantUser::factory()->for($merchant, 'merchant')->for($user, 'user');

        if ($admin) {
            $factory = $factory->admin();
        }

        $factory->create();
    }
}
