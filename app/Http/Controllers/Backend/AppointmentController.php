<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Mail\ContactMessageReply;
use App\Models\Appointment;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;

class AppointmentController extends Controller
{
    /**
     * List appointment requests or website questions, newest first.
     */
    public function index(Request $request)
    {
        abort_if(!auth()->user()->can('appointment_view'), 403);

        // The deploy may not have run the newest migration yet: bookings must stay visible without it
        $canSaveMessages = Schema::hasTable('contact_messages');
        $tab = $canSaveMessages && $request->query('tab') === 'questions' ? 'questions' : 'appointments';

        $query = $tab === 'questions' ? ContactMessage::query() : Appointment::with('prescriber');
        $requests = $query->latest()->orderByDesc('id')->paginate(20)->withQueryString();

        return view('backend.appointments.index', [
            'tab' => $tab,
            'requests' => $requests,
            'appointmentCount' => Appointment::count(),
            'questionCount' => $canSaveMessages ? ContactMessage::count() : null,
            'canReply' => $tab === 'questions' && Schema::hasColumn('contact_messages', 'reply'),
        ]);
    }

    /**
     * Email an answer to the person who sent the message, and keep it with the message
     */
    public function reply(Request $request, ContactMessage $message)
    {
        abort_if(!auth()->user()->can('appointment_view'), 403);
        abort_if(!$message->email || $message->replied_at, 422, 'This message cannot be answered by email.');

        $key = "reply_{$message->id}";
        $validated = $request->validate([$key => 'required|string|max:5000'], [], [$key => 'reply']);

        try {
            // These only write the email to a file, so the customer would never get it
            if (app()->isProduction() && in_array(config('mail.default'), ['log', 'array'])) {
                throw new \RuntimeException('no mail server is set');
            }
            Mail::to($message->email, $message->name)->send(new ContactMessageReply($message, $validated[$key]));
        } catch (\Throwable $e) {
            Log::error('Message reply not sent: ' . class_basename($e) . ' ' . $e->getCode());

            return back()->withInput()->withErrors([
                $key => 'The email could not be sent. Please try again, or answer from your own email.',
            ]);
        }

        $message->update([
            'reply' => $validated[$key],
            'replied_at' => now(),
            'replied_by' => auth()->id(),
        ]);

        return back()->with('success', 'Reply sent to ' . $message->email . '.');
    }
}
