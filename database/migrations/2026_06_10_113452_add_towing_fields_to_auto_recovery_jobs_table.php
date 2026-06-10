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
            $table->string('vehicle_color')->nullable()->after('vehicle_year');
            $table->string('vehicle_vin_extra')->nullable()->after('vin');
            $table->string('incident_city')->nullable()->after('recovery_location');
            $table->string('incident_county')->nullable()->after('incident_city');
            $table->date('pickup_date')->nullable()->after('incident_county');
            $table->foreignId('yard_id')->nullable()->after('destination')->constrained('yards')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('auto_recovery_jobs', function (Blueprint $table) {
            $table->dropConstrainedForeignId('yard_id');
            $table->dropColumn(['vehicle_color','vehicle_vin_extra','incident_city','incident_county','pickup_date']);
        });
    }
};
