<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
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
        ]);
    }
}
