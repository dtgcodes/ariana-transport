<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Yard extends Model
{
    protected $fillable = [
        'name', 'address', 'city', 'county', 'state', 'zip', 'phone',
        'daily_rate', 'status', 'notes',
    ];

    protected $casts = [
        'daily_rate' => 'decimal:2',
    ];

    public function recoveryJobs()
    {
        return $this->hasMany(AutoRecoveryJob::class);
    }

    public function fullAddress(): string
    {
        return collect([$this->address, $this->city, $this->county ? $this->county.' County' : null, $this->state, $this->zip])
            ->filter()
            ->implode(', ');
    }
}
