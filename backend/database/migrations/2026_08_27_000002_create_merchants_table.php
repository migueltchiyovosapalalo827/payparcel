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
        Schema::create('merchants', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('name', 150);
            $table->string('legal_name', 255);
            $table->string('tax_number', 20)->unique();
            $table->string('email');
            $table->string('phone', 30)->nullable();
            $table->string('status', 30)->default('pending')->index();
            $table->decimal('commission_rate', 5, 4)->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE merchants ADD CONSTRAINT merchants_status_check CHECK (status IN ('pending', 'active', 'suspended'))");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('merchants');
    }
};
