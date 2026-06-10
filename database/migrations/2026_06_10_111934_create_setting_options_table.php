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
        Schema::create('setting_options', function (Blueprint $table) {
            $table->id();
            $table->string('category')->index(); // ports, steamship_lines, hazmat_classes, container_sizes, vehicle_types
            $table->string('value');              // stored value
            $table->string('label')->nullable();  // display label (falls back to value)
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('setting_options');
    }
};
