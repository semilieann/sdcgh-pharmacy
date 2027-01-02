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

@endsection
