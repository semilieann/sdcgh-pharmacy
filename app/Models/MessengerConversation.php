<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MessengerConversation extends Model
{
    protected $fillable = [
        'facebook_user_id',
        'facebook_page_id',
        'user_name',
        'user_avatar',
        'user_email',
        'user_phone',
        'status',
        'last_message_at',
    ];

    protected $casts = [
        'last_message_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get all messages for this conversation
     */
    public function messages(): HasMany
    {
        return $this->hasMany(MessengerMessage::class);
    }

    /**
     * Get the last message
     */
    public function lastMessage()
    {
        return $this->messages()->latest()->first();
    }

    /**
     * Get unread message count
     */
    public function unreadCount(): int
    {
        return $this->messages()
            ->where('sender_type', 'user')
            ->where('status', '!=', 'read')
            ->count();
    }

    /**
     * Mark all messages as read
     */
    public function markAsRead(): void
    {
        $this->messages()
            ->where('status', '!=', 'read')
            ->update(['status' => 'read']);
    }
}
