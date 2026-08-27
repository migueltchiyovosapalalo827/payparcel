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
        Schema::create('refunds', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('payment_id')->constrained()->restrictOnDelete();
            $table->foreignId('requested_by')->constrained('users')->restrictOnDelete();
            $table->string('provider_reference', 100)->nullable();
            $table->uuid('idempotency_key')->unique();
            $table->unsignedBigInteger('amount');
            $table->char('currency', 3)->default('EUR');
            $table->string('reason', 255)->nullable();
            $table->string('status', 30)->default('pending');
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index('payment_id');
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE refunds ADD CONSTRAINT refunds_amount_check CHECK (amount > 0)');
            DB::statement("ALTER TABLE refunds ADD CONSTRAINT refunds_status_check CHECK (status IN ('pending', 'processing', 'completed', 'failed'))");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('refunds');
    }
};
