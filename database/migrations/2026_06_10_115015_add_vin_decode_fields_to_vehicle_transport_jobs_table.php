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
        Schema::table('vehicle_transport_jobs', function (Blueprint $table) {
            $table->string('vehicle_color')->nullable()->after('vehicle_year');
            $table->string('vehicle_vin_extra')->nullable()->after('vin');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vehicle_transport_jobs', function (Blueprint $table) {
            $table->dropColumn(['vehicle_color','vehicle_vin_extra']);
        });
    }
};
