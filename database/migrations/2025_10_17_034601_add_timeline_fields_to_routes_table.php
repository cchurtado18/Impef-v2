<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('routes', function (Blueprint $table) {
            $table->datetime('collection_start_at')->nullable()->after('route_end_date');
            $table->datetime('cutoff_at')->nullable()->after('collection_start_at');
            $table->datetime('departure_at')->nullable()->after('cutoff_at');
            $table->datetime('arrival_at')->nullable()->after('departure_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('routes', function (Blueprint $table) {
            $table->dropColumn(['collection_start_at', 'cutoff_at', 'departure_at', 'arrival_at']);
        });
    }
};