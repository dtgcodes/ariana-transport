<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class AutoRecoveryJob extends Model {
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'recovery_number','customer_id','vehicle_make','vehicle_model','vehicle_year','vehicle_color',
        'plate_number','vin','vehicle_vin_extra','tow_type','police_case_number','incident_state',
        'recovery_location','incident_city','incident_county','pickup_date',
        'destination','dest_city','dest_county','dest_state','yard_id',
        'lien_sale_date','storage_rate','storage_days','storage_charges',
        'driver_id','recovery_truck_id','charges','status','notes',
    ];

    protected $casts = ['lien_sale_date'=>'date','pickup_date'=>'date'];
    public function customer(){ return $this->belongsTo(Customer::class); }
    public function driver(){ return $this->belongsTo(Driver::class); }
    public function yard(){ return $this->belongsTo(Yard::class); }
    public function recoveryTruck(){ return $this->belongsTo(FleetVehicle::class,'recovery_truck_id'); }
    public function invoice(){ return $this->morphOne(Invoice::class,'job'); }
    public function documents(){ return $this->morphMany(Document::class,'documentable'); }
    public static function generateRecoveryNumber(): string {
        $year=date('Y'); $count=static::withTrashed()->whereYear('created_at',$year)->count()+1;
        return 'REC-'.$year.'-'.str_pad($count,4,'0',STR_PAD_LEFT);
    }
    public function photos()
    {
        return $this->morphMany(\App\Models\JobPhoto::class, 'photoable');
    }
}