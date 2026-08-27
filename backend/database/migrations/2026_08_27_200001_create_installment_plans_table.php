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
        Schema::create('installment_plans', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('order_id')->unique()->constrained()->restrictOnDelete();
            $table->unsignedInteger('number_of_installments');
            $table->unsignedBigInteger('installment_amount');
            $table->decimal('interest_rate', 5, 4)->default(0);
            $table->unsignedBigInteger('total_amount');
            $table->date('first_payment_at');
            $table->string('status', 30)->default('active');
            $table->timestamps();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE installment_plans ADD CONSTRAINT installment_plans_number_check CHECK (number_of_installments IN (3, 4, 6, 12))');
            DB::statement('ALTER TABLE installment_plans ADD CONSTRAINT installment_plans_amount_check CHECK (installment_amount > 0)');
            DB::statement('ALTER TABLE installment_plans ADD CONSTRAINT installment_plans_total_check CHECK (total_amount > 0)');
            DB::statement("ALTER TABLE installment_plans ADD CONSTRAINT installment_plans_status_check CHECK (status IN ('active', 'completed', 'cancelled', 'defaulted'))");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('installment_plans');
    }
};
