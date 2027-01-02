<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\BatchStock;
use App\Models\Medicine;
use App\Models\Order;
use App\Models\OrderMedicine;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Returns of two types: "customer" (items of a sale) and "supplier" (items of a purchase).
 * A return is kept on the sold or bought item itself, as return_quantity and return_reason.
 */
class ReturnsController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->query('type') === 'supplier' ? 'supplier' : 'customer';

        $returns = $this->items($type)
            ->where('return_quantity', '>', 0)
            ->latest('updated_at')
            ->get()
            ->map(fn ($item) => [
                'product' => $item->medicine->name ?? 'N/A',
                'party' => $this->party($item, $type),
                'reference' => '#' . ($type === 'customer' ? $item->order_id : $item->purchase_id),
                'quantity' => $item->return_quantity,
                'value' => round($item->return_quantity * $this->unitAmount($item, $type), 2),
                'reason' => Str::limit($item->return_reason ?? '-', 60),
                'date' => $item->updated_at?->format('M d, Y') ?? '-',
                'sort_date' => $item->updated_at?->timestamp ?? 0,
                'url' => route('backend.admin.returns.show', [$item->id, $type]),
            ]);

        return view('backend.returns.index', compact('type', 'returns'));
    }

    /**
     * Find the sale or purchase first, then choose what is returned
     */
    public function create(Request $request, string $type)
    {
        $search = trim((string) $request->query('search'));
        $record = $request->query('id') ? $this->record($type, $request->query('id')) : null;

        $records = $record ? collect() : $this->records($type)
            ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query
                ->where('invoice_number', 'like', "%{$search}%")
                ->orWhere('id', ltrim($search, '#'))
                ->orWhereHas($type === 'customer' ? 'customer' : 'supplier', fn ($query) => $query->where('name', 'like', "%{$search}%"))))
            ->latest('id')
            ->limit(15)
            ->get();

        return view('backend.returns.create', compact('type', 'search', 'record', 'records'));
    }

    public function store(Request $request, string $type, int $id)
    {
        $validated = $request->validate([
            'quantities' => 'required|array',
            'quantities.*' => 'nullable|integer|min:0',
            'reason' => 'required|string|max:500',
        ]);

        $quantities = array_filter(array_map('intval', $validated['quantities']));
        if (!$quantities) {
            throw ValidationException::withMessages(['quantities' => 'Enter how many of at least one product are returned.']);
        }

        DB::transaction(function () use ($type, $id, $quantities, $validated) {
            $items = $this->items($type)
                ->where($type === 'customer' ? 'order_id' : 'purchase_id', $id)
                ->whereIn('id', array_keys($quantities))
                ->lockForUpdate()
                ->get();
            abort_if($items->count() !== count($quantities), 404);

            foreach ($items as $item) {
                $quantity = $quantities[$item->id];
                $left = $item->quantity - $item->return_quantity;
                if ($quantity > $left) {
                    throw ValidationException::withMessages([
                        'quantities' => "Only {$left} of {$item->medicine?->name} can still be returned.",
                    ]);
                }

                $item->update([
                    'return_quantity' => $item->return_quantity + $quantity,
                    'return_reason' => collect([$item->return_reason, $validated['reason']])->filter()->unique()->implode('; '),
                ]);

                // Items sent back to the supplier leave the pharmacy. Items from customers are not put
                // back in stock, because they may not be fit to sell again.
                if ($type === 'supplier') {
                    $this->takeFromStock(Medicine::whereKey($item->medicine_id), $quantity);
                    $this->takeFromStock(BatchStock::where('medicine_id', $item->medicine_id)
                        ->where('batch_number', $item->batch_number), $quantity);
                }
            }
        });

        return redirect()->route('backend.admin.returns.index', array_filter(['type' => $type === 'supplier' ? $type : null]))
            ->with('success', 'Return saved.');
    }

    public function show($id, $type = 'customer')
    {
        $return = $this->items($type)->findOrFail($id);

        return view('backend.returns.show', [
            'return' => $return,
            'type' => $type,
            'party' => $this->party($return, $type),
            'value' => $return->return_quantity * $this->unitAmount($return, $type),
        ]);
    }

    private function items(string $type)
    {
        return $type === 'customer'
            ? OrderMedicine::with(['medicine', 'order.customer'])
            : PurchaseItem::with(['medicine', 'purchase.supplier']);
    }

    private function records(string $type)
    {
        return $type === 'customer' ? Order::with('customer') : Purchase::with('supplier');
    }

    private function record(string $type, $id)
    {
        return $this->records($type)
            ->with($type === 'customer' ? 'products.medicine' : 'items.medicine')
            ->findOrFail($id);
    }

    private function party($item, string $type): string
    {
        return ($type === 'customer' ? $item->order?->customer?->name : $item->purchase?->supplier?->name) ?? 'N/A';
    }

    /** What was paid for one piece */
    private function unitAmount($item, string $type): float
    {
        return $type === 'customer' ? $item->total / max(1, $item->quantity) : $item->purchase_price;
    }

    private function takeFromStock($query, int $quantity): void
    {
        $query->update(['quantity' => DB::raw("GREATEST(0, quantity - {$quantity})")]);
    }
}
