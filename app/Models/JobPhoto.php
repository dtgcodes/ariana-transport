<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class JobPhoto extends Model
{
    protected $fillable = [
        'photoable_type', 'photoable_id', 'photo_type',
        'file_path', 'file_name', 'caption', 'uploaded_by',
    ];

    public function photoable()
    {
        return $this->morphTo();
    }

    public function uploader()
    {
        return $this->belongsTo(\App\Models\User::class, 'uploaded_by');
    }

    public function getUrlAttribute(): string
    {
        return Storage::disk('public')->url($this->file_path);
    }

    protected static function boot()
    {
        parent::boot();
        static::deleting(function ($photo) {
            Storage::disk('public')->delete($photo->file_path);
        });
    }
}
