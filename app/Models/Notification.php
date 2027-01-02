<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    /**
     * Alerts that NotificationService keeps for as long as the problem lasts
     */
    public const ONGOING_TYPES = ['expiring', 'out_of_stock', 'low_stock', 'purchase_approval'];

    protected $fillable = [
        'user_id',
        'type',
        'product_id', // id in the medicines table
        'batch_stock_id',
        'purchase_id',
        'title',
        'message',
        'is_read',
        'read_at',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function medicine()
    {
        return $this->belongsTo(Medicine::class, 'product_id');
    }

    public function batchStock()
    {
        return $this->belongsTo(BatchStock::class);
    }

    public function purchase()
    {
        return $this->belongsTo(Purchase::class);
    }

    // Scopes
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeRead($query)
    {
        return $query->where('is_read', true);
    }

    /**
     * Leaves out the alerts that were dismissed (see dismiss)
     */
    public function scopeVisible($query)
    {
        return $query->where(fn ($query) => $query->where('is_read', false)->orWhereNotNull('read_at'));
    }

    // Methods
    public function markAsRead()
    {
        $this->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
    }

    /**
     * Delete for the user. An alert whose problem still lasts is hidden instead (read, with no
     * read time), because the next check would bring a deleted one back. It goes once the problem is solved.
     */
    public function dismiss()
    {
        if (in_array($this->type, self::ONGOING_TYPES)) {
            $this->update(['is_read' => true, 'read_at' => null]);
        } else {
            $this->delete();
        }
    }

    /**
     * The page where this user can deal with the notification
     */
    public function urlFor(User $user): string
    {
        $stockPage = fn ($report) => route($user->can('reports_inventory') ? $report : 'backend.admin.medicines.index');

        return match ($this->type) {
            'purchase_approval' => route('backend.admin.batch-stocks.approvals.index'),
            'batch_approval_completed', 'expiring' => $stockPage('backend.admin.batch-stock.report'),
            'low_stock', 'out_of_stock' => $stockPage('backend.admin.inventory.report'),
            'appointment' => route('backend.admin.appointments.index'),
            'contact_message' => route('backend.admin.appointments.index', ['tab' => 'questions']),
            default => route('backend.admin.notifications.list'),
        };
    }
}
