<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PosCart extends Model
{
    use HasFactory;

    protected $guarded = [];
    
    public function medicine()
    {
        return $this->belongsTo(Medicine::class, 'product_id');
    }

    public function product()
    {
        return $this->belongsTo(Medicine::class, 'product_id');
    }
}
