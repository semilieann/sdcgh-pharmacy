<?php

namespace App\Services;

use App\Enums\PurchaseStatus;
use App\Models\BatchStock;
use App\Models\Medicine;
use App\Models\Notification;
use App\Models\Purchase;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    public const LOW_STOCK_LIMIT = 10;

    /**
     * Run every check. One that fails is logged and does not stop the others.
     *
     * @return bool whether all of them worked
     */
    public static function runAllChecks(): bool
    {
        $results = array_map(self::safely(...), [
            self::checkExpiringMedicines(...),
            self::checkOutOfStockMedicines(...),
            self::checkLowStockMedicines(...),
            self::checkPendingPurchaseApprovals(...),
        ]);

        return !in_array(false, $results, true);
    }

    /**
     * Run the checks at most once every 10 minutes while staff use the admin pages,
     * so alerts still appear on a server where the scheduler is off
     */
    public static function runChecksIfDue(): void
    {
        if (Cache::add('notifications_checked', true, now()->addMinutes(10))) {
            self::runAllChecks();
        }
    }

    /**
     * Batches that expire within 30 days or have expired, while the medicine is still in stock.
     * A batch does not record what was sold from it, so the medicine's own stock decides.
     */
    public static function checkExpiringMedicines(): void
    {
        $alerts = BatchStock::active()
            ->inStock()
            ->where('expire_date', '<=', now()->addDays(30)->toDateString())
            ->whereHas('medicine', fn ($query) => $query->active()->where('quantity', '>', 0))
            ->with('medicine')
            ->get()
            ->mapWithKeys(function (BatchStock $batch) {
                $name = "{$batch->medicine->name} (batch {$batch->batch_number})";
                $date = $batch->expire_date->format('M d, Y');

                return [$batch->id => $batch->expire_date->lt(today())
                    ? ['title' => 'Expired', 'message' => "{$name} expired on {$date}. Please check the shelf."]
                    : ['title' => 'Expiring soon', 'message' => "{$name} expires on {$date}."]];
            });

        self::syncAlerts('expiring', 'batch_stock_id', 'product_view', $alerts);
    }

    public static function checkOutOfStockMedicines(): void
    {
        $alerts = Medicine::active()->where('quantity', '<=', 0)->get()
            ->mapWithKeys(fn (Medicine $medicine) => [$medicine->id => [
                'title' => 'Out of stock',
                'message' => "{$medicine->name} has no stock left.",
            ]]);

        self::syncAlerts('out_of_stock', 'product_id', 'product_view', $alerts);
    }

    public static function checkLowStockMedicines(): void
    {
        $alerts = Medicine::active()->where('quantity', '>', 0)->where('quantity', '<=', self::LOW_STOCK_LIMIT)->get()
            ->mapWithKeys(fn (Medicine $medicine) => [$medicine->id => [
                'title' => 'Low stock',
                'message' => "{$medicine->name} has only " . (float) $medicine->quantity . ' left.',
            ]]);

        self::syncAlerts('low_stock', 'product_id', 'product_view', $alerts);
    }

    /**
     * Delivered purchases with batches that an admin still has to approve
     */
    public static function checkPendingPurchaseApprovals(): void
    {
        $pending = BatchStock::where('approval_status', 0)->whereNotNull('purchase_id')
            ->selectRaw('purchase_id, count(*) as batches')
            ->groupBy('purchase_id')
            ->pluck('batches', 'purchase_id');

        $alerts = Purchase::whereIn('id', $pending->keys())
            ->where('status', PurchaseStatus::DELIVERED)
            ->with('supplier')
            ->get()
            ->mapWithKeys(fn (Purchase $purchase) => [$purchase->id => [
                'title' => 'Purchase needs approval',
                'message' => 'Purchase ' . ($purchase->invoice_number ?: "#{$purchase->id}")
                    . ($purchase->supplier ? " from {$purchase->supplier->name}" : '')
                    . " was delivered. Batches to approve: {$pending[$purchase->id]}.",
            ]]);

        self::syncAlerts('purchase_approval', 'purchase_id', 'batch_stock_approve', $alerts);
    }

    /**
     * Tell staff about something that happened once, such as a new appointment request.
     * A failure is logged, because the thing itself is already saved.
     */
    public static function notify(string $permission, array $notification, ?int $exceptUserId = null): void
    {
        self::safely(function () use ($permission, $notification, $exceptUserId) {
            foreach (self::staffWith($permission)->reject(fn ($id) => $id === $exceptUserId) as $userId) {
                Notification::create(['user_id' => $userId] + $notification);
            }
        });
    }

    /**
     * Run a notification step without letting its failure reach the caller.
     * Only the kind of error is logged: the full text can hold patient details.
     */
    public static function safely(callable $step): bool
    {
        try {
            $step();

            return true;
        } catch (\Throwable $e) {
            Log::error('Notification step failed: ' . class_basename($e) . ' ' . $e->getCode() . ' at ' . basename($e->getFile()) . ':' . $e->getLine());

            return false;
        }
    }

    /**
     * Make the saved alerts of one type match the problems that exist now: add the new ones,
     * remove the solved ones, and leave read or deleted ones alone while the problem lasts.
     *
     * @param  Collection  $alerts  title and message, keyed by the id stored in $key
     */
    private static function syncAlerts(string $type, string $key, string $permission, Collection $alerts): void
    {
        $staff = self::staffWith($permission);

        DB::transaction(function () use ($type, $key, $alerts, $staff) {
            $saved = [];

            foreach (Notification::where('type', $type)->orderBy('id')->get() as $notification) {
                $id = $notification->$key;
                $alert = $alerts->get($id);

                if (!$alert || !$staff->contains($notification->user_id) || isset($saved[$notification->user_id][$id])) {
                    $notification->delete();
                    continue;
                }

                $saved[$notification->user_id][$id] = true;
                $notification->fill($alert);

                // "Expiring soon" that became "Expired" is news again. A new stock count is not.
                if ($notification->isDirty('title')) {
                    $notification->fill(['is_read' => false, 'read_at' => null]);
                }
                $notification->save();
            }

            foreach ($staff as $userId) {
                foreach ($alerts as $id => $alert) {
                    if (!isset($saved[$userId][$id])) {
                        Notification::create(['user_id' => $userId, 'type' => $type, $key => $id] + $alert);
                    }
                }
            }
        });
    }

    /**
     * Ids of active staff whose role gives them this permission
     */
    private static function staffWith(string $permission): Collection
    {
        return User::where('is_suspended', false)
            ->where(fn ($query) => $query
                ->whereHas('roles.permissions', fn ($permissions) => $permissions->where('name', $permission))
                ->orWhereHas('permissions', fn ($permissions) => $permissions->where('name', $permission)))
            ->pluck('id');
    }
}
