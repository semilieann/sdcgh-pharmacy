<?php

namespace App\Services;

use App\Models\MessengerConversation;
use App\Models\MessengerMessage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MessengerService
{
    private string $pageAccessToken;
    private string $pageId;
    private const API_VERSION = 'v18.0';
    private const BASE_URL = 'https://graph.instagram.com';

    public function __construct()
    {
        $this->pageAccessToken = config('services.messenger.page_access_token', '');
        $this->pageId = config('services.messenger.page_id', '');
    }

    /**
     * Handle incoming message from Meta webhook
     */
    public function handleIncomingMessage(array $data): void
    {
        try {
            $senderId = $data['sender']['id'] ?? null;
            $message = $data['message']['text'] ?? '';
            $messageId = $data['message']['mid'] ?? null;

            if (!$senderId || !$messageId) {
                Log::warning('Invalid messenger payload', $data);
                return;
            }

            // Find or create conversation
            $conversation = MessengerConversation::firstOrCreate(
                ['facebook_user_id' => $senderId],
                [
                    'facebook_page_id' => $this->pageId,
                    'status' => 'active',
                ]
            );

            // Store message
            $message = MessengerMessage::create([
                'messenger_conversation_id' => $conversation->id,
                'facebook_message_id' => $messageId,
                'sender_type' => 'user',
                'sender_id' => $senderId,
                'message' => $message,
                'status' => 'delivered',
                'received_at' => now(),
            ]);

            // Update conversation
            $conversation->update([
                'last_message_at' => now(),
            ]);

            Log::info('Message stored', ['conversation_id' => $conversation->id, 'message_id' => $message->id]);
        } catch (\Exception $e) {
            Log::error('Error handling incoming message', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Send message via Meta API
     */
    public function sendMessage(int $conversationId, string $text): bool
    {
        try {
            $conversation = MessengerConversation::findOrFail($conversationId);

            $response = Http::post(
                self::BASE_URL . '/' . self::API_VERSION . '/' . $this->pageId . '/messages',
                [
                    'recipient' => [
                        'id' => $conversation->facebook_user_id,
                    ],
                    'message' => [
                        'text' => $text,
                    ],
                    'access_token' => $this->pageAccessToken,
                ]
            );

            if ($response->successful()) {
                $messageId = $response->json('message_id');

                // Store sent message
                MessengerMessage::create([
                    'messenger_conversation_id' => $conversationId,
                    'facebook_message_id' => $messageId,
                    'sender_type' => 'admin',
                    'message' => $text,
                    'status' => 'sent',
                ]);

                Log::info('Message sent via Meta API', ['conversation_id' => $conversationId, 'message_id' => $messageId]);
                return true;
            }

            Log::error('Failed to send message via Meta API', ['response' => $response->json()]);
            return false;
        } catch (\Exception $e) {
            Log::error('Error sending message', ['error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * Get conversation with messages
     */
    public function getConversation(int $conversationId)
    {
        return MessengerConversation::with(['messages' => function ($query) {
            $query->latest()->limit(50);
        }])->findOrFail($conversationId);
    }

    /**
     * Get all conversations
     */
    public function getConversations(string $status = 'active')
    {
        return MessengerConversation::where('status', $status)
            ->latest('last_message_at')
            ->paginate(20);
    }

    /**
     * Verify webhook token (for Meta verification)
     */
    public function verifyWebhookToken(string $token): bool
    {
        $verifyToken = config('services.messenger.verify_token', '');
        return hash_equals($verifyToken, $token);
    }

    /**
     * Get user info from Meta
     */
    public function getUserInfo(string $userId): array
    {
        try {
            $response = Http::get(
                self::BASE_URL . '/' . self::API_VERSION . '/' . $userId,
                [
                    'fields' => 'name,email,picture',
                    'access_token' => $this->pageAccessToken,
                ]
            );

            return $response->successful() ? $response->json() : [];
        } catch (\Exception $e) {
            Log::error('Error fetching user info', ['error' => $e->getMessage()]);
            return [];
        }
    }
}
