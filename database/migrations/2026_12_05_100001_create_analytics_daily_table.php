<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Pre-aggregated daily analytics per path.
 *
 * Populated by the `analytics:rollup` command from `visitor_events` rows.
 * The dashboard reads exclusively from this table so queries stay fast
 * regardless of raw event volume. Source breakdown is stored as JSON to
 * avoid a column per traffic channel.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('analytics_daily', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('path', 512);

            $table->unsignedInteger('views')->default(0);
            $table->unsignedInteger('unique_visitors')->default(0);
            $table->unsignedInteger('sessions')->default(0);
            $table->unsignedInteger('bounces')->default(0);
            $table->unsignedInteger('avg_duration_seconds')->default(0);

            // {"direct": 12, "organic": 5, "social": 2, ...}
            $table->json('sources')->nullable();

            $table->timestamps();

            $table->unique(['date', 'path']);
            $table->index('date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('analytics_daily');
    }
};
