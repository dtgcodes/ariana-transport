<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class VehicleTransportJob extends Model {
    use HasFactory, SoftDeletes;
    protected $fillable = ['job_number','customer_id','vehicle_make','vehicle_model','vehicle_year','vehicle_color','vin','vehicle_vin_extra','registration_number',
        'pickup_location','pickup_city','pickup_county','pickup_state',
        'delivery_location','delivery_city','delivery_county','delivery_state',
        'driver_id','fleet_vehicle_id','charges','damage_notes_before','damage_notes_after','status','notes'];
    public function customer(){ return $this->belongsTo(Customer::class); }
    public function driver(){ return $this->belongsTo(Driver::class); }
    public function fleetVehicle(){ return $this->belongsTo(FleetVehicle::class,'fleet_vehicle_id'); }
    public function invoice(){ return $this->morphOne(Invoice::class,'job'); }
    public function documents(){ return $this->morphMany(Document::class,'documentable'); }
    public static function generateJobNumber(): string {
        $year=date('Y'); $count=static::withTrashed()->whereYear('created_at',$year)->count()+1;
        return 'VT-'.$year.'-'.str_pad($count,4,'0',STR_PAD_LEFT);
    }
    public function photos()
    {
        return $this->morphMany(\App\Models\JobPhoto::class, 'photoable');
    }
}