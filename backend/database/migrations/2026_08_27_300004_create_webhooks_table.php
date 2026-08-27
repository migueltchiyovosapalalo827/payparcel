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
        Schema::create('webhooks', function (Blueprint $table) {
            $table->id();
            $table->string('provider', 50);
            $table->string('event_id', 100);
            $table->string('event_type', 60);
            $table->json('payload');
            $table->string('signature', 255);
            $table->string('status', 30)->default('received');
            $table->timestamp('processed_at')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->unique(['provider', 'event_id']);
            $table->index(['status', 'created_at']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE webhooks ADD CONSTRAINT webhooks_status_check CHECK (status IN ('received', 'processed', 'failed', 'ignored'))");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('webhooks');
    }
};
