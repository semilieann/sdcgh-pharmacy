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
use App\Services\NotificationService;
use App\Services\StaffEmailService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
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
     * Display the contact and appointment page. ?type=question opens it on the question option.
     */
    public function appointment(Request $request)
    {
        $doctors = Prescriber::where('status', true)->get();
        $timeSlots = Appointment::TIME_SLOTS;
        $requestType = old('request_type', $request->query('type')) === 'question' ? 'question' : 'appointment';

        return view('frontend.home.appointment', compact('doctors', 'timeSlots', 'requestType'));
    }

    /**
     * Handle the public form, which takes appointment requests and questions
     */
    public function storeRequest(Request $request)
    {
        $formUrl = route('frontend.appointment') . '#request-form';
        $isQuestion = $request->input('request_type') === 'question';

        $rules = [
            'request_type' => 'required|in:appointment,question',
            'full_name' => 'required|string|max:255',
            'phone' => [$isQuestion ? 'nullable' : 'required', 'string', 'max:30', 'regex:/^[0-9+()\-\s]{7,}$/'],
            'email' => 'nullable|email|max:255',
            'message' => [$isQuestion ? 'required' : 'nullable', 'string', 'max:2000'],
        ];

        if ($isQuestion) {
            $rules['phone'][] = 'required_without:email';
        } else {
            $rules += [
                'preferred_date' => ['required', 'bail', 'date_format:Y-m-d', 'after_or_equal:today', function ($attribute, $value, $fail) {
                    if (Carbon::parse($value)->isWeekend()) {
                        $fail('Consultations are Monday to Friday only. Please choose another date.');
                    }
                }],
                'preferred_time' => ['required', Rule::in(Appointment::TIME_SLOTS)],
                'doctor' => ['nullable', Rule::exists('prescribers', 'id')->where('status', 1)],
            ];
        }

        $validator = Validator::make($request->all(), $rules, [
            'phone.required_without' => 'Please give a phone number or an email address so we can reply.',
        ], [
            'phone' => 'phone number',
            'email' => 'email address',
            'message' => $isQuestion ? 'message' : 'reason for visit',
        ]);

        if ($validator->fails()) {
            return redirect()->to($formUrl)->withErrors($validator)->withInput();
        }

        $validated = $validator->validated();

        if ($isQuestion) {
            $details = [
                'name' => $validated['full_name'],
                'email' => $validated['email'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'message' => $validated['message'],
            ];

            try {
                ContactMessage::create($details);
                $saved = true;
            } catch (\Throwable $e) {
                Log::error('Contact message not saved: ' . class_basename($e) . ' ' . $e->getCode());
                $saved = false;
            }

            if ($saved) {
                NotificationService::notify('appointment_view', [
                    'type' => 'contact_message',
                    'title' => 'New message',
                    'message' => $details['name'] . ': ' . Str::limit($details['message'], 120),
                ]);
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
                    'message' => 'Sorry, your message could not be sent. Please call ' . readConfig('contact_phone') . '.',
                ]);
            }

            return redirect()->to($formUrl)->with('question_sent', true);
        }

        $appointment = Appointment::create([
            'full_name' => $validated['full_name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'] ?? null,
            'preferred_date' => $validated['preferred_date'],
            'preferred_time' => $validated['preferred_time'],
            'prescriber_id' => $validated['doctor'] ?? null,
            'reason' => $validated['message'] ?? null,
        ]);

        NotificationService::notify('appointment_view', [
            'type' => 'appointment',
            'title' => 'New appointment request',
            'message' => "{$appointment->full_name} asked for {$appointment->preferred_date->format('M d, Y')} at {$appointment->preferred_time}.",
        ]);

        // The request is already saved, so an email problem is logged, not shown to the patient
        StaffEmailService::send(new AppointmentRequested($appointment));

        return redirect()->to($formUrl)->with('appointment_sent', true);
    }

    /**
     * Display the organizational chart page
     */
    public function organizationalChart()
    {
        return view('frontend.home.organizational-chart');
    }
}
