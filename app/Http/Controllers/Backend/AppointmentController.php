<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Appointment;

class AppointmentController extends Controller
{
    /**
     * List appointment requests, newest first.
     */
    public function index()
    {
        abort_if(!auth()->user()->can('appointment_view'), 403);

        $appointments = Appointment::with('prescriber')->latest()->orderByDesc('id')->paginate(20);

        return view('backend.appointments.index', compact('appointments'));
    }
}
