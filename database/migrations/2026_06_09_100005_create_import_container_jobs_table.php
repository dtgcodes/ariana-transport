<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('import_container_jobs', function (Blueprint $table) {
            $table->id();
            $table->string('job_number')->unique();
            $table->string('bl_number')->nullable();
            $table->foreignId('customer_id')->constrained('customers')->restrictOnDelete();
            $table->string('container_number')->nullable();
            $table->string('vessel_name')->nullable();
            $table->date('arrival_date')->nullable();
            $table->date('delivery_date')->nullable();
            $table->date('empty_return_date')->nullable();
            $table->foreignId('driver_id')->nullable()->constrained('drivers')->nullOnDelete();
            $table->foreignId('vehicle_id')->nullable()->constrained('fleet_vehicles')->nullOnDelete();
            $table->decimal('charges', 10, 2)->default(0);
            $table->enum('status', ['pending', 'assigned', 'in_transit', 'delivered', 'closed'])->default('pending');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index('status');
            $table->index('customer_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('import_container_jobs');
    }
};
