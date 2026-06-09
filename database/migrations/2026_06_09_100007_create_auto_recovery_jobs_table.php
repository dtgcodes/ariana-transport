<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('auto_recovery_jobs', function (Blueprint $table) {
            $table->id();
            $table->string('recovery_number')->unique();
            $table->foreignId('customer_id')->constrained('customers')->restrictOnDelete();
            $table->string('vehicle_make')->nullable();
            $table->string('vehicle_model')->nullable();
            $table->string('vehicle_year')->nullable();
            $table->string('plate_number')->nullable();
            $table->string('recovery_location')->nullable();
            $table->string('destination')->nullable();
            $table->foreignId('driver_id')->nullable()->constrained('drivers')->nullOnDelete();
            $table->foreignId('recovery_truck_id')->nullable()->constrained('fleet_vehicles')->nullOnDelete();
            $table->decimal('charges', 10, 2)->default(0);
            $table->enum('status', ['open', 'assigned', 'in_progress', 'completed'])->default('open');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index('status');
            $table->index('customer_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('auto_recovery_jobs');
    }
};
