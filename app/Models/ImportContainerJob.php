<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class ImportContainerJob extends Model {
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'job_number','bl_number','customer_id','container_number','vessel_name',
        'port_of_entry','terminal_name','steamship_line','voyage_number','chassis_number',
        'cbp_entry_number','isf_number','shipper_name','consignee_name','commodity',
        'weight_lbs','hazmat','hazmat_class',
        'arrival_date','delivery_date','empty_return_date','last_free_day',
        'per_diem_start_date','detention_days','detention_charges',
        'demurrage_days','demurrage_charges',
        'driver_id','vehicle_id','charges','status','notes',
    ];
    protected $casts = [
        'arrival_date'=>'date','delivery_date'=>'date','empty_return_date'=>'date',
        'last_free_day'=>'date','per_diem_start_date'=>'date','hazmat'=>'boolean',
    ];
    public function customer(){ return $this->belongsTo(Customer::class); }
    public function driver(){ return $this->belongsTo(Driver::class); }
    public function vehicle(){ return $this->belongsTo(FleetVehicle::class,'vehicle_id'); }
    public function invoice(){ return $this->morphOne(Invoice::class,'job'); }
    public function documents(){ return $this->morphMany(Document::class,'documentable'); }
    public static function generateJobNumber(): string {
        $year=date('Y'); $count=static::withTrashed()->whereYear('created_at',$year)->count()+1;
        return 'IMP-'.$year.'-'.str_pad($count,4,'0',STR_PAD_LEFT);
    }
    public function photos()
    {
        return $this->morphMany(\App\Models\JobPhoto::class, 'photoable');
    }
}