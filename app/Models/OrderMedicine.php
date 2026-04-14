<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderMedicine extends Model
{
    use HasFactory;

    protected $table = 'order_medicines';
    protected $guarded = [];
    
    public function medicine()
    {
        return $this->belongsTo(Medicine::class, 'medicine_id');
    }

    public function product()
    {
        return $this->belongsTo(Medicine::class, 'medicine_id');
    }
    
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
    
    public function batchStock()
    {
        return $this->belongsTo(BatchStock::class);
    }
    
    protected $appends = ['discounted_price'];
    public function getDiscountedPriceAttribute()
    {
            return number_format(($this->total / $this->quantity), 2); 
    }
}
