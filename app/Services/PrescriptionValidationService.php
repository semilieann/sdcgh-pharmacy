<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Prescription;
use App\Models\Product;
use Carbon\Carbon;

class PrescriptionValidationService
{
    /**
     * Check if a product requires prescription
     */
    public static function productRequiresPrescription(Product $product): bool
    {
        return $product->requires_prescription;
    }

    /**
     * Check if a customer needs prescription for a product
     */
    public static function customerNeedsPrescriptionForProduct(Customer $customer, Product $product): bool
    {
        // Retail customers don't need prescription for non-controlled products
        if ($customer->customer_type === 'retail' && !$product->requires_prescription) {
            return false;
        }

        // Inpatient and outpatient always need prescription for controlled products
        if (in_array($customer->customer_type, ['inpatient', 'outpatient']) && $product->requires_prescription) {
            return true;
        }

        // Retail customers need prescription for controlled products (antibiotics, etc.)
        if ($customer->customer_type === 'retail' && $product->requires_prescription) {
            return true;
        }

        return false;
    }

    /**
     * Get valid prescriptions for a customer
     */
    public static function getValidPrescriptionsForCustomer(Customer $customer)
    {
        return $customer->prescriptions()
            ->where('status', 'active')
            ->where('expiry_date', '>=', today())
            ->get();
    }

    /**
     * Check if customer has valid prescription for a product
     */
    public static function hasValidPrescriptionForProduct(Customer $customer, Product $product): bool
    {
        if (!self::customerNeedsPrescriptionForProduct($customer, $product)) {
            return true;
        }

        $prescription = $customer->prescriptions()
            ->active()
            ->whereHas('items', function ($query) use ($product) {
                $query->where('product_id', $product->id);
            })
            ->first();

        if (!$prescription) {
            return false;
        }

        // Check if prescription has refills remaining
        return $prescription->hasRefillsRemaining();
    }

    /**
     * Get prescription details for a customer and product
     */
    public static function getPrescriptionDetails(Customer $customer, Product $product)
    {
        if (!self::customerNeedsPrescriptionForProduct($customer, $product)) {
            return null;
        }

        return $customer->prescriptions()
            ->active()
            ->whereHas('items', function ($query) use ($product) {
                $query->where('product_id', $product->id);
            })
            ->with('items')
            ->first();
    }

    /**
     * Validate prescription before adding to cart
     */
    public static function validatePrescriptionForCart(Customer $customer, Product $product): array
    {
        if (!self::customerNeedsPrescriptionForProduct($customer, $product)) {
            return [
                'valid' => true,
                'message' => 'No prescription required',
            ];
        }

        $prescription = self::getPrescriptionDetails($customer, $product);

        if (!$prescription) {
            return [
                'valid' => false,
                'message' => 'No valid prescription found for this product in this customer\'s records',
            ];
        }

        if (!$prescription->hasRefillsRemaining()) {
            return [
                'valid' => false,
                'message' => 'No refills remaining for this prescription',
            ];
        }

        return [
            'valid' => true,
            'message' => 'Valid prescription found',
            'prescription' => $prescription,
            'remaining_refills' => $prescription->getRemainingRefills(),
        ];
    }

    /**
     * Mark prescription item as dispensed
     */
    public static function markAsdispensed(Prescription $prescription, $quantity)
    {
        if ($prescription->useRefill()) {
            return [
                'success' => true,
                'message' => 'Refill used successfully',
                'remaining_refills' => $prescription->getRemainingRefills(),
            ];
        }

        return [
            'success' => false,
            'message' => 'Failed to use refill',
        ];
    }
}
