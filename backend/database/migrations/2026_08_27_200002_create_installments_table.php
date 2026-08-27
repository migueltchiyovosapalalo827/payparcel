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
        Schema::create('installments', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('installment_plan_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('number');
            $table->unsignedBigInteger('amount');
            $table->date('due_date');
            $table->timestamp('paid_at')->nullable();
            $table->string('status', 30)->default('pending');
            $table->timestamps();

            $table->unique(['installment_plan_id', 'number']);
            $table->index(['due_date', 'status']);
            $table->index('status');
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE installments ADD CONSTRAINT installments_number_check CHECK (number > 0)');
            DB::statement('ALTER TABLE installments ADD CONSTRAINT installments_amount_check CHECK (amount > 0)');
            DB::statement("ALTER TABLE installments ADD CONSTRAINT installments_status_check CHECK (status IN ('pending', 'processing', 'paid', 'overdue', 'cancelled'))");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('installments');
    }
};
