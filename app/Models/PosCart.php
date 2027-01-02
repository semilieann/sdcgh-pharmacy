<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PosCart extends Model
{
    use HasFactory;

    protected $guarded = [];

    /**
     * Apply a senior citizen discount (RA 9994) for one unit, or clear it with 0.
     * The VAT is removed first, then the discount is taken from the net price.
     */
    public function applySeniorDiscount(float $percent): void
    {
        $this->item_discount_percent = $percent;
        $this->item_discount = $percent > 0
            ? round($this->netPrice() * $percent / 100, 2)
            : 0;
    }

    /** VAT taken off one unit: only senior citizen sales are VAT exempt */
    public function vatExemption(): float
    {
        return $this->item_discount_percent > 0
            ? round($this->medicine->discounted_price - $this->netPrice(), 2)
            : 0;
    }

    /** What the customer pays for one unit */
    public function unitPrice(): float
    {
        $price = $this->medicine->discounted_price;

        return $this->item_discount_percent > 0
            ? round($price - $this->vatExemption() - $this->item_discount, 2)
            : $price;
    }

    private function netPrice(): float
    {
        return round($this->medicine->discounted_price / 1.12, 2);
    }
    
    public function medicine()
    {
        return $this->belongsTo(Medicine::class, 'product_id');
    }

    public function product()
    {
        return $this->belongsTo(Medicine::class, 'product_id');
    }
}
