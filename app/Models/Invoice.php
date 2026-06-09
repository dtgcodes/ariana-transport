<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Invoice extends Model {
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'invoice_number','customer_id','job_type','job_id',
        'subtotal','tax','discount','sales_tax_rate','fuel_surcharge','total_amount',
        'invoice_date','due_date','status','notes','payment_terms','po_number',
    ];
    protected $casts = ['invoice_date'=>'date','due_date'=>'date'];
    public function customer(){ return $this->belongsTo(Customer::class); }
    public function payment(){ return $this->hasOne(Payment::class); }
    public static function generateInvoiceNumber(): string {
        $year=date('Y'); $count=static::withTrashed()->whereYear('created_at',$year)->count()+1;
        return 'INV-'.$year.'-'.str_pad($count,4,'0',STR_PAD_LEFT);
    }
}