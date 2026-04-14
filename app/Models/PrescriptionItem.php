<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrescriptionItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'prescription_id',
        'medicine_id',
        'dosage',
        'frequency',
        'quantity',
        'quantity_dispensed',
        'instructions',
    ];

    /**
     * Get the prescription this item belongs to
     */
    public function prescription()
    {
        return $this->belongsTo(Prescription::class);
    }

    /**
     * Get the medicine in this prescription item
     */
    public function medicine()
    {
        return $this->belongsTo(Medicine::class, 'medicine_id');
    }

    /**
     * Check if item has been fully dispensed
     */
    public function isFullyDispensed()
    {
        return $this->quantity_dispensed >= $this->quantity;
    }

    /**
     * Get remaining quantity to be dispensed
     */
    public function getRemainingQuantity()
    {
        return $this->quantity - $this->quantity_dispensed;
    }
}
