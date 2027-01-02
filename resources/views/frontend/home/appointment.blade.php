@extends('frontend.home.layouts.master')

@section('content')

@include('frontend.home.layouts.header')
@include('frontend.home.layouts.menu')

<!-- BREADCRUMB -->
<style>
    .form-card {
        background: #fff;
        padding: 50px;
        margin-bottom: 30px;
        border-radius: 8px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        scroll-margin-top: 100px;
    }

    .request-types {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 30px;
    }

    .request-types label { position: relative; margin: 0; font-weight: 400; cursor: pointer; }
    .request-types input { position: absolute; opacity: 0; }

    .request-types label > span {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 100%;
        padding: 14px 10px;
        border: 2px solid #d6e2f0;
        border-radius: 8px;
        color: #34475d;
        font-size: 1rem;
        font-weight: 700;
        line-height: 1.3;
        text-align: center;
    }

    .request-types input:checked + span { border-color: #0066b2; background: #edf4ff; color: #0a4f9b; }
    .request-types .tick {
        flex: 0 0 24px;
        width: 24px;
        height: 24px;
        border: 2px solid #8fa3b8;
        border-radius: 6px;
        color: transparent;
        font-size: 14px;
        line-height: 20px;
        text-align: center;
    }

    .request-types input:checked + span .tick { border-color: #0066b2; background: #0066b2; color: #fff; }
    .request-types input:focus-visible + span { outline: 3px solid #9cc4ee; outline-offset: 2px; }

    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 22px 30px; margin-bottom: 30px; }
    .form-grid > div { min-width: 0; }
    .form-grid .full { grid-column: 1 / -1; }
    .form-grid label { display: block; margin-bottom: 8px; color: #555; font-size: 0.95rem; font-weight: 600; }
    .form-grid .req { color: #e53935; }
    .form-grid .form-hint { margin: -10px 0 0; color: #666; }

    .form-grid input,
    .form-grid select,
    .form-grid textarea {
        width: 100%;
        min-height: 48px;
        padding: 12px 15px;
        border: 1px solid #ddd;
        border-radius: 6px;
        background: #fff;
        font-size: 1rem;
        resize: vertical;
    }

    .form-grid :is(input, select, textarea):focus { border-color: #0066b2; outline: none; box-shadow: 0 0 0 3px rgba(0, 102, 178, 0.15); }

    .form-card button[type="submit"] {
        padding: 14px 50px;
        border: 0;
        border-radius: 6px;
        background: #0066b2;
        color: #fff;
        font-size: 1rem;
        font-weight: 700;
        cursor: pointer;
    }

    .form-card [hidden] { display: none !important; }

    /* Phones: one column, and a smaller card padding so the fields have room */
    @media (max-width: 576px) {
        .form-card { padding: 28px 20px; }
        .form-card button[type="submit"] { width: 100%; padding: 14px 16px; }
        .form-grid { grid-template-columns: 1fr; }
        .request-types { grid-template-columns: 1fr; gap: 10px; }
        .request-types label > span { justify-content: flex-start; padding: 14px; }
    }
</style>

<section class="breadcrumb-section" style="background-color: #f9f9f9; padding: 20px 0; margin-top: 20px;">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb" style="background: transparent; margin-bottom: 0; padding: 0;">
                        <li class="breadcrumb-item"><a href="{{ route('frontend.home') }}" style="color: #0066b2;">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page" style="color: #666;">Contact &amp; Appointments</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- PAGE HEADER (same style as Shop page) -->
<section style="padding: 40px 0; background: linear-gradient(135deg, #e8f4f8 0%, #f0f8ff 100%); color: #333; text-align: center;">
    <div class="container">
        <h1 style="font-size: 2.5rem; margin: 0; font-weight: 700; color: #333;">Contact &amp; Appointments</h1>
        <p style="margin: 15px 0 0 0; font-size: 1.1rem; color: #666;">Book a visit or send us a message</p>
    </div>
</section>

<!-- REQUEST FORM SECTION -->
<section style="padding: 80px 0; background-color: #f9f9f9;">
    <div class="container">
        <div class="row justify-content-center">

            <!-- Form -->
            <div class="col-md-8">
                <!-- One form for appointments and questions -->
                <div id="request-form" class="form-card">
                    @if(session('appointment_sent') || session('question_sent'))
                    <div role="status" style="text-align: center; padding: 40px 0;">
                        <i class="fa fa-check-circle" style="font-size: 4rem; color: #43a047; margin-bottom: 20px; display: block;"></i>
                        @if(session('appointment_sent'))
                        <h3 style="color: #333; margin-bottom: 10px;">Appointment Request Sent!</h3>
                        <p style="color: #666;">Thank you! Our team will contact you to confirm your appointment schedule.</p>
                        @else
                        <h3 style="color: #333; margin-bottom: 10px;">Message Sent!</h3>
                        <p style="color: #666;">Thank you! Our team will get back to you soon.</p>
                        @endif
                        <a href="{{ route('frontend.home') }}" style="display: inline-block; margin-top: 20px; padding: 12px 35px; background: #0066b2; color: white; border-radius: 6px; text-decoration: none; font-weight: 600;">Back to Home</a>
                    </div>
                    @else
                    <h2 style="color: #333; font-size: 1.8rem; margin: 0 0 20px; font-weight: 700;">How can we help you?</h2>

                    @if($errors->any())
                    <div class="alert alert-danger" role="alert" style="padding: 15px 20px; border-radius: 6px; margin-bottom: 25px;">
                        @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                        @endforeach
                    </div>
                    @endif

                    <form id="requestForm" action="{{ route('frontend.appointment.store') }}" method="POST">
                        @csrf
                        <div class="request-types" role="radiogroup" aria-label="What do you need?">
                            <label>
                                <input type="radio" name="request_type" value="appointment" @checked($requestType === 'appointment')>
                                <span><i class="fa fa-check tick" aria-hidden="true"></i> Book an appointment</span>
                            </label>
                            <label>
                                <input type="radio" name="request_type" value="question" @checked($requestType === 'question')>
                                <span><i class="fa fa-check tick" aria-hidden="true"></i> Contact us</span>
                            </label>
                        </div>

                        <div class="form-grid">
                            <div class="full">
                                <label for="full_name">Full Name <span class="req">*</span></label>
                                <input type="text" id="full_name" name="full_name" value="{{ old('full_name') }}" maxlength="255" autocomplete="name" placeholder="Juan Dela Cruz" required>
                            </div>
                            <div>
                                <label for="phone">Phone Number <span class="req" data-for="appointment">*</span></label>
                                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" maxlength="30" autocomplete="tel" placeholder="+63 9XX XXX XXXX" data-required-for="appointment">
                            </div>
                            <div>
                                <label for="email">Email Address</label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" maxlength="255" autocomplete="email" placeholder="you@email.com">
                            </div>
                            <p class="full form-hint" data-for="question">Give a phone number or an email address so we can reply.</p>

                            <div data-for="appointment">
                                <label for="preferred_date">Preferred Date <span class="req">*</span></label>
                                <input type="date" id="preferred_date" name="preferred_date" value="{{ old('preferred_date') }}" min="{{ date('Y-m-d') }}" data-required-for="appointment">
                                <p class="form-hint" style="margin: 6px 0 0;">Monday to Friday only</p>
                            </div>
                            <div data-for="appointment">
                                <label for="preferred_time">Preferred Time <span class="req">*</span></label>
                                <select id="preferred_time" name="preferred_time" data-required-for="appointment">
                                    <option value="">-- Select Time --</option>
                                    @foreach($timeSlots as $slot)
                                    <option value="{{ $slot }}" @selected(old('preferred_time') === $slot)>{{ $slot }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="full" data-for="appointment">
                                <label for="doctor">Preferred Doctor</label>
                                <select id="doctor" name="doctor">
                                    <option value="">-- Any Available Doctor --</option>
                                    @foreach($doctors as $doctor)
                                    <option value="{{ $doctor->id }}" @selected(old('doctor') == $doctor->id)>{{ Str::startsWith($doctor->name, 'Dr.') ? $doctor->name : 'Dr. ' . $doctor->name }}{{ $doctor->specialization ? ' — '.$doctor->specialization : '' }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="full">
                                <label for="message">
                                    <span data-for="appointment">Reason for Visit</span>
                                    <span data-for="question">Your Message <span class="req">*</span></span>
                                </label>
                                <textarea id="message" name="message" rows="4" maxlength="2000" data-required-for="question">{{ old('message') }}</textarea>
                            </div>
                        </div>

                        <div class="text-center">
                            <button type="submit">
                                <span data-for="appointment"><i class="fa fa-calendar-check-o" aria-hidden="true"></i> Request Appointment</span>
                                <span data-for="question"><i class="fa fa-paper-plane" aria-hidden="true"></i> Send Message</span>
                            </button>
                        </div>
                    </form>

                    <script>
                        // Show only the fields that the chosen kind of request needs
                        (function () {
                            var form = document.getElementById('requestForm');

                            function update() {
                                var type = form.querySelector('[name="request_type"]:checked').value;
                                form.querySelectorAll('[data-for]').forEach(function (el) {
                                    var on = el.dataset.for === type;
                                    el.hidden = !on;
                                    el.querySelectorAll('input, select').forEach(function (field) { field.disabled = !on; });
                                });
                                form.querySelectorAll('[data-required-for]').forEach(function (field) {
                                    field.required = field.dataset.requiredFor === type;
                                });
                            }

                            form.querySelectorAll('[name="request_type"]').forEach(function (radio) {
                                radio.addEventListener('change', update);
                            });
                            // Consultations are Monday to Friday
                            var date = document.getElementById('preferred_date');
                            function checkDay() {
                                var day = date.value ? new Date(date.value + 'T00:00:00').getDay() : 1;
                                date.setCustomValidity(day === 0 || day === 6 ? 'Please choose a day from Monday to Friday.' : '');
                            }
                            date.addEventListener('input', checkDay);
                            checkDay();

                            // Browsers can restore the earlier choice when going back to the page
                            window.addEventListener('pageshow', update);
                            update();
                        })();
                    </script>
                    @endif
                </div>
            </div>

            <!-- Info Sidebar -->
            <div class="col-md-4" style="margin-top: 0;">
                <!-- Contact Info -->
                <div style="background: white; padding: 35px; border-radius: 8px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); margin-bottom: 25px;">
                    <h4 style="color: #333; font-size: 1.2rem; margin-bottom: 25px; font-weight: 700;">
                        <i class="fa fa-info-circle" style="color: #0066b2; margin-right: 8px;"></i>Contact Information
                    </h4>
                    <div style="margin-bottom: 18px; display: flex; align-items: flex-start;">
                        <i class="fa fa-map-marker" style="color: #0066b2; margin-right: 12px; margin-top: 3px; width: 16px;"></i>
                        <span style="color: #555; line-height: 1.6;">{{ readConfig('contact_address') }}</span>
                    </div>
                    <div style="margin-bottom: 18px; display: flex; align-items: center;">
                        <i class="fa fa-phone" style="color: #0066b2; margin-right: 12px; width: 16px;"></i>
                        <a href="tel:{{ readConfig('contact_phone') }}" style="color: #555; text-decoration: none;">{{ readConfig('contact_phone') }}</a>
                    </div>
                    <div style="margin-bottom: 18px; display: flex; align-items: center;">
                        <i class="fa fa-envelope" style="color: #0066b2; margin-right: 12px; width: 16px;"></i>
                        <a href="mailto:{{ readConfig('contact_email') }}" style="color: #555; text-decoration: none;">{{ readConfig('contact_email') }}</a>
                    </div>
                    <div style="display: flex; align-items: flex-start;">
                        <i class="fa fa-clock-o" style="color: #0066b2; margin-right: 12px; margin-top: 5px; width: 16px;"></i>
                        <div style="color: #555;">
                            @foreach(explode(' | ', readConfig('working_hour')) as $hours)
                            <div style="margin-bottom: 6px;">{{ $hours }}</div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Note -->
                <style>
                    .good-to-know-box {
                        color: #ffffff !important;
                    }
                    .good-to-know-box li {
                        color: #ffffff !important;
                    }
                    .good-to-know-box li::before,
                    .good-to-know-box li::after {
                        color: #ffffff !important;
                    }
                </style>
                <div style="background: linear-gradient(135deg, #0066b2 0%, #004f8f 100%); padding: 30px; border-radius: 8px; color: #ffffff;">
                    <h4 style="margin: 0 0 12px 0; font-size: 1.1rem; color: #ffffff;">
                        <i class="fa fa-lightbulb-o" style="margin-right: 8px;"></i>Good to Know
                    </h4>
                    <ul class="good-to-know-box" style="margin: 0; padding-left: 18px; line-height: 1.9; font-size: 0.92rem;">
                        <li>Appointments are subject to availability</li>
                        <li>Walk-ins are also welcome</li>
                        <li>Please arrive 10 minutes early</li>
                        <li>Bring any previous medical records</li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- MAP SECTION HEADER -->
<section style="padding: 40px 0; text-align: center; background-color: #f9f9f9;">
    <div class="container">
        <h2 style="color: #333; font-size: 2rem; margin: 0; font-weight: 700;">Here's our location</h2>
    </div>
</section>

<!-- OPENSTREETMAP -->
<section id="google-map" style="padding: 0; height: 400px;">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
    <div id="map" style="width: 100%; height: 100%;"></div>
    <script>
        const map = L.map('map').setView([16.0210471, 120.2288169], 17);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors',
            maxZoom: 19,
        }).addTo(map);
        L.marker([16.0210471, 120.2288169]).addTo(map)
            .bindPopup('<b>Sto. Nino De Casipit Infirmary</b><br/>16.0210471, 120.2288169');
    </script>
</section>

@endsection
