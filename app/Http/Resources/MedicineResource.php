<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class MedicineResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        // Get batch_number from first batchStock if available
        $batchNumber = 'N/A';
        $expireDate = null;
        
        if ($this->batchStocks && $this->batchStocks->count() > 0) {
            $batchNumber = $this->batchStocks->first()->batch_number;
            $expireDate = $this->batchStocks->first()->expire_date ? $this->batchStocks->first()->expire_date->format('M d, Y') : null;
        }
        
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'image' => $this->image,
            'image_url' => uploadUrl($this->image),
            'sku' => $this->sku,
            'batch_number' => $batchNumber,
            'price' => $this->price,
            'purchase_price' => $this->purchase_price,
            'discounted_price' => $this->discounted_price,
            'quantity' => $this->quantity,
            'expire_date' => $expireDate,
            'status' => $this->status,
            'requires_prescription' => $this->requires_prescription,
            'supplier_name' => $this->brand?->supplier_name,
            'category_name' => $this->category?->name,
            'unit_name' => $this->unit?->short_name,
            'created_at' => $this->created_at,
        ];
    }
}
