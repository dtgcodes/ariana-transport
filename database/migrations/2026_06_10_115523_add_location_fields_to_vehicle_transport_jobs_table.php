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
            $table->string('pickup_city')->nullable()->after('pickup_location');
            $table->string('pickup_county')->nullable()->after('pickup_city');
            $table->string('pickup_state', 2)->nullable()->after('pickup_county');
            $table->string('delivery_city')->nullable()->after('delivery_location');
            $table->string('delivery_county')->nullable()->after('delivery_city');
            $table->string('delivery_state', 2)->nullable()->after('delivery_county');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vehicle_transport_jobs', function (Blueprint $table) {
            $table->dropColumn(['pickup_city','pickup_county','pickup_state','delivery_city','delivery_county','delivery_state']);
        });
    }
};
