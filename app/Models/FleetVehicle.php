<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FleetVehicle extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'vehicle_number', 'plate_number', 'vin', 'usdot_number',
        'vehicle_type', 'state_registered', 'make', 'model', 'year',
        'insurance_expiry', 'registration_expiry', 'dot_inspection_expiry',
        'ifta_sticker_expiry', 'gross_vehicle_weight', 'status',
    ];

    protected $casts = [
        'insurance_expiry'      => 'date',
        'registration_expiry'   => 'date',
        'dot_inspection_expiry' => 'date',
        'ifta_sticker_expiry'   => 'date',
    ];

    public function maintenanceRecords()
    {
        return $this->hasMany(MaintenanceRecord::class, 'vehicle_id');
    }

    public function documents()
    {
        return $this->morphMany(Document::class, 'documentable');
    }

    public function isInsuranceExpiringSoon(): bool
    {
        return $this->insurance_expiry && $this->insurance_expiry->diffInDays(now()) <= 30 && $this->insurance_expiry->isFuture();
    }

    public function isRegistrationExpiringSoon(): bool
    {
        return $this->registration_expiry && $this->registration_expiry->diffInDays(now()) <= 30 && $this->registration_expiry->isFuture();
    }

    public function isDotInspectionExpiringSoon(): bool
    {
        return $this->dot_inspection_expiry && $this->dot_inspection_expiry->diffInDays(now()) <= 30 && $this->dot_inspection_expiry->isFuture();
    }

    public function isIftaExpiringSoon(): bool
    {
        return $this->ifta_sticker_expiry && $this->ifta_sticker_expiry->diffInDays(now()) <= 30 && $this->ifta_sticker_expiry->isFuture();
    }
    public function photos()
    {
        return $this->morphMany(\App\Models\JobPhoto::class, 'photoable');
    }
}
