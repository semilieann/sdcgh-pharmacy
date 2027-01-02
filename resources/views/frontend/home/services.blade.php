@extends('frontend.home.layouts.master')

@section('content')
{{-- The site's own icon file is too old for some of the service icons, such as pills and syringe --}}
<link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
<link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/v4-shims.min.css') }}">

@include('frontend.home.layouts.header')

@include('frontend.home.layouts.menu')

<!-- BREADCRUMB -->
<section class="breadcrumb-section" style="background-color: #f9f9f9; padding: 20px 0; margin-top: 20px;">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb" style="background: transparent; margin-bottom: 0; padding: 0;">
                        <li class="breadcrumb-item"><a href="{{ route('frontend.home') }}" style="color: #0066b2;">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page" style="color: #666;">Services</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- PAGE HEADER (same style as Shop page) -->
<section style="padding: 40px 0; background: linear-gradient(135deg, #e8f4f8 0%, #f0f8ff 100%); color: #333; text-align: center;">
    <div class="container">
        <h1 style="font-size: 2.5rem; margin: 0; font-weight: 700; color: #333;">{{ $content->title ?? 'Our Services' }}</h1>
        <p style="margin: 15px 0 0 0; font-size: 1.1rem; color: #666;">{{ $content->subtitle ?? 'We Provide Complete Medical Solutions' }}</p>
    </div>
</section>

<!-- SERVICES OVERVIEW -->
<section id="services-overview" style="padding: 80px 0;">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center" style="margin-bottom: 50px;">
                <h2 style="color: #333; font-size: 2rem; margin-bottom: 20px;">{{ $content->description ?? 'Best Solution For Your Health' }}</h2>
                <p style="color: #666; font-size: 1rem; max-width: 600px; margin: 0 auto;">
                    {{ $content->content ?? 'At SDCGH Pharmacy, we are committed to providing comprehensive healthcare services with the highest standards of quality and professionalism.' }}
                </p>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 text-center" style="margin-bottom: 60px;">
                <h2 style="color: #333; font-size: 2.5rem; margin-bottom: 10px; font-weight: 700;">Our Services</h2>
                <div style="width: 80px; height: 4px; background: linear-gradient(to right, #0066b2, #004f8f); margin: 0 auto; border-radius: 2px;"></div>
            </div>
        </div>

        <div class="row">
            @forelse($services as $service)
            <div class="col-md-4 col-sm-6" style="margin-bottom: 30px;">
                <div class="service-thumb wow fadeInUp" data-wow-delay="0.4s" style="
                    background: white;
                    padding: 30px;
                    border-radius: 8px;
                    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                    text-align: center;
                    transition: all 0.3s ease;
                    cursor: pointer;
                " onmouseover="this.style.boxShadow='0 8px 25px rgba(0,0,0,0.15)'; this.style.transform='translateY(-5px)'" onmouseout="this.style.boxShadow='0 2px 10px rgba(0,0,0,0.1)'; this.style.transform='translateY(0)'">
                    <i class="fa {{ $service->icon }}" style="font-size: 3rem; color: #0066b2; margin-bottom: 20px; display: block;"></i>
                    <h3 style="color: #333; font-size: 1.3rem; margin-bottom: 15px;">{{ $service->name }}</h3>
                    <p style="color: #666; line-height: 1.6; margin-bottom: 20px;">
                        {{ $service->description }}
                    </p>
                    <a href="#" style="color: #0066b2; font-weight: 600; text-decoration: none;">Learn More →</a>
                </div>
            </div>
            @empty
            <div class="col-md-12 text-center py-5">
                <p style="color: #666; font-size: 1rem;">No services available at the moment.</p>
            </div>
            <!-- Ambulance Service -->
            <div class="col-md-4 col-sm-6" style="margin-bottom: 30px;">
                <div class="service-thumb wow fadeInUp" data-wow-delay="1.4s" style="
                    background: white;
                    padding: 30px;
                    border-radius: 8px;
                    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                    text-align: center;
                    transition: all 0.3s ease;
                    cursor: pointer;
                " onmouseover="this.style.boxShadow='0 8px 25px rgba(0,0,0,0.15)'; this.style.transform='translateY(-5px)'" onmouseout="this.style.boxShadow='0 2px 10px rgba(0,0,0,0.1)'; this.style.transform='translateY(0)'">
                    <i class="fa fa-ambulance" style="font-size: 3rem; color: #0066b2; margin-bottom: 20px; display: block;"></i>
                    <h3 style="color: #333; font-size: 1.3rem; margin-bottom: 15px;">Ambulance Service</h3>
                    <p style="color: #666; line-height: 1.6; margin-bottom: 20px;">
                        We provide fast and reliable ambulance services for emergency medical transportation to ensure timely medical care.
                    </p>
                    <a href="#" style="color: #0066b2; font-weight: 600; text-decoration: none;">Learn More →</a>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- WHY CHOOSE US SECTION -->
<section id="why-choose-us" style="padding: 80px 0; background-color: #f9f9f9;">
    <div class="container">
        <div class="row">
            <div class="col-md-6 wow fadeInLeft" data-wow-delay="0.3s" style="margin-bottom: 40px;">
                <h2 style="color: #333; font-size: 1.8rem; margin-bottom: 25px; font-weight: 700;">Why Choose SDCGH?</h2>
                <ul style="list-style: none; padding: 0; margin: 0;">
                    <li style="margin-bottom: 15px; display: flex; align-items: flex-start;">
                        <i class="fa fa-check-circle" style="color: #0066b2; font-size: 1.5rem; margin-right: 15px; margin-top: 3px;"></i>
                        <div>
                            <h4 style="color: #333; margin: 0 0 5px 0;">Expert Medical Team</h4>
                            <p style="color: #666; margin: 0;">Highly qualified and experienced healthcare professionals</p>
                        </div>
                    </li>
                    <li style="margin-bottom: 15px; display: flex; align-items: flex-start;">
                        <i class="fa fa-check-circle" style="color: #0066b2; font-size: 1.5rem; margin-right: 15px; margin-top: 3px;"></i>
                        <div>
                            <h4 style="color: #333; margin: 0 0 5px 0;">State-of-the-Art Technology</h4>
                            <p style="color: #666; margin: 0;">Latest medical equipment and diagnostic tools</p>
                        </div>
                    </li>
                    <li style="margin-bottom: 15px; display: flex; align-items: flex-start;">
                        <i class="fa fa-check-circle" style="color: #0066b2; font-size: 1.5rem; margin-right: 15px; margin-top: 3px;"></i>
                        <div>
                            <h4 style="color: #333; margin: 0 0 5px 0;">Patient-Centered Care</h4>
                            <p style="color: #666; margin: 0;">Focus on individual needs and comfort</p>
                        </div>
                    </li>
                    <li style="margin-bottom: 15px; display: flex; align-items: flex-start;">
                        <i class="fa fa-check-circle" style="color: #0066b2; font-size: 1.5rem; margin-right: 15px; margin-top: 3px;"></i>
                        <div>
                            <h4 style="color: #333; margin: 0 0 5px 0;">Affordable Services</h4>
                            <p style="color: #666; margin: 0;">Transparent pricing and various payment options</p>
                        </div>
                    </li>
                    <li style="margin-bottom: 15px; display: flex; align-items: flex-start;">
                        <i class="fa fa-check-circle" style="color: #0066b2; font-size: 1.5rem; margin-right: 15px; margin-top: 3px;"></i>
                        <div>
                            <h4 style="color: #333; margin: 0 0 5px 0;">24/7 Emergency</h4>
                            <p style="color: #666; margin: 0;">Our emergency room is open day and night, every day</p>
                        </div>
                    </li>
                </ul>
            </div>

            <div class="col-md-6 mx-auto wow fadeInRight" data-wow-delay="0.5s">
                <div style="
                    background: white;
                    padding: 40px;
                    border-radius: 8px;
                    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
                ">
                    <h3 style="color: #333; margin-bottom: 20px; font-size: 1.3rem;">Quick Service Stats</h3>
                    
                    <div style="margin-bottom: 25px;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                            <span style="color: #333; font-weight: 600;">Patient Satisfaction</span>
                            <span style="color: #0066b2; font-weight: 700;">98%</span>
                        </div>
                        <div style="background-color: #eee; height: 8px; border-radius: 4px; overflow: hidden;">
                            <div style="background-color: #0066b2; width: 98%; height: 100%;"></div>
                        </div>
                    </div>

                    <div style="margin-bottom: 25px;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                            <span style="color: #333; font-weight: 600;">Experienced Doctors</span>
                            <span style="color: #0066b2; font-weight: 700;">50+</span>
                        </div>
                        <div style="background-color: #eee; height: 8px; border-radius: 4px; overflow: hidden;">
                            <div style="background-color: #0066b2; width: 90%; height: 100%;"></div>
                        </div>
                    </div>

                    <div style="margin-bottom: 25px;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                            <span style="color: #333; font-weight: 600;">Services Available</span>
                            <span style="color: #0066b2; font-weight: 700;">15+</span>
                        </div>
                        <div style="background-color: #eee; height: 8px; border-radius: 4px; overflow: hidden;">
                            <div style="background-color: #0066b2; width: 100%; height: 100%;"></div>
                        </div>
                    </div>

                    <div style="margin-bottom: 25px;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                            <span style="color: #333; font-weight: 600;">Years of Excellence</span>
                            <span style="color: #0066b2; font-weight: 700;">10+</span>
                        </div>
                        <div style="background-color: #eee; height: 8px; border-radius: 4px; overflow: hidden;">
                            <div style="background-color: #0066b2; width: 85%; height: 100%;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA SECTION -->
<section id="services-cta" style="padding: 80px 0; background: linear-gradient(135deg, #0066b2 0%, #004f8f 100%); color: white; text-align: center;">
    <div class="container">
        <h2 style="font-size: 2rem; margin-bottom: 20px; font-weight: 700; color: white;">Ready For Better Health?</h2>
        <p style="font-size: 1.1rem; margin-bottom: 30px; opacity: 0.9; color: white;">Book your appointment or visit our services page to learn more</p>
        <a href="{{ route('frontend.doctors') }}" class="btn" style="
            display: inline-block;
            padding: 15px 40px;
            background: transparent;
            color: white;
            border: 2px solid white;
            border-radius: 4px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s;
            cursor: pointer;
            margin: 0 10px;
        " onmouseover="this.style.background='white'; this.style.color='#0066b2'" onmouseout="this.style.background='transparent'; this.style.color='white'">
            See Our Doctors
        </a>
    </div>
</section>

@endsection
