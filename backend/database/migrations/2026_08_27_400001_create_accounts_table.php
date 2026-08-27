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
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('owner_type', 30);
            $table->unsignedBigInteger('owner_id')->nullable();
            $table->string('type', 30);
            $table->char('currency', 3)->default('EUR');
            $table->timestamps();
        });

        DB::statement('CREATE UNIQUE INDEX accounts_owner_unique ON accounts (owner_type, owner_id, type, currency) WHERE owner_id IS NOT NULL');
        DB::statement('CREATE UNIQUE INDEX accounts_platform_unique ON accounts (owner_type, type, currency) WHERE owner_id IS NULL');

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE accounts ADD CONSTRAINT accounts_owner_type_check CHECK (owner_type IN ('customer', 'merchant', 'platform'))");
            DB::statement("ALTER TABLE accounts ADD CONSTRAINT accounts_type_check CHECK (type IN ('receivable', 'payable', 'revenue', 'clearing'))");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('accounts');
    }
};
