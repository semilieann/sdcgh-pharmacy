<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\WebsiteContent;
use App\Models\Prescriber;
use App\Models\Service;
use App\Models\Appointment;
use App\Models\ContactMessage;
use App\Mail\AppointmentRequested;
use App\Mail\ContactMessageReceived;
use App\Services\StaffEmailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class PageController extends Controller
{
    /**
     * Display the about page
     */
    public function about()
    {
        $content = WebsiteContent::where('page', 'about')->first();
        
        return view('frontend.home.about', compact('content'));
    }

    /**
     * Display the services page
     */
    public function services()
    {
        $content = WebsiteContent::where('page', 'services')->first();
        $services = Service::where('is_active', true)->orderBy('order')->get();
        
        return view('frontend.home.services', compact('content', 'services'));
    }

    /**
     * Display the news page
     */
    public function news()
    {
        return view('frontend.home.news');
    }

    /**
     * Display the doctors page
     */
    public function doctors()
    {
        $doctors = Prescriber::all();
        
        return view('frontend.home.doctors', compact('doctors'));
    }

    /**
     * Display the appointment page
     */
    public function appointment()
    {
        $doctors = Prescriber::where('status', true)->get();
        $timeSlots = Appointment::TIME_SLOTS;

        return view('frontend.home.appointment', compact('doctors', 'timeSlots'));
    }

    /**
     * Save an appointment request sent from the public form
     */
    public function storeAppointment(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+()\-\s]{7,}$/'],
            'email' => 'nullable|email|max:255',
            'preferred_date' => 'required|date_format:Y-m-d|after_or_equal:today',
            'preferred_time' => ['required', Rule::in(Appointment::TIME_SLOTS)],
            'doctor' => ['nullable', Rule::exists('prescribers', 'id')->where('status', 1)],
            'reason' => 'nullable|string|max:2000',
        ]);

        $validated['prescriber_id'] = $validated['doctor'] ?? null;
        unset($validated['doctor']);

        $appointment = Appointment::create($validated);

        // The request is already saved, so an email problem is logged, not shown to the patient
        StaffEmailService::send(new AppointmentRequested($appointment));

        return redirect()->route('frontend.appointment')->with('appointment_sent', true);
    }

    /**
     * Save and email a message sent from the public contact form
     */
    public function sendContactMessage(Request $request)
    {
        $formUrl = route('frontend.appointment') . '#contact-form';

        $validator = Validator::make($request->all(), [
            'contact_name' => 'required|string|max:255',
            'contact_phone' => ['nullable', 'required_without:contact_email', 'string', 'max:30', 'regex:/^[0-9+()\-\s]{7,}$/'],
            'contact_email' => 'nullable|email|max:255',
            'contact_message' => 'required|string|max:2000',
        ], [
            'contact_phone.required_without' => 'Please give a phone number or an email address so we can reply.',
        ], [
            'contact_name' => 'name',
            'contact_phone' => 'phone number',
            'contact_email' => 'email address',
            'contact_message' => 'message',
        ]);

        if ($validator->fails()) {
            return redirect()->to($formUrl)->withErrors($validator, 'contact')->withInput();
        }

        $validated = $validator->validated();

        $details = [
            'name' => $validated['contact_name'],
            'email' => $validated['contact_email'] ?? null,
            'phone' => $validated['contact_phone'] ?? null,
            'message' => $validated['contact_message'],
        ];

        try {
            ContactMessage::create($details);
            $saved = true;
        } catch (\Throwable $e) {
            Log::error('Contact message not saved: ' . class_basename($e) . ' ' . $e->getCode());
            $saved = false;
        }

        $sent = StaffEmailService::send(new ContactMessageReceived(
            $details['name'],
            $details['email'],
            $details['phone'],
            $details['message'],
        ));

        // Staff can still see it if only one of the two failed, so the sender is told only when both did
        if (!$saved && !$sent) {
            return redirect()->to($formUrl)->withInput()->withErrors([
                'contact_message' => 'Sorry, your message could not be sent. Please call ' . readConfig('contact_phone') . '.',
            ], 'contact');
        }

        return redirect()->to($formUrl)->with('contact_sent', true);
    }

    /**
     * Display the organizational chart page
     */
    public function organizationalChart()
    {
        return view('frontend.home.organizational-chart');
    }
}
