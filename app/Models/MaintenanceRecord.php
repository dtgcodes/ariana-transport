<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class MaintenanceRecord extends Model {
    use HasFactory;
    protected $fillable = ['vehicle_id','maintenance_type','maintenance_date','odometer','cost','vendor','description','next_service_date'];
    protected $casts = ['maintenance_date'=>'date','next_service_date'=>'date'];
    public function vehicle(){ return $this->belongsTo(FleetVehicle::class,'vehicle_id'); }
}