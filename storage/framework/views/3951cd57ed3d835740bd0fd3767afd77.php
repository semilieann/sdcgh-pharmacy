

<?php $__env->startSection('content'); ?>

<?php echo $__env->make('frontend.home.layouts.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('frontend.home.layouts.menu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<!-- BREADCRUMB -->
<section class="breadcrumb-section" style="background-color: #f5f5f5; padding: 30px 0; margin-top: 20px;">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb" style="background: transparent; margin-bottom: 0; padding: 0;">
                        <li class="breadcrumb-item"><a href="<?php echo e(route('frontend.home')); ?>" style="color: #0066b2;">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">About Us</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- PAGE TITLE WITH BANNER -->
<section class="page-title" style="padding: 0; background-color: #f9f9f9; text-align: center; position: relative; min-height: 400px; display: flex; align-items: center; justify-content: center; background-image: url('<?php echo e(asset('frontend/assets/images/about_banner.jpg')); ?>'); background-size: cover; background-position: center; background-attachment: fixed;">
    <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0, 102, 178, 0.7);"></div>
    <div class="container" style="position: relative; z-index: 1;">
        <h1 style="color: white; font-size: 3rem; margin: 0; font-weight: 700;">About Our Hospital</h1>
        <p style="color: rgba(255,255,255,0.9); font-size: 1.3rem; margin: 20px 0 0 0;">Delivering Quality Healthcare Services</p>
    </div>
</section>

<!-- ABOUT SECTION -->
<section id="about-intro" style="padding: 80px 0; background-color: #fff;">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <h2 style="color: #333; font-size: 2rem; margin-bottom: 20px; font-weight: 700;"><?php echo e($content->company_name ?? 'Welcome to SDCGH Hospital'); ?></h2>
                <p style="color: #666; line-height: 1.8; margin-bottom: 20px; font-size: 1rem;">
                    <?php echo e($content->company_overview ?? 'We are committed to providing comprehensive healthcare services with the highest standards of quality and professionalism.'); ?>

                </p>
                
                <div style="margin-top: 40px;">
                    <h3 style="color: #333; font-size: 1.5rem; margin-bottom: 15px; font-weight: 700;">Our Mission</h3>
                    <p style="color: #666; line-height: 1.8; margin-bottom: 30px;">
                        <?php echo e($content->mission ?? 'To provide accessible, high-quality healthcare services to our community with compassion and excellence.'); ?>

                    </p>
                </div>

                <div style="margin-top: 40px;">
                    <h3 style="color: #333; font-size: 1.5rem; margin-bottom: 15px; font-weight: 700;">Our Vision</h3>
                    <p style="color: #666; line-height: 1.8;">
                        <?php echo e($content->vision ?? 'To be recognized as a leading healthcare provider committed to innovation, patient satisfaction, and community health.'); ?>

                    </p>
                </div>
            </div>

            <div class="col-md-6">
                <img src="<?php echo e(asset('frontend/assets/images/about_01.jpg')); ?>" alt="Hospital" style="width: 100%; height: auto; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
            </div>
        </div>
    </div>
</section>

<!-- OUR DEPARTMENTS/SERVICES SECTION -->
<section id="departments" style="padding: 80px 0; background-color: #f9f9f9;">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center" style="margin-bottom: 60px;">
                <h2 style="color: #333; font-size: 2.5rem; margin-bottom: 10px; font-weight: 700;">Our Departments</h2>
                <div style="width: 80px; height: 4px; background: linear-gradient(to right, #0066b2, #004f8f); margin: 0 auto; border-radius: 2px;"></div>
                <p style="color: #666; font-size: 1rem; max-width: 600px; margin: 20px auto 0;">
                    We offer comprehensive services across multiple medical specialties
                </p>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 col-sm-6" style="margin-bottom: 30px;">
                <div style="background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center; transition: all 0.3s ease;" onmouseover="this.style.boxShadow='0 8px 25px rgba(0,0,0,0.15)'; this.style.transform='translateY(-5px)'" onmouseout="this.style.boxShadow='0 2px 10px rgba(0,0,0,0.1)'; this.style.transform='translateY(0)'">
                    <i class="fa fa-brain" style="font-size: 3rem; color: #0066b2; margin-bottom: 20px; display: block;"></i>
                    <h3 style="color: #333; font-size: 1.3rem; margin-bottom: 15px;">Psychiatry</h3>
                    <p style="color: #666; line-height: 1.6;">Mental health services and psychiatric care</p>
                </div>
            </div>

            <div class="col-md-4 col-sm-6" style="margin-bottom: 30px;">
                <div style="background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center; transition: all 0.3s ease;" onmouseover="this.style.boxShadow='0 8px 25px rgba(0,0,0,0.15)'; this.style.transform='translateY(-5px)'" onmouseout="this.style.boxShadow='0 2px 10px rgba(0,0,0,0.1)'; this.style.transform='translateY(0)'">
                    <i class="fa fa-eye" style="font-size: 3rem; color: #0066b2; margin-bottom: 20px; display: block;"></i>
                    <h3 style="color: #333; font-size: 1.3rem; margin-bottom: 15px;">Ophthalmology</h3>
                    <p style="color: #666; line-height: 1.6;">Eye care and vision correction services</p>
                </div>
            </div>

            <div class="col-md-4 col-sm-6" style="margin-bottom: 30px;">
                <div style="background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center; transition: all 0.3s ease;" onmouseover="this.style.boxShadow='0 8px 25px rgba(0,0,0,0.15)'; this.style.transform='translateY(-5px)'" onmouseout="this.style.boxShadow='0 2px 10px rgba(0,0,0,0.1)'; this.style.transform='translateY(0)'">
                    <i class="fa fa-heart" style="font-size: 3rem; color: #0066b2; margin-bottom: 20px; display: block;"></i>
                    <h3 style="color: #333; font-size: 1.3rem; margin-bottom: 15px;">Cardiology</h3>
                    <p style="color: #666; line-height: 1.6;">Heart and cardiovascular disease treatment</p>
                </div>
            </div>

            <div class="col-md-4 col-sm-6" style="margin-bottom: 30px;">
                <div style="background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center; transition: all 0.3s ease;" onmouseover="this.style.boxShadow='0 8px 25px rgba(0,0,0,0.15)'; this.style.transform='translateY(-5px)'" onmouseout="this.style.boxShadow='0 2px 10px rgba(0,0,0,0.1)'; this.style.transform='translateY(0)'">
                    <i class="fa fa-shield" style="font-size: 3rem; color: #0066b2; margin-bottom: 20px; display: block;"></i>
                    <h3 style="color: #333; font-size: 1.3rem; margin-bottom: 15px;">Immunology</h3>
                    <p style="color: #666; line-height: 1.6;">Immune system and allergy treatment</p>
                </div>
            </div>

            <div class="col-md-4 col-sm-6" style="margin-bottom: 30px;">
                <div style="background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center; transition: all 0.3s ease;" onmouseover="this.style.boxShadow='0 8px 25px rgba(0,0,0,0.15)'; this.style.transform='translateY(-5px)'" onmouseout="this.style.boxShadow='0 2px 10px rgba(0,0,0,0.1)'; this.style.transform='translateY(0)'">
                    <i class="fa fa-stethoscope" style="font-size: 3rem; color: #0066b2; margin-bottom: 20px; display: block;"></i>
                    <h3 style="color: #333; font-size: 1.3rem; margin-bottom: 15px;">Dentistry</h3>
                    <p style="color: #666; line-height: 1.6;">Comprehensive dental care services</p>
                </div>
            </div>

            <div class="col-md-4 col-sm-6" style="margin-bottom: 30px;">
                <div style="background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center; transition: all 0.3s ease;" onmouseover="this.style.boxShadow='0 8px 25px rgba(0,0,0,0.15)'; this.style.transform='translateY(-5px)'" onmouseout="this.style.boxShadow='0 2px 10px rgba(0,0,0,0.1)'; this.style.transform='translateY(0)'">
                    <i class="fa fa-plus" style="font-size: 3rem; color: #0066b2; margin-bottom: 20px; display: block;"></i>
                    <h3 style="color: #333; font-size: 1.3rem; margin-bottom: 15px;">Orthopedics</h3>
                    <p style="color: #666; line-height: 1.6;">Bone and joint medical services</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- OUR CENTERS/LOCATIONS SECTION -->
<section id="our-centers" style="padding: 80px 0; background-color: #fff;">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center" style="margin-bottom: 60px;">
                <h2 style="color: #333; font-size: 2.5rem; margin-bottom: 10px; font-weight: 700;">Our Medical Centers</h2>
                <div style="width: 80px; height: 4px; background: linear-gradient(to right, #0066b2, #004f8f); margin: 0 auto; border-radius: 2px;"></div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6" style="margin-bottom: 40px;">
                <div style="background: #f9f9f9; padding: 30px; border-radius: 8px;">
                    <h3 style="color: #333; font-size: 1.5rem; margin-bottom: 20px; font-weight: 700;">Manila Center</h3>
                    <p style="color: #666; line-height: 1.8; margin-bottom: 15px;">
                        <i class="fa fa-map-marker" style="color: #0066b2; margin-right: 10px;"></i>
                        1234 Medical Avenue, Manila, Philippines
                    </p>
                    <p style="color: #666; line-height: 1.8; margin-bottom: 15px;">
                        <i class="fa fa-phone" style="color: #0066b2; margin-right: 10px;"></i>
                        +63 (075) 542-6610
                    </p>
                    <p style="color: #666; line-height: 1.8;">
                        <i class="fa fa-envelope" style="color: #0066b2; margin-right: 10px;"></i>
                        <a href="mailto:manila@hospital.com" style="color: #0066b2; text-decoration: none;">manila@hospital.com</a>
                    </p>
                </div>
            </div>

            <div class="col-md-6" style="margin-bottom: 40px;">
                <div style="background: #f9f9f9; padding: 30px; border-radius: 8px;">
                    <h3 style="color: #333; font-size: 1.5rem; margin-bottom: 20px; font-weight: 700;">Davao Center</h3>
                    <p style="color: #666; line-height: 1.8; margin-bottom: 15px;">
                        <i class="fa fa-map-marker" style="color: #0066b2; margin-right: 10px;"></i>
                        5678 Health Boulevard, Davao, Philippines
                    </p>
                    <p style="color: #666; line-height: 1.8; margin-bottom: 15px;">
                        <i class="fa fa-phone" style="color: #0066b2; margin-right: 10px;"></i>
                        +63 (082) 555-1234
                    </p>
                    <p style="color: #666; line-height: 1.8;">
                        <i class="fa fa-envelope" style="color: #0066b2; margin-right: 10px;"></i>
                        <a href="mailto:davao@hospital.com" style="color: #0066b2; text-decoration: none;">davao@hospital.com</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- STATISTICS SECTION -->
<section id="statistics" style="padding: 80px 0; background: linear-gradient(135deg, #0066b2 0%, #004f8f 100%); color: white;">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-3 col-sm-6" style="margin-bottom: 40px;">
                <h3 style="font-size: 3rem; margin-bottom: 10px; font-weight: 700;">50+</h3>
                <p style="font-size: 1.1rem;">Experienced Doctors</p>
            </div>

            <div class="col-md-3 col-sm-6" style="margin-bottom: 40px;">
                <h3 style="font-size: 3rem; margin-bottom: 10px; font-weight: 700;">15+</h3>
                <p style="font-size: 1.1rem;">Medical Services</p>
            </div>

            <div class="col-md-3 col-sm-6" style="margin-bottom: 40px;">
                <h3 style="font-size: 3rem; margin-bottom: 10px; font-weight: 700;">10K+</h3>
                <p style="font-size: 1.1rem;">Satisfied Patients</p>
            </div>

            <div class="col-md-3 col-sm-6" style="margin-bottom: 40px;">
                <h3 style="font-size: 3rem; margin-bottom: 10px; font-weight: 700;">20+</h3>
                <p style="font-size: 1.1rem;">Years of Excellence</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA SECTION -->
<section id="contact-cta" style="padding: 80px 0; background-color: #f9f9f9; text-align: center;">
    <div class="container">
        <h2 style="font-size: 2rem; margin-bottom: 20px; color: #333; font-weight: 700;">Ready to Schedule an Appointment?</h2>
        <p style="font-size: 1.1rem; color: #666; margin-bottom: 30px;">Get in touch with us today and let us help you on your path to better health.</p>
        <a href="#appointment" class="btn" style="
            display: inline-block;
            padding: 15px 40px;
            background: #0066b2;
            color: white;
            border: none;
            border-radius: 4px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s;
            cursor: pointer;
            font-size: 1rem;
        " onmouseover="this.style.backgroundColor='#004f8f'" onmouseout="this.style.backgroundColor='#0066b2'">
            Book an Appointment
        </a>
    </div>
</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.home.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views\frontend\home\about-page.blade.php ENDPATH**/ ?>