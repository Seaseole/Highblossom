<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Device split per path, alongside the existing source split.
 *
 * Stored as JSON for the same reason `sources` is: the set of device categories
 * is small and fixed, and a column per category would make the rollup write
 * a wider row than the dashboard ever reads.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('analytics_daily', function (Blueprint $table) {
            $table->json('device_breakdown')->nullable()->after('sources');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('analytics_daily', function (Blueprint $table) {
            $table->dropColumn('device_breakdown');
        });
    }
};
