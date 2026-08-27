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
        Schema::create('payment_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('attempt_number');
            $table->string('status', 30);
            $table->json('provider_response')->nullable();
            $table->string('error_code', 50)->nullable();
            $table->string('error_message', 255)->nullable();
            $table->timestamp('attempted_at');
            $table->timestamp('created_at')->useCurrent();

            $table->unique(['payment_id', 'attempt_number']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE payment_attempts ADD CONSTRAINT payment_attempts_number_check CHECK (attempt_number > 0)');
            DB::statement("ALTER TABLE payment_attempts ADD CONSTRAINT payment_attempts_status_check CHECK (status IN ('succeeded', 'failed'))");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_attempts');
    }
};
