<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Driver extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'driver_name', 'mobile', 'address', 'state',
        'license_number', 'license_expiry', 'cdl_class',
        'medical_cert_expiry', 'twic_card_number', 'twic_expiry',
        'dot_id', 'status',
    ];

    protected $casts = [
        'license_expiry'      => 'date',
        'medical_cert_expiry' => 'date',
        'twic_expiry'         => 'date',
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
        return $this->hasMany(VehicleTransportJob::class, 'driver_id');
    }

    public function recoveryJobs()
    {
        return $this->hasMany(AutoRecoveryJob::class);
    }

    public function documents()
    {
        return $this->morphMany(Document::class, 'documentable');
    }

    public function isLicenseExpiringSoon(): bool
    {
        return $this->license_expiry && $this->license_expiry->diffInDays(now()) <= 30 && $this->license_expiry->isFuture();
    }

    public function isMedicalCertExpiringSoon(): bool
    {
        return $this->medical_cert_expiry && $this->medical_cert_expiry->diffInDays(now()) <= 30 && $this->medical_cert_expiry->isFuture();
    }

    public function isTwicExpiringSoon(): bool
    {
        return $this->twic_expiry && $this->twic_expiry->diffInDays(now()) <= 30 && $this->twic_expiry->isFuture();
    }
}
