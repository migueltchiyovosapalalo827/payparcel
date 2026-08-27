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
        Schema::create('risk_assessments', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('order_id')->constrained()->restrictOnDelete();
            $table->foreignId('customer_id')->constrained()->restrictOnDelete();
            $table->unsignedSmallInteger('score');
            $table->string('level', 10);
            $table->string('decision', 20);
            $table->json('factors');
            $table->timestamp('created_at')->useCurrent();

            $table->index('order_id');
            $table->index(['customer_id', 'created_at']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE risk_assessments ADD CONSTRAINT risk_assessments_score_check CHECK (score BETWEEN 0 AND 100)');
            DB::statement("ALTER TABLE risk_assessments ADD CONSTRAINT risk_assessments_level_check CHECK (level IN ('low', 'medium', 'high'))");
            DB::statement("ALTER TABLE risk_assessments ADD CONSTRAINT risk_assessments_decision_check CHECK (decision IN ('approved', 'declined', 'manual_review'))");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('risk_assessments');
    }
};
