@extends('frontend.home.layouts.master')

@section('content')

@include('frontend.home.layouts.header')
@include('frontend.home.layouts.menu')

<!-- HOME SLIDER -->
<section id="home" class="slider" data-stellar-background-ratio="0.5">
    <div class="container">
        <div class="row">
            <div class="owl-carousel owl-theme">
                <!-- SLIDER ITEM 1 -->
                <div class="item item-first">
                    <div class="caption">
                        <div class="col-md-offset-1 col-md-10">
                            <h3>Let's make your life happier</h3>
                            <h1>Healthy Living</h1>
                            <a href="{{ route('frontend.doctors') }}" class="section-btn btn btn-default smoothScroll">Meet Our Doctors</a>
                        </div>
                    </div>
                </div>

                <!-- SLIDER ITEM 2 -->
                <div class="item item-second">
                    <div class="caption">
                        <div class="col-md-offset-1 col-md-10">
                            <h3>Professional Healthcare Services</h3>
                            <h1>New Lifestyle</h1>
                            <a href="{{ route('frontend.about') }}" class="section-btn btn btn-default btn-gray smoothScroll">More About Us</a>
                        </div>
                    </div>
                </div>

                <!-- SLIDER ITEM 3 -->
                <div class="item item-third">
                    <div class="caption">
                        <div class="col-md-offset-1 col-md-10">
                            <h3>Excellence in Healthcare</h3>
                            <h1>Your Health Benefits</h1>
                            <a href="{{ route('frontend.news') }}" class="section-btn btn btn-default btn-blue smoothScroll">Read Stories</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ABOUT SECTION -->
<section id="about">
    <div class="container">
        <div class="row">
            <div class="col-md-6 col-sm-6">
                <div class="about-info">
                    <h2 class="wow fadeInUp" data-wow-delay="0.6s">Welcome to Sto.Niño De Casipit <i class="fa fa-h-square"></i>ospital</h2>
                    <div class="wow fadeInUp" data-wow-delay="0.8s">
                        <p>We are committed to providing exceptional healthcare services with the latest medical technology and a team of highly qualified doctors and medical professionals.</p>
                        <p>Our mission is to deliver quality medical care, compassion, and support to our patients, ensuring their well-being and recovery with the highest standards of excellence.</p>
                    </div>
                    <figure class="profile wow fadeInUp" data-wow-delay="1s">
                        <img src="{{ asset('/admin-assets/assets/images/author-image.jpg') }}" class="img-responsive" alt="Hospital Director">
                        <figcaption>
                            <h3>Dr. Joselito V. Casipit, MD.</h3>
                            <p>Medical Director</p>
                        </figcaption>
                    </figure>
                </div>
            </div>

            <div class="col-md-6 col-sm-6 wow fadeInRight" data-wow-delay="0.6s" style="display: flex; align-items: flex-end; justify-content: center; overflow: hidden; max-height: 650px;">
                <img src="{{ asset('/admin-assets/assets/images/about-bg.jpg') }}" alt="Hospital Director" style="transform: scale(1.4); transform-origin: top center; object-fit: cover; width: 100%;">
            </div>
        </div>
    </div>
</section>

<!-- FEATURED SERVICES SECTION -->
<section id="services" style="padding: 80px 0; background-color: #f9f9f9;">
    <div class="container">
        <div class="row" style="text-align: center; margin-bottom: 50px;">
            <div class="col-md-12">
                <h2 style="color: #333; font-size: 2rem; margin-bottom: 20px; font-weight: 700;">Our Services</h2>
                <p style="color: #666; font-size: 1.1rem;">Comprehensive healthcare solutions for all your medical needs</p>
            </div>
        </div>

        <div class="row">
            <!-- Service 1 -->
            <div class="col-md-4 col-sm-6" style="margin-bottom: 30px;">
                <div style="text-align: center; padding: 30px;">
                    <i class="fa fa-stethoscope" style="font-size: 3rem; color: #0066b2; margin-bottom: 15px; display: block;"></i>
                    <h3 style="color: #333; font-size: 1.2rem; margin-bottom: 10px; font-weight: 700;">Professional Doctors</h3>
                    <p style="color: #666; line-height: 1.6;">Experienced medical professionals dedicated to your health and wellness.</p>
                </div>
            </div>

            <!-- Service 2 -->
            <div class="col-md-4 col-sm-6" style="margin-bottom: 30px;">
                <div style="text-align: center; padding: 30px;">
                    <i class="fa fa-hospital-o" style="font-size: 3rem; color: #0066b2; margin-bottom: 15px; display: block;"></i>
                    <h3 style="color: #333; font-size: 1.2rem; margin-bottom: 10px; font-weight: 700;">Modern Facilities</h3>
                    <p style="color: #666; line-height: 1.6;">State-of-the-art medical equipment and technology for advanced treatment.</p>
                </div>
            </div>

            <!-- Service 3 -->
            <div class="col-md-4 col-sm-6" style="margin-bottom: 30px;">
                <div style="text-align: center; padding: 30px;">
                    <i class="fa fa-clock-o" style="font-size: 3rem; color: #0066b2; margin-bottom: 15px; display: block;"></i>
                    <h3 style="color: #333; font-size: 1.2rem; margin-bottom: 10px; font-weight: 700;">24/7 Support</h3>
                    <p style="color: #666; line-height: 1.6;">Round-the-clock medical support and emergency services available anytime.</p>
                </div>
            </div>

            <!-- Service 4 -->
            <div class="col-md-4 col-sm-6" style="margin-bottom: 30px;">
                <div style="text-align: center; padding: 30px;">
                    <i class="fa fa-flask" style="font-size: 3rem; color: #0066b2; margin-bottom: 15px; display: block;"></i>
                    <h3 style="color: #333; font-size: 1.2rem; margin-bottom: 10px; font-weight: 700;">Laboratory Services</h3>
                    <p style="color: #666; line-height: 1.6;">Advanced diagnostic laboratory with accurate and rapid test results.</p>
                </div>
            </div>

            <!-- Service 5 -->
            <div class="col-md-4 col-sm-6" style="margin-bottom: 30px;">
                <div style="text-align: center; padding: 30px;">
                    <i class="fa fa-medkit" style="font-size: 3rem; color: #0066b2; margin-bottom: 15px; display: block;"></i>
                    <h3 style="color: #333; font-size: 1.2rem; margin-bottom: 10px; font-weight: 700;">Pharmacy</h3>
                    <p style="color: #666; line-height: 1.6;">Complete pharmacy with wide range of medicines and healthcare products.</p>
                </div>
            </div>

            <!-- Service 6 -->
            <div class="col-md-4 col-sm-6" style="margin-bottom: 30px;">
                <div style="text-align: center; padding: 30px;">
                    <i class="fa fa-ambulance" style="font-size: 3rem; color: #0066b2; margin-bottom: 15px; display: block;"></i>
                    <h3 style="color: #333; font-size: 1.2rem; margin-bottom: 10px; font-weight: 700;">Ambulance</h3>
                    <p style="color: #666; line-height: 1.6;">Emergency ambulance service with trained paramedics for urgent care.</p>
                </div>
            </div>
        </div>

        <div class="row" style="text-align: center; margin-top: 40px;">
            <div class="col-md-12">
                <a href="{{ route('frontend.services') }}" style="
                    display: inline-block;
                    padding: 12px 40px;
                    background: #1565d8;
                    color: white;
                    border: none;
                    border-radius: 999px;
                    text-decoration: none;
                    font-weight: 700;
                    font-size: 1rem;
                    transition: all 0.3s;
                    box-shadow: 0 6px 18px rgba(21,101,216,.30);
                " onmouseover="this.style.backgroundColor='#0d52b5'" onmouseout="this.style.backgroundColor='#1565d8'">
                    View All Services
                </a>
            </div>
        </div>
    </div>
</section>

<!-- STATISTICS SECTION -->
<section id="stats" style="padding: 80px 0; background: linear-gradient(135deg, #1565d8 0%, #0d52b5 100%); color: white; text-align: center;">
    <div class="container">
        <div class="row">
            <div class="col-md-3 col-sm-6" style="margin-bottom: 30px;">
                <h2 style="font-size: 2.5rem; font-weight: 700; margin-bottom: 10px; color: white;">50+</h2>
                <p style="font-size: 1.1rem; color: white;">Expert Doctors</p>
            </div>
            <div class="col-md-3 col-sm-6" style="margin-bottom: 30px;">
                <h2 style="font-size: 2.5rem; font-weight: 700; margin-bottom: 10px; color: white;">15+</h2>
                <p style="font-size: 1.1rem; color: white;">Medical Services</p>
            </div>
            <div class="col-md-3 col-sm-6" style="margin-bottom: 30px;">
                <h2 style="font-size: 2.5rem; font-weight: 700; margin-bottom: 10px; color: white;">10K+</h2>
                <p style="font-size: 1.1rem; color: white;">Happy Patients</p>
            </div>
            <div class="col-md-3 col-sm-6" style="margin-bottom: 30px;">
                <h2 style="font-size: 2.5rem; font-weight: 700; margin-bottom: 10px; color: white;">20+</h2>
                <p style="font-size: 1.1rem; color: white;">Years Experience</p>
            </div>
        </div>
    </div>
</section>

{{-- Floating Messenger Chat Widget --}}
<div class="landing-chatbot" id="landing-chatbot">
    <div class="landing-chatbot-panel" aria-live="polite">
        <!-- Messenger-style header -->
        <div class="landing-chatbot-head">
            <div class="landing-chatbot-head-avatar">🏥</div>
            <div class="landing-chatbot-head-info">
                <strong>Sto. Niño De Casipit Hospital</strong>
                <div class="landing-chatbot-head-status">
                    <span class="landing-chatbot-head-dot"></span>
                    <span>Active now</span>
                </div>
            </div>
        </div>
        <div class="landing-chatbot-messages" id="landing-chatbot-messages">
            <div class="landing-chatbot-msg bot">Hello! How can we assist you today?</div>
        </div>
        <div class="landing-chatbot-hints">
            <button type="button" class="landing-chatbot-hint" data-hint="What are your contact details?">Contact info</button>
            <button type="button" class="landing-chatbot-hint" data-hint="How do I make an appointment?">Appointment</button>
        </div>
        <div class="landing-chatbot-messenger-btn-container">
            <a href="{{ readConfig('messenger_link') }}" target="_blank" rel="noopener noreferrer" class="landing-chatbot-messenger-btn">
                @include('frontend.home.components.messenger-icon', ['size' => 18]) Message us on Messenger
            </a>
        </div>
        <form class="landing-chatbot-form" id="landing-chatbot-form">
            <label for="landing-chatbot-input" class="sr-only" style="position:absolute;left:-9999px;">Chat message</label>
            <input
                type="text"
                id="landing-chatbot-input"
                class="landing-chatbot-input"
                placeholder="Type a message..."
                autocomplete="off"
            >
            <!-- Messenger send icon -->
            <button type="submit" class="landing-chatbot-send" aria-label="Send">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M22 2L11 13" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M22 2L15 22L11 13L2 9L22 2Z" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </form>
    </div>
    <!-- Messenger toggle button -->
    <button type="button" class="landing-chatbot-toggle" id="landing-chatbot-toggle" aria-label="Open chat">
        <span id="landing-chatbot-toggle-icon">
            @include('frontend.home.components.messenger-icon', ['size' => 28])
        </span>
    </button>
</div>

@include('frontend.home.components.chat-send')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var root = document.getElementById('landing-chatbot');
        if (!root) return;

        var toggle = document.getElementById('landing-chatbot-toggle');
        var form = document.getElementById('landing-chatbot-form');
        var input = document.getElementById('landing-chatbot-input');
        var messages = document.getElementById('landing-chatbot-messages');
        var hints = root.querySelectorAll('.landing-chatbot-hint');

        function appendMessage(role, text) {
            var node = document.createElement('div');
            node.className = 'landing-chatbot-msg ' + role;
            node.textContent = text;
            messages.appendChild(node);
            messages.scrollTop = messages.scrollHeight;
            return node;
        }

        function buildReply(userText) {
            var q = userText.toLowerCase();
            
            if (q.includes('message') || q.includes('chat')) {
                return 'Feel free to message us on Messenger anytime. We are here to help! Click the button to continue on Messenger.';
            }
            if (q.includes('contact') || q.includes('phone') || q.includes('email')) {
                return 'You can reach us at +63 (075) 529-2295. Check our contact page for more details.';
            }
            if (q.includes('appoint') || q.includes('book')) {
                return 'To book an appointment, click the Appointment button in the top menu or call us at +63 (075) 529-2295.';
            }
            if (q.includes('hour') || q.includes('open') || q.includes('schedule')) {
                return 'Our hours:\n🏥 Hospital: 24/7\n💊 Pharmacy: 8:00 AM - 6:00 PM\n🧪 Laboratory: 6:00 AM - 6:00 PM';
            }
            return null;
        }

        toggle.addEventListener('click', function () {
            var open = root.classList.toggle('is-open');
            if (open) {
                input.focus();
            }
        });

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            var text = input.value.trim();
            if (!text) return;

            appendMessage('user', text);
            input.value = '';

            // The AI assistant in n8n answers; if it is unreachable, fall back to the built-in answers
            var typing = appendMessage('bot', 'Typing…');
            window.sendChatMessage(text).catch(function (error) {
                console.error(error);
                return buildReply(text)
                    || 'Sorry, I cannot answer right now. Please message us on Messenger or call +63 (075) 529-2295.';
            }).then(function (reply) {
                typing.remove();
                appendMessage('bot', reply);
            });
        });

        hints.forEach(function (hint) {
            hint.addEventListener('click', function () {
                var question = hint.getAttribute('data-hint') || '';
                appendMessage('user', question);
                appendMessage('bot', buildReply(question));
            });
        });
    });
</script>

<style>
    .messenger-floating-button {
        position: fixed;
        right: 20px;
        bottom: 96px;
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #0084ff 0%, #00c2ff 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 30px;
        box-shadow: 0 12px 26px rgba(0, 132, 255, 0.35);
        z-index: 9999;
        text-decoration: none;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .messenger-floating-button:hover {
        transform: translateY(-2px) scale(1.03);
        box-shadow: 0 16px 30px rgba(0, 132, 255, 0.45);
        color: #fff;
    }

    /* Messenger gradient toggle button */
    .landing-chatbot-toggle {
        width: 60px;
        height: 60px;
        border: 0;
        border-radius: 50%;
        background: linear-gradient(135deg, #0078FF 0%, #A334FA 60%, #FF5C62 100%);
        color: #fff;
        box-shadow: 0 4px 14px rgba(0, 120, 255, 0.45);
        cursor: pointer;
        display: grid;
        place-items: center;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .landing-chatbot-toggle:hover {
        transform: scale(1.08);
        box-shadow: 0 6px 18px rgba(0, 120, 255, 0.55);
    }

    .landing-chatbot-panel {
        position: absolute;
        right: 0;
        bottom: 72px;
        width: min(360px, calc(100vw - 32px));
        /* Never taller than the visible screen: dvh leaves out the phone's address bar, vh does not */
        max-height: calc(100vh - 104px);
        max-height: calc(100dvh - 104px);
        display: flex;
        flex-direction: column;
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.18), 0 1px 4px rgba(0,0,0,0.08);
        overflow: hidden;
        opacity: 0;
        transform: translateY(12px) scale(0.97);
        pointer-events: none;
        transition: opacity 0.22s ease, transform 0.22s ease;
    }

    .landing-chatbot.is-open .landing-chatbot-panel {
        opacity: 1;
        transform: translateY(0) scale(1);
        pointer-events: auto;
    }

    /* Messenger-style header */
    .landing-chatbot-head {
        padding: 14px 16px;
        background: linear-gradient(135deg, #0084FF 0%, #0062CC 100%);
        color: #fff;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .landing-chatbot-head-avatar {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.25);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
        border: 2px solid rgba(255,255,255,0.4);
    }

    .landing-chatbot-head-info {
        flex: 1;
        min-width: 0;
    }

    .landing-chatbot-head strong {
        display: block;
        font-size: 1.0625rem;
        font-weight: 700;
        letter-spacing: 0.01em;
    }

    .landing-chatbot-head-status {
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 0.875rem;
        opacity: 0.92;
        margin-top: 2px;
    }

    .landing-chatbot-head-dot {
        width: 8px;
        height: 8px;
        background: #44D362;
        border-radius: 50%;
        flex-shrink: 0;
    }

    /* Message list */
    .landing-chatbot-messages {
        flex: 0 1 340px;
        min-height: 0;
        overflow-y: auto;
        background: #fff;
        padding: 14px 12px;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .landing-chatbot-messages::-webkit-scrollbar { width: 4px; }
    .landing-chatbot-messages::-webkit-scrollbar-thumb { background: #ddd; border-radius: 2px; }

    .landing-chatbot-msg {
        max-width: 85%;
        padding: 10px 14px;
        border-radius: 20px;
        line-height: 1.5;
        font-size: 1rem;
        word-break: break-word;
        white-space: pre-line;
    }

    /* Bot bubble — grey like Messenger */
    .landing-chatbot-msg.bot {
        background: #F0F0F0;
        color: #1C1E21;
        border-bottom-left-radius: 4px;
        align-self: flex-start;
    }

    /* User bubble — Messenger blue */
    .landing-chatbot-msg.user {
        background: #0084FF;
        color: #fff;
        border-bottom-right-radius: 4px;
        align-self: flex-end;
    }

    /* Quick-reply chips */
    .landing-chatbot-hints {
        padding: 8px 12px 10px;
        background: #fff;
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
        border-top: 1px solid #F0F2F5;
    }

    .landing-chatbot-hint {
        border: 1.5px solid #0084FF;
        background: #fff;
        color: #0084FF;
        border-radius: 999px;
        padding: 5px 13px;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.15s, color 0.15s;
    }

    .landing-chatbot-hint:hover {
        background: #0084FF;
        color: #fff;
    }

    /* Messenger button container and link */
    .landing-chatbot-messenger-btn-container {
        padding: 10px 12px;
        background: #f0f2f5;
        border-top: 1px solid #e5e7eb;
        display: flex;
        justify-content: center;
    }

    .landing-chatbot-messenger-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: linear-gradient(135deg, #0084FF 0%, #0084FF 100%);
        color: white;
        padding: 10px 20px;
        border-radius: 20px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.875rem;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        box-shadow: 0 2px 8px rgba(0, 132, 255, 0.3);
    }

    .landing-chatbot-messenger-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0, 132, 255, 0.4);
        color: white;
    }

    .landing-chatbot-messenger-btn i {
        font-size: 1.1rem;
    }

    /* Input row */
    .landing-chatbot-form {
        padding: 10px 12px;
        background: #fff;
        border-top: 1px solid #F0F2F5;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .landing-chatbot-input {
        flex: 1;
        min-width: 0;
        border: 1.5px solid #E4E6EB;
        border-radius: 999px;
        padding: 9px 16px;
        font-size: 1rem;
        color: #1C1E21;
        background: #F0F2F5;
        outline: none;
        transition: border-color 0.15s, background 0.15s;
    }

    .landing-chatbot-input:focus {
        border-color: #0084FF;
        background: #fff;
    }

    .landing-chatbot-input::placeholder { color: #65676B; }

    /* Round blue send button */
    .landing-chatbot-send {
        border: 0;
        border-radius: 50%;
        width: 38px;
        height: 38px;
        background: #0084FF;
        color: #fff;
        display: grid;
        place-items: center;
        cursor: pointer;
        flex-shrink: 0;
        transition: background 0.15s;
        padding: 0;
    }

    .landing-chatbot-send:hover { background: #006FD6; }

    .landing-chatbot {
        position: fixed;
        right: 20px;
        bottom: 20px;
        z-index: 9999;
    }

    .landing-chatbot-panel > :not(.landing-chatbot-messages) {
        flex-shrink: 0;
    }

    .landing-chatbot-msg {
        flex-shrink: 0;
    }

    /* Keyboard open: keep the room for the conversation */
    @media (max-height: 460px) {
        .landing-chatbot-messenger-btn-container,
        .landing-chatbot-hints {
            display: none;
        }
    }

    @media (max-width: 767px) {
        .landing-chatbot {
            right: 12px;
            bottom: 12px;
        }

        .landing-chatbot-panel {
            width: min(320px, calc(100vw - 24px));
        }
    }
</style>

@endsection
