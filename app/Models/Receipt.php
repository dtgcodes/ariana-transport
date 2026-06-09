<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Receipt extends Model {
    use HasFactory;
    protected $fillable = ['receipt_number','payment_id','customer_id','amount','receipt_date','payment_method','reference_number','notes'];
    protected $casts = ['receipt_date'=>'date'];
    public function payment(){ return $this->belongsTo(Payment::class); }
    public function customer(){ return $this->belongsTo(Customer::class); }
    public static function generateReceiptNumber(): string {
        $year=date('Y'); $count=static::whereYear('created_at',$year)->count()+1;
        return 'RCT-'.$year.'-'.str_pad($count,4,'0',STR_PAD_LEFT);
    }
}