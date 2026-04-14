<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'phone', 'address', 'is_senior_citizen', 'customer_type'];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Get all prescriptions for this customer
     */
    public function prescriptions()
    {
        return $this->hasMany(Prescription::class);
    }

    /**
     * Get active prescriptions for this customer
     */
    public function activePrescriptions()
    {
        return $this->prescriptions()->active();
    }
}
