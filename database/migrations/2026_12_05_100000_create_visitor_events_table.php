<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Raw visitor page-view events collected from the public site.
 *
 * Each beacon fires one row. No PII is stored: the visitor hash is a salted
 * SHA-256 of IP + user-agent that rotates daily, and the session token lives
 * in the browser's sessionStorage (not a cookie). The table is pruned after
 * the rollup window configured in `config/analytics.php`.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('visitor_events', function (Blueprint $table) {
            $table->id();

            // Salted SHA-256 of IP + UA; rotated daily so visitors cannot be
            // correlated across days. 64 hex characters.
            $table->string('visitor_hash', 64)->index();

            // Random token generated client-side per browser session.
            $table->string('session_token', 64)->index();

            // The path portion of the URL (no query string, no host).
            $table->string('path', 512);

            // Where the visitor came from.
            $table->string('referrer', 512)->nullable();
            $table->string('source', 16)->default('direct');

            // UTM campaign parameters, when present.
            $table->string('utm_source', 255)->nullable();
            $table->string('utm_medium', 255)->nullable();
            $table->string('utm_campaign', 255)->nullable();

            // Parsed once at write time, mirroring the UserSession pattern.
            $table->string('device_type', 16)->default('unknown');
            $table->string('browser', 64)->nullable();
            $table->string('os', 64)->nullable();
            $table->string('country_code', 2)->nullable();

            // When the page view happened. Not a created_at — events are immutable.
            $table->timestamp('timestamp')->index();

            // Bounce-rate queries need to count events per session within a window.
            $table->index(['session_token', 'timestamp']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visitor_events');
    }
};
