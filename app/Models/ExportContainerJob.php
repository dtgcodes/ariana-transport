<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExportContainerJob extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'job_number', 'booking_number', 'customer_id', 'container_number', 'seal_number',
        'container_size', 'pickup_location', 'delivery_location', 'port',
        'port_of_loading', 'port_of_discharge', 'shipper_name', 'consignee_name',
        'commodity', 'weight_lbs', 'steamship_line', 'voyage_number', 'chassis_number',
        'cut_off_date', 'last_free_day', 'hazmat', 'hazmat_class', 'aes_itn',
        'driver_id', 'vehicle_id', 'charges', 'status', 'notes',
    ];

    protected $casts = [
        'cut_off_date' => 'date',
        'last_free_day' => 'date',
        'hazmat' => 'boolean',
    ];

    public function customer() { return $this->belongsTo(Customer::class); }
    public function driver() { return $this->belongsTo(Driver::class); }
    public function vehicle() { return $this->belongsTo(FleetVehicle::class, 'vehicle_id'); }
    public function invoice() { return $this->morphOne(Invoice::class, 'job'); }
    public function documents() { return $this->morphMany(Document::class, 'documentable'); }

    public static function generateJobNumber(): string
    {
        $year = date('Y');
        $count = static::withTrashed()->whereYear('created_at', $year)->count() + 1;
        return 'EXP-' . $year . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }
    public function photos()
    {
        return $this->morphMany(\App\Models\JobPhoto::class, 'photoable');
    }
}
