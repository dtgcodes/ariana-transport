<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        // Customers
        Schema::table('customers', function (Blueprint $table) {
            $table->string('city')->nullable()->after('address');
            $table->string('state', 2)->nullable()->after('city');
            $table->string('zip_code', 10)->nullable()->after('state');
            $table->string('ein_number')->nullable()->after('zip_code');
            $table->boolean('tax_exempt')->default(false)->after('ein_number');
            $table->string('tax_exempt_number')->nullable()->after('tax_exempt');
            $table->enum('payment_terms',['due_on_receipt','net_15','net_30','net_45','net_60','net_90'])->default('net_30')->after('tax_exempt_number');
            $table->decimal('credit_limit',10,2)->default(0)->after('payment_terms');
        });

        // Drivers
        Schema::table('drivers', function (Blueprint $table) {
            $table->enum('cdl_class',['A','B','C'])->nullable()->after('license_expiry');
            $table->date('medical_cert_expiry')->nullable()->after('cdl_class');
            $table->string('twic_card_number')->nullable()->after('medical_cert_expiry');
            $table->date('twic_expiry')->nullable()->after('twic_card_number');
            $table->string('dot_id')->nullable()->after('twic_expiry');
            $table->string('state', 2)->nullable()->after('dot_id');
        });

        // Fleet Vehicles
        Schema::table('fleet_vehicles', function (Blueprint $table) {
            $table->string('vin')->nullable()->after('plate_number');
            $table->string('usdot_number')->nullable()->after('vin');
            $table->string('vehicle_type')->nullable()->after('usdot_number');
            $table->string('state_registered', 2)->nullable()->after('vehicle_type');
            $table->date('dot_inspection_expiry')->nullable()->after('registration_expiry');
            $table->date('ifta_sticker_expiry')->nullable()->after('dot_inspection_expiry');
            $table->decimal('gross_vehicle_weight',10,0)->nullable()->after('ifta_sticker_expiry');
        });

        // Export Container Jobs
        Schema::table('export_container_jobs', function (Blueprint $table) {
            $table->string('port_of_loading')->nullable()->after('port');
            $table->string('port_of_discharge')->nullable()->after('port_of_loading');
            $table->string('shipper_name')->nullable()->after('port_of_discharge');
            $table->string('consignee_name')->nullable()->after('shipper_name');
            $table->string('commodity')->nullable()->after('consignee_name');
            $table->decimal('weight_lbs',10,2)->nullable()->after('commodity');
            $table->string('steamship_line')->nullable()->after('weight_lbs');
            $table->string('voyage_number')->nullable()->after('steamship_line');
            $table->string('chassis_number')->nullable()->after('voyage_number');
            $table->date('cut_off_date')->nullable()->after('chassis_number');
            $table->date('last_free_day')->nullable()->after('cut_off_date');
            $table->boolean('hazmat')->default(false)->after('last_free_day');
            $table->string('hazmat_class')->nullable()->after('hazmat');
            $table->string('aes_itn')->nullable()->after('hazmat_class');
        });

        // Import Container Jobs
        Schema::table('import_container_jobs', function (Blueprint $table) {
            $table->string('port_of_entry')->nullable()->after('vessel_name');
            $table->string('terminal_name')->nullable()->after('port_of_entry');
            $table->string('steamship_line')->nullable()->after('terminal_name');
            $table->string('voyage_number')->nullable()->after('steamship_line');
            $table->string('chassis_number')->nullable()->after('voyage_number');
            $table->string('cbp_entry_number')->nullable()->after('chassis_number');
            $table->string('isf_number')->nullable()->after('cbp_entry_number');
            $table->string('shipper_name')->nullable()->after('isf_number');
            $table->string('consignee_name')->nullable()->after('shipper_name');
            $table->string('commodity')->nullable()->after('consignee_name');
            $table->decimal('weight_lbs',10,2)->nullable()->after('commodity');
            $table->boolean('hazmat')->default(false)->after('weight_lbs');
            $table->string('hazmat_class')->nullable()->after('hazmat');
            $table->date('last_free_day')->nullable()->after('empty_return_date');
            $table->date('per_diem_start_date')->nullable()->after('last_free_day');
            $table->integer('detention_days')->default(0)->after('per_diem_start_date');
            $table->decimal('detention_charges',10,2)->default(0)->after('detention_days');
            $table->integer('demurrage_days')->default(0)->after('detention_charges');
            $table->decimal('demurrage_charges',10,2)->default(0)->after('demurrage_days');
        });

        // Auto Recovery Jobs
        Schema::table('auto_recovery_jobs', function (Blueprint $table) {
            $table->string('vin')->nullable()->after('plate_number');
            $table->enum('tow_type',['consent_tow','police_ordered','ppi','accident','repo'])->nullable()->after('vin');
            $table->string('police_case_number')->nullable()->after('tow_type');
            $table->string('incident_state', 2)->nullable()->after('police_case_number');
            $table->date('lien_sale_date')->nullable()->after('incident_state');
            $table->decimal('storage_rate',8,2)->default(0)->after('lien_sale_date');
            $table->integer('storage_days')->default(0)->after('storage_rate');
            $table->decimal('storage_charges',10,2)->default(0)->after('storage_days');
        });

        // Invoices
        Schema::table('invoices', function (Blueprint $table) {
            $table->decimal('sales_tax_rate',5,2)->default(0)->after('discount');
            $table->decimal('fuel_surcharge',10,2)->default(0)->after('sales_tax_rate');
            $table->enum('payment_terms',['due_on_receipt','net_15','net_30','net_45','net_60','net_90'])->default('net_30')->after('notes');
            $table->string('po_number')->nullable()->after('payment_terms');
        });
    }

    public function down(): void {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn(['city','state','zip_code','ein_number','tax_exempt','tax_exempt_number','payment_terms','credit_limit']);
        });
        Schema::table('drivers', function (Blueprint $table) {
            $table->dropColumn(['cdl_class','medical_cert_expiry','twic_card_number','twic_expiry','dot_id','state']);
        });
        Schema::table('fleet_vehicles', function (Blueprint $table) {
            $table->dropColumn(['vin','usdot_number','vehicle_type','state_registered','dot_inspection_expiry','ifta_sticker_expiry','gross_vehicle_weight']);
        });
        Schema::table('export_container_jobs', function (Blueprint $table) {
            $table->dropColumn(['port_of_loading','port_of_discharge','shipper_name','consignee_name','commodity','weight_lbs','steamship_line','voyage_number','chassis_number','cut_off_date','last_free_day','hazmat','hazmat_class','aes_itn']);
        });
        Schema::table('import_container_jobs', function (Blueprint $table) {
            $table->dropColumn(['port_of_entry','terminal_name','steamship_line','voyage_number','chassis_number','cbp_entry_number','isf_number','shipper_name','consignee_name','commodity','weight_lbs','hazmat','hazmat_class','last_free_day','per_diem_start_date','detention_days','detention_charges','demurrage_days','demurrage_charges']);
        });
        Schema::table('auto_recovery_jobs', function (Blueprint $table) {
            $table->dropColumn(['vin','tow_type','police_case_number','incident_state','lien_sale_date','storage_rate','storage_days','storage_charges']);
        });
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn(['sales_tax_rate','fuel_surcharge','payment_terms','po_number']);
        });
    }
};
