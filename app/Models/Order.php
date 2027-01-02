<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use function PHPSTORM_META\map;

class Order extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected $appends = ['total_item'];
    
    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        // Generate unique invoice number on creation
        static::creating(function ($model) {
            $model->invoice_number = $model->generateUniqueInvoiceNumber();
        });
    }

    /**
     * Generate a unique invoice number
     */
    public function generateUniqueInvoiceNumber()
    {
        $prefix = 'INV-'; // Invoice prefix
        $date = now()->format('Ymd'); // Current date YYYYMMDD
        
        // Get the count of invoices created today
        $todayCount = Order::whereDate('created_at', today())->count() + 1;
        
        // Pad the count to 5 digits (00001, 00002, etc.)
        $sequence = str_pad($todayCount, 5, '0', STR_PAD_LEFT);
        
        // Create invoice number: INV-20260326-00001
        $invoiceNumber = $prefix . $date . '-' . $sequence;
        
        // Ensure it's unique (in case of race conditions)
        while (Order::where('invoice_number', $invoiceNumber)->exists()) {
            $todayCount++;
            $sequence = str_pad($todayCount, 5, '0', STR_PAD_LEFT);
            $invoiceNumber = $prefix . $date . '-' . $sequence;
        }
        
        return $invoiceNumber;
    }

    public function products()
    {
        return $this->hasMany(OrderMedicine::class);
    }
    public function transactions()
    {
        return $this->hasMany(OrderTransaction::class);
    }
    public function customer(){
        return $this->belongsTo(Customer::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function getTotalItemAttribute()
    {
        return $this->products()->sum('quantity');
    }

    /** Price of all items before any discount */
    public function getRegularTotalAttribute(): float
    {
        return round($this->products->sum('sub_total') ?: $this->sub_total, 2);
    }

    /** Medicine, senior citizen (VAT exemption included) and order discounts together */
    public function getTotalDiscountAttribute(): float
    {
        return round($this->regular_total - $this->total, 2);
    }

    public function getReturnedTotalAttribute(): float
    {
        return round($this->products->sum(fn ($item) => $item->return_quantity * $item->total / max(1, $item->quantity)), 2);
    }

    /** paid holds the cash handed over, so the change is taken out here */
    public function getAmountPaidAttribute(): float
    {
        return min($this->paid, $this->total);
    }

    /** due is negative when change was given */
    public function getAmountDueAttribute(): float
    {
        return max($this->due, 0);
    }
}
