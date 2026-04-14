<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prescriber extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'license_number',
        'specialization',
        'phone',
        'email',
        'clinic_name',
        'address',
        'image',
        'biography',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    /**
     * Get all prescriptions from this prescriber
     */
    public function prescriptions()
    {
        return $this->hasMany(Prescription::class);
    }

    /**
     * Scope to get active prescribers
     */
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }
}
