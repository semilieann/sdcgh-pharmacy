<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\ChatFactsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatController extends Controller
{
    /**
     * Forward a visitor's chat message to n8n and return its reply.
     */
    public function send(Request $request)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $webhookUrl = config('services.n8n.chat_webhook_url');

        if (!$webhookUrl) {
            Log::warning('Chat message not sent: N8N_CHAT_WEBHOOK_URL is not set.');
            return response()->json(['sent' => false], 503);
        }

        try {
            $response = Http::timeout(25)->post($webhookUrl, [
                'message' => $validated['message'],
                // Same value for one visitor's whole chat, without exposing their session ID
                'conversationId' => hash('sha256', $request->session()->getId()),
                'page' => url()->previous(),
                // Current stock, prices and hospital details for the assistant to answer from
                'facts' => ChatFactsService::build(),
                'sentAt' => now()->toIso8601String(),
            ])->throw();
        } catch (\Throwable $e) {
            Log::error('Chat message to n8n failed: ' . class_basename($e) . ' ' . $e->getCode());
            return response()->json(['sent' => false], 502);
        }

        $reply = $response->json('reply');

        return response()->json([
            'sent' => true,
            'reply' => is_string($reply) ? $reply : null,
        ]);
    }

    /**
     * The same public facts as plain text, for the Messenger bot in n8n.
     */
    public function facts()
    {
        return response(ChatFactsService::build(), 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'X-Robots-Tag' => 'noindex',
        ]);
    }
}
