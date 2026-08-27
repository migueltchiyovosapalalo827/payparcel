<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_methods', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('customer_id')->constrained()->restrictOnDelete();
            $table->string('provider', 50);
            $table->string('provider_token', 255);
            $table->string('brand', 20);
            $table->char('last_four', 4);
            $table->unsignedSmallInteger('expiry_month');
            $table->unsignedSmallInteger('expiry_year');
            $table->boolean('is_default')->default(false);
            $table->string('status', 30)->default('active');
            $table->timestamps();

            $table->index(['customer_id', 'status']);
            $table->unique(['provider', 'provider_token']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE payment_methods ADD CONSTRAINT payment_methods_expiry_month_check CHECK (expiry_month BETWEEN 1 AND 12)');
            DB::statement("ALTER TABLE payment_methods ADD CONSTRAINT payment_methods_status_check CHECK (status IN ('active', 'expired', 'removed'))");
            DB::statement('CREATE UNIQUE INDEX payment_methods_one_default_per_customer ON payment_methods (customer_id) WHERE is_default = true');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_methods');
    }
};
