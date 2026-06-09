<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Payment extends Model {
    use HasFactory;
    protected $fillable = ['invoice_id','customer_id','total_amount','advance_payment','received_amount','remaining_balance','payment_date','payment_method','reference_number','status','notes'];
    protected $casts = ['payment_date'=>'date'];
    public function invoice(){ return $this->belongsTo(Invoice::class); }
    public function customer(){ return $this->belongsTo(Customer::class); }
    public function receipts(){ return $this->hasMany(Receipt::class); }
    protected static function boot() {
        parent::boot();
        static::saving(function($payment){
            $payment->remaining_balance = $payment->total_amount - $payment->received_amount;
            if($payment->remaining_balance <= 0) $payment->status='paid';
            elseif($payment->received_amount > 0) $payment->status='partially_paid';
        });
    }
}