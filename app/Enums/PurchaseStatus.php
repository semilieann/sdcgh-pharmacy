<?php

namespace App\Enums;

enum PurchaseStatus: int
{
    case PENDING = 0;
    case IN_PROGRESS = 1;
    case DELIVERED = 2;
    case PAID = 3;
    case RETURNED = 4;

    /**
     * Get a human-readable label for the status
     */
    public function label(): string
    {
        return match($this) {
            self::PENDING => 'Pending',
            self::IN_PROGRESS => 'In Progress',
            self::DELIVERED => 'Delivered & Paid',
            self::PAID => 'Delivered & Paid',
            self::RETURNED => 'Returned',
        };
    }

    /**
     * Get the badge color for UI display
     */
    public function badgeColor(): string
    {
        return match($this) {
            self::PENDING => 'warning',
            self::IN_PROGRESS => 'info',
            self::DELIVERED => 'success',
            self::PAID => 'success',
            self::RETURNED => 'danger',
        };
    }
}
