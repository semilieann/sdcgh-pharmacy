<?php

namespace App\Services;

use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Sends website requests to the hospital's inbox: through the n8n email workflow
 * when its webhook is set, otherwise through Laravel mail.
 */
class StaffEmailService
{
    /**
     * @return bool whether the email was handed over for delivery
     */
    public static function send(Mailable $mailable): bool
    {
        try {
            $webhookUrl = config('services.n8n.email_webhook_url');

            if ($webhookUrl) {
                $envelope = $mailable->envelope();

                // The recipient is fixed in the workflow, so the webhook cannot be used to email others
                Http::timeout(15)->post($webhookUrl, [
                    'subject' => $envelope->subject,
                    'html' => $mailable->render(),
                    'replyTo' => $envelope->replyTo[0]->address ?? null,
                ])->throw();

                return true;
            }

            $recipient = readConfig('notify_email_address');

            if (!$recipient) {
                Log::warning('Staff email not sent: no notification email address is set.');
                return false;
            }

            Mail::to($recipient)->send($mailable);

            return true;
        } catch (\Throwable $e) {
            Log::error('Staff email failed: ' . class_basename($e) . ' ' . $e->getCode());
            return false;
        }
    }
}
