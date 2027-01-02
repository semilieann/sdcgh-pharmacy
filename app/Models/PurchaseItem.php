<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_id',
        'medicine_id',
        'purchase_price',
        'price',
        'discount_value',
        'discount_type',
        'quantity',
        'batch_number',
        'return_quantity',
        'return_reason',
        'expiry_date',
    ];
    protected $appends = ['name', 'stock'];
    public function purchase()
    {
        return $this->belongsTo(Purchase::class);
    }
    public function medicine()
    {
        return $this->belongsTo(Medicine::class, 'medicine_id');
    }

    // The dashboard and the return pages still ask for the medicine under this name
    public function product()
    {
        return $this->medicine();
    }

    // Accessor for Medicine Name
    public function getNameAttribute()
    {
        return $this->medicine ? $this->medicine->name : null;
    }

    // Accessor for Current Stock Quantity
    public function getStockAttribute()
    {
        return $this->medicine ? $this->medicine->quantity : null;
    }
}
