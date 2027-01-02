<?php

namespace App\Services;

use App\Models\Medicine;
use App\Models\Prescriber;
use App\Models\Service;

/**
 * Builds the up-to-date hospital and medicine facts the website chat assistant may use.
 */
class ChatFactsService
{
    private const MAX_MEDICINES = 300;

    public static function build(): string
    {
        $lines = [
            'Hours: ' . readConfig('working_hour'),
            'Address: ' . readConfig('contact_address'),
            'Phone: ' . readConfig('contact_phone'),
        ];

        $services = Service::where('is_active', true)->orderBy('order')->pluck('name');
        if ($services->isNotEmpty()) {
            $lines[] = 'Services listed on the website: ' . $services->implode(', ');
        }

        $doctors = Prescriber::active()->orderBy('name')->get()
            ->map(fn ($doctor) => $doctor->name . ($doctor->specialization ? " ({$doctor->specialization})" : ''));
        if ($doctors->isNotEmpty()) {
            $lines[] = 'Doctors who can be chosen when booking: ' . $doctors->implode(', ');
        }

        $medicines = Medicine::query()->active()
            ->with(['batchStocks', 'unit'])
            ->orderBy('name')
            ->limit(self::MAX_MEDICINES + 1)
            ->get();

        $lines[] = 'Medicines (name | stock | price for one unit):';
        foreach ($medicines->take(self::MAX_MEDICINES) as $medicine) {
            $lines[] = '- ' . self::describe($medicine);
        }

        $lines[] = $medicines->count() > self::MAX_MEDICINES
            ? 'This medicine list is incomplete. For a medicine that is not listed, refer the visitor to the pharmacy.'
            : 'This is the full medicine list.';

        return implode("\n", $lines);
    }

    private static function describe(Medicine $medicine): string
    {
        $name = $medicine->name;
        if ($medicine->generic_name && strcasecmp($medicine->generic_name, $name) !== 0) {
            $name .= " ({$medicine->generic_name})";
        }

        $stock = self::sellableStock($medicine);
        $unit = $medicine->unit->short_name ?? $medicine->unit->title ?? '';
        $price = $medicine->discounted_price > 0
            ? 'PHP ' . number_format($medicine->discounted_price, 2)
            : 'price not set, ask the pharmacy';

        $line = $name
            . ' | ' . ($stock > 0 ? trim("{$stock} {$unit}") . ' in stock' : 'out of stock')
            . ' | ' . $price;

        return $medicine->requires_prescription ? $line . ' | prescription required' : $line;
    }

    /**
     * Stock that has not expired, never more than the medicine's own total.
     */
    private static function sellableStock(Medicine $medicine): int
    {
        $today = now()->toDateString();

        if ($medicine->batchStocks->isEmpty()) {
            $expired = $medicine->expire_date && substr((string) $medicine->expire_date, 0, 10) < $today;
            return $expired ? 0 : max(0, (int) $medicine->quantity);
        }

        $unexpired = $medicine->batchStocks
            ->filter(fn ($batch) => !$batch->expire_date || $batch->expire_date->toDateString() >= $today)
            ->sum('quantity');

        return max(0, min((int) $medicine->quantity, (int) $unexpired));
    }
}
