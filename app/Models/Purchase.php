<?php

namespace App\Models;

use App\Enums\PurchaseStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Purchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'supplier_id',
        'user_id',
        'invoice_number',
        'sub_total',
        'tax',
        'discount_value',
        'discount_type',
        'shipping',
        'grand_total',
        'status',
        'date',
    ];
    protected $table = 'purchases';
    protected $casts = [
        'status' => PurchaseStatus::class,
    ];

    /**
     * Boot the model and set up event listeners
     */
    protected static function boot()
    {
        parent::boot();

        // When purchase is updated and status changes to DELIVERED, create pending batch stocks
        static::updating(function ($model) {
            // Check if status is changing to DELIVERED
            if ($model->isDirty('status') && $model->status === PurchaseStatus::DELIVERED) {
                // Dispatch the batch stock creation logic
                // This will be done in the controller after save, to ensure the purchase is saved first
            }
        });

        // After save, create pending batch stocks if status changed to DELIVERED
        static::updated(function ($model) {
            \Log::info('Purchase updated event fired for purchase #' . $model->id);
            \Log::info('Status changed: ' . $model->wasChanged('status') . ', New status: ' . $model->status->value);
            
            if ($model->wasChanged('status') && $model->status === PurchaseStatus::DELIVERED) {
                \Log::info('Purchase #' . $model->id . ' marked as DELIVERED - calling batch stock approval service');
                app('App\Services\BatchStockApprovalService')
                    ->createPendingBatchStocksFromPurchase($model);
            }
        });
    }

    public function items()
    {
        return $this->hasMany(PurchaseItem::class);
    }
    public function supplier(){
        return $this->belongsTo(Supplier::class);
    }

    /**
     * Generate a unique invoice number
     * Format: INV-YYYY-XXXXX (e.g., INV-2026-00001)
     */
    public static function generateInvoiceNumber()
    {
        $year = date('Y');
        $lastInvoice = self::where('invoice_number', 'like', "INV-{$year}-%")
            ->latest('id')
            ->first();

        if ($lastInvoice) {
            // Extract the trailing number
            $lastNumber = (int) substr($lastInvoice->invoice_number, -5);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return 'INV-' . $year . '-' . str_pad($newNumber, 5, '0', STR_PAD_LEFT);
    }

    /**
     * Generate a unique batch number with random 4-digit number
     * Format: BN-YYMMDD-NNNN (e.g., BN-260328-7845)
     */
    public static function generateBatchNumber()
    {
        $dateStr = date('ymd'); // YYMMDD format
        $randomNumber = mt_rand(1000, 9999); // Use mt_rand for better randomness
        $batchNumber = 'BN-' . $dateStr . '-' . str_pad($randomNumber, 4, '0', STR_PAD_LEFT);
        return $batchNumber;
    }
}
