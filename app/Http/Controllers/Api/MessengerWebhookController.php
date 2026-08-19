<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MessengerConversation;
use App\Models\MessengerMessage;
use App\Services\MessengerService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class MessengerWebhookController extends Controller
{
    private MessengerService $messengerService;

    public function __construct(MessengerService $messengerService)
    {
        $this->messengerService = $messengerService;
    }

    /**
     * Handle Meta webhook verification
     */
    public function verify(Request $request): JsonResponse
    {
        $mode = $request->query('hub_mode');
        $token = $request->query('hub_verify_token');
        $challenge = $request->query('hub_challenge');

        if ($mode === 'subscribe' && $this->messengerService->verifyWebhookToken($token)) {
            return response()->json($challenge);
        }

        return response()->json(['error' => 'Invalid token'], 403);
    }

    /**
     * Handle incoming messages from Meta webhook
     */
    public function handle(Request $request): JsonResponse
    {
        $body = $request->all();

        if ($body['object'] !== 'page') {
            return response()->json(['error' => 'Invalid object type'], 400);
        }

        foreach ($body['entry'] ?? [] as $entry) {
            foreach ($entry['messaging'] ?? [] as $messaging) {
                if (isset($messaging['message']) && !isset($messaging['message']['is_echo'])) {
                    $this->messengerService->handleIncomingMessage($messaging);
                }
            }
        }

        return response()->json(['status' => 'ok']);
    }

    /**
     * Send message to user
     */
    public function sendMessage(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'conversation_id' => 'required|exists:messenger_conversations,id',
            'message' => 'required|string|max:4096',
        ]);

        $success = $this->messengerService->sendMessage(
            $validated['conversation_id'],
            $validated['message']
        );

        return response()->json([
            'success' => $success,
            'message' => $success ? 'Message sent' : 'Failed to send message',
        ]);
    }

    /**
     * Get conversation with messages
     */
    public function getConversation(int $conversationId): JsonResponse
    {
        $conversation = $this->messengerService->getConversation($conversationId);

        return response()->json([
            'conversation' => $conversation,
            'messages' => $conversation->messages()->latest()->get(),
        ]);
    }

    /**
     * Get all conversations
     */
    public function getConversations(Request $request): JsonResponse
    {
        $status = $request->query('status', 'active');
        $conversations = $this->messengerService->getConversations($status);

        return response()->json($conversations);
    }

    /**
     * Mark conversation as read
     */
    public function markAsRead(int $conversationId): JsonResponse
    {
        $conversation = MessengerConversation::findOrFail($conversationId);
        $conversation->markAsRead();

        return response()->json(['success' => true]);
    }

    /**
     * Close conversation
     */
    public function closeConversation(int $conversationId): JsonResponse
    {
        $conversation = MessengerConversation::findOrFail($conversationId);
        $conversation->update(['status' => 'closed']);

        return response()->json(['success' => true]);
    }
}
