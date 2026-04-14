<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BatchStock extends Model
{
    use HasFactory;

    protected $fillable = [
        'medicine_id',
        'batch_number',
        'quantity',
        'expire_date',
        'status',
        'approval_status',
        'approved_by',
        'approved_at',
        'purchase_id',
    ];

    protected $casts = [
        'expire_date' => 'date',
        'approved_at' => 'datetime',
    ];

    public function medicine()
    {
        return $this->belongsTo(Medicine::class, 'medicine_id');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function purchase()
    {
        return $this->belongsTo(Purchase::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public function scopeInStock($query)
    {
        return $query->where('quantity', '>', 0);
    }

    public function scopeExpired($query)
    {
        return $query->where('expire_date', '<', now()->toDateString())
                     ->where('expire_date', '!=', null);
    }

    public function scopeExpiringSoon($query)
    {
        return $query->whereBetween('expire_date', [
            now()->toDateString(),
            now()->addDays(30)->toDateString()
        ]);
    }

    public function isExpired()
    {
        return $this->expire_date && $this->expire_date < now()->toDateString();
    }

    public function isExpiringSoon()
    {
        return $this->expire_date && 
               $this->expire_date >= now()->toDateString() && 
               $this->expire_date <= now()->addDays(30)->toDateString();
    }
}
