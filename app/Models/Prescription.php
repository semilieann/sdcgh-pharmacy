<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Prescription extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'prescriber_id',
        'prescription_number',
        'issue_date',
        'expiry_date',
        'total_refills',
        'refills_used',
        'diagnosis',
        'notes',
        'e_signature',
        'status',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'expiry_date' => 'date',
    ];

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        // Generate unique prescription number on creation
        static::creating(function ($model) {
            if (!$model->prescription_number) {
                $model->prescription_number = $model->generateUniquePrescriptionNumber();
            }
        });
    }

    /**
     * Generate a unique prescription number
     */
    public function generateUniquePrescriptionNumber()
    {
        // Next after the highest number of today, so a deleted prescription can't cause a repeat
        $prefix = 'RX-' . now()->format('Ymd') . '-';
        $last = static::where('prescription_number', 'like', $prefix . '%')->max('prescription_number');

        return $prefix . str_pad((int) substr($last ?? '', -5) + 1, 5, '0', STR_PAD_LEFT);
    }

    /**
     * Get the customer who has this prescription
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the prescriber who issued this prescription
     */
    public function prescriber()
    {
        return $this->belongsTo(Prescriber::class);
    }

    /**
     * Get all items in this prescription
     */
    public function items()
    {
        return $this->hasMany(PrescriptionItem::class);
    }

    /**
     * Check if prescription is still valid (not expired and has refills remaining)
     */
    public function isValid()
    {
        return $this->status === 'active' 
            && $this->expiry_date >= today()
            && $this->refills_used < $this->total_refills;
    }

    /**
     * Active, Completed or Expired. An active prescription counts as expired once its date has passed.
     */
    public function getStatusLabelAttribute(): string
    {
        return $this->status === 'active' && $this->expiry_date < today() ? 'Expired' : ucfirst($this->status);
    }

    /**
     * Check if prescription has refills remaining
     */
    public function hasRefillsRemaining()
    {
        return ($this->total_refills - $this->refills_used) > 0;
    }

    /**
     * Get remaining refills count
     */
    public function getRemainingRefills()
    {
        return $this->total_refills - $this->refills_used;
    }

    /**
     * Use one refill
     */
    public function useRefill()
    {
        if ($this->hasRefillsRemaining()) {
            $this->refills_used++;
            $this->save();
            return true;
        }
        return false;
    }

    /**
     * Scope to get active prescriptions
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active')
            ->where('expiry_date', '>=', today());
    }

    /**
     * Scope to get expired prescriptions
     */
    public function scopeExpired($query)
    {
        return $query->where('status', 'active')
            ->where('expiry_date', '<', today());
    }
}
