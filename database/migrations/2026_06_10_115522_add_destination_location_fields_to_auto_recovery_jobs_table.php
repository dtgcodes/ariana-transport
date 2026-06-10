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
        Schema::table('auto_recovery_jobs', function (Blueprint $table) {
            $table->string('dest_city')->nullable()->after('destination');
            $table->string('dest_county')->nullable()->after('dest_city');
            $table->string('dest_state', 2)->nullable()->after('dest_county');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('auto_recovery_jobs', function (Blueprint $table) {
            $table->dropColumn(['dest_city','dest_county','dest_state']);
        });
    }
};
