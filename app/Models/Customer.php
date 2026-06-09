<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'customer_code', 'customer_name', 'company_name', 'mobile',
        'email', 'address', 'city', 'state', 'zip_code',
        'ein_number', 'tax_exempt', 'tax_exempt_number',
        'payment_terms', 'credit_limit', 'notes', 'status',
    ];

    public function exportJobs()
    {
        return $this->hasMany(ExportContainerJob::class);
    }

    public function importJobs()
    {
        return $this->hasMany(ImportContainerJob::class);
    }

    public function vehicleTransportJobs()
    {
        return $this->hasMany(VehicleTransportJob::class);
    }

    public function autoRecoveryJobs()
    {
        return $this->hasMany(AutoRecoveryJob::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function documents()
    {
        return $this->morphMany(Document::class, 'documentable');
    }

    public function getTotalOutstandingAttribute()
    {
        return $this->payments()->whereIn('status', ['unpaid', 'partially_paid', 'overdue'])->sum('remaining_balance');
    }

    public static function generateCode(): string
    {
        $last = static::withTrashed()->latest('id')->first();
        $nextId = $last ? $last->id + 1 : 1;
        return 'CUST-' . str_pad($nextId, 4, '0', STR_PAD_LEFT);
    }
}
