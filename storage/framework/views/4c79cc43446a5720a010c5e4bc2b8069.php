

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
                        <li class="breadcrumb-item active" aria-current="page" style="color: #666;">About Us</li>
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
        <h1 style="color: white; font-size: 3rem; margin: 0; font-weight: 700;">About SDCGH</h1>
        <p style="color: rgba(255,255,255,0.9); font-size: 1.3rem; margin: 20px 0 0 0;">Caring for Your Health Since Day One</p>
    </div>
</section>

<!-- ABOUT OVERVIEW SECTION -->
<section id="about-overview" style="padding: 80px 0;">
    <div class="container">
        <div class="row">
            <!-- About Content -->
            <div class="col-md-6 wow fadeInLeft" data-wow-delay="0.4s" style="margin-bottom: 40px;">
                <h2 style="color: #333; font-size: 2rem; margin-bottom: 25px; font-weight: 700;"><?php echo e($content->company_name ?? 'Welcome to SDCGH Pharmacy'); ?></h2>
                
                <p style="color: #666; line-height: 1.8; margin-bottom: 20px; font-size: 1rem;">
                    <?php echo e($content->company_overview ?? 'At SDCGH Pharmacy, we are committed to delivering exceptional healthcare services and pharmaceutical solutions to our community. With years of experience and dedication, we have become a trusted name in healthcare excellence.'); ?>

                </p>
                
                <p style="color: #666; line-height: 1.8; margin-bottom: 20px; font-size: 1rem;">
                    <?php echo e($content->mission ?? 'Our mission is to provide quality pharmaceutical products, expert medical guidance, and compassionate healthcare services that improve the quality of life for our patients. We believe that good health is fundamental to happiness and success.'); ?>

                </p>

                <p style="color: #666; line-height: 1.8; margin-bottom: 30px; font-size: 1rem;">
                    <?php echo e($content->description ?? 'We combine traditional healthcare practices with modern technology to ensure our patients receive the best care possible. Our team of experienced professionals is dedicated to your wellness journey.'); ?>

                </p>

                <div style="display: flex; gap: 30px;">
                    <div>
                        <h4 style="color: #0066b2; font-size: 2rem; font-weight: 700; margin: 0;">15+</h4>
                        <p style="color: #666; margin: 5px 0 0 0;">Services</p>
                    </div>
                    <div>
                        <h4 style="color: #0066b2; font-size: 2rem; font-weight: 700; margin: 0;">50+</h4>
                        <p style="color: #666; margin: 5px 0 0 0;">Doctors</p>
                    </div>
                    <div>
                        <h4 style="color: #0066b2; font-size: 2rem; font-weight: 700; margin: 0;">10K+</h4>
                        <p style="color: #666; margin: 5px 0 0 0;">Patients</p>
                    </div>
                </div>
            </div>

            <!-- About Image -->
            <div class="col-md-6 wow fadeInRight" data-wow-delay="0.6s">
                <div style="
                    text-align: center;
                    min-height: 400px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                ">
                    <div>
                        <img src="<?php echo e(assetImage(readConfig('site_logo'))); ?>" alt="<?php echo e(readConfig('site_name')); ?>" style="max-width: 220px; width: 100%; height: auto; margin-bottom: 20px;">
                        <p style="color: #0066b2; font-size: 1.2rem; font-weight: 600; margin: 0;">Your Health, Our Priority</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- MISSION & VISION -->
<section id="mission-vision" style="padding: 80px 0; background-color: #f9f9f9;">
    <div class="container">
        <div class="row">
            <div class="col-md-6 wow fadeInUp" data-wow-delay="0.3s" style="margin-bottom: 40px;">
                <div style="
                    background: white;
                    padding: 40px;
                    border-radius: 8px;
                    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                ">
                    <h3 style="color: #0066b2; font-size: 1.5rem; margin-bottom: 20px; display: flex; align-items: center;">
                        <i class="fa fa-bullseye" style="margin-right: 15px; font-size: 1.8rem;"></i>
                        Our Mission
                    </h3>
                    <p style="color: #666; line-height: 1.8; margin: 0;">
                        <?php echo e($content->mission ?? 'To provide accessible, affordable, and high-quality pharmaceutical and healthcare services that promote the well-being and quality of life of our patients and communities. We strive to be the most trusted healthcare provider through excellence, innovation, and compassionate care.'); ?>

                    </p>
                </div>
            </div>

            <div class="col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                <div style="
                    background: white;
                    padding: 40px;
                    border-radius: 8px;
                    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                ">
                    <h3 style="color: #0066b2; font-size: 1.5rem; margin-bottom: 20px; display: flex; align-items: center;">
                        <i class="fa fa-eye" style="margin-right: 15px; font-size: 1.8rem;"></i>
                        Our Vision
                    </h3>
                    <p style="color: #666; line-height: 1.8; margin: 0;">
                        <?php echo e($content->vision ?? 'To be the leading healthcare institution recognized for our commitment to patient care, innovation, and community health. We envision a future where quality healthcare is accessible to everyone in our community, improving lives and creating healthier communities.'); ?>

                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- OUR VALUES -->
<section id="our-values" style="padding: 80px 0;">
    <div class="container">
        <div class="row" style="margin-bottom: 50px;">
            <div class="col-md-12 text-center wow fadeInUp" data-wow-delay="0.3s">
                <h2 style="color: #333; font-size: 2rem; margin-bottom: 20px; font-weight: 700;">Our Core Values</h2>
                <p style="color: #666; font-size: 1rem; max-width: 600px; margin: 0 auto;">
                    These principles guide every decision we make and every action we take
                </p>
            </div>
        </div>

        <div class="row">
            <div class="col-md-3 col-sm-6" style="margin-bottom: 30px;">
                <div class="value-box wow fadeInUp" data-wow-delay="0.4s" style="
                    background: white;
                    padding: 30px;
                    border-radius: 8px;
                    text-align: center;
                    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                    transition: all 0.3s ease;
                " onmouseover="this.style.boxShadow='0 8px 25px rgba(0,0,0,0.15)'; this.style.transform='translateY(-5px)'" onmouseout="this.style.boxShadow='0 2px 10px rgba(0,0,0,0.1)'; this.style.transform='translateY(0)'">
                    <i class="fa fa-heart" style="font-size: 2.5rem; color: #e74c3c; margin-bottom: 15px; display: block;"></i>
                    <h4 style="color: #333; margin: 0 0 10px 0;">Compassion</h4>
                    <p style="color: #666; font-size: 0.9rem; margin: 0;">We care deeply about our patients and their families</p>
                </div>
            </div>

            <div class="col-md-3 col-sm-6" style="margin-bottom: 30px;">
                <div class="value-box wow fadeInUp" data-wow-delay="0.6s" style="
                    background: white;
                    padding: 30px;
                    border-radius: 8px;
                    text-align: center;
                    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                    transition: all 0.3s ease;
                " onmouseover="this.style.boxShadow='0 8px 25px rgba(0,0,0,0.15)'; this.style.transform='translateY(-5px)'" onmouseout="this.style.boxShadow='0 2px 10px rgba(0,0,0,0.1)'; this.style.transform='translateY(0)'">
                    <i class="fa fa-shield" style="font-size: 2.5rem; color: #2980b9; margin-bottom: 15px; display: block;"></i>
                    <h4 style="color: #333; margin: 0 0 10px 0;">Integrity</h4>
                    <p style="color: #666; font-size: 0.9rem; margin: 0;">We maintain the highest ethical standards in all dealings</p>
                </div>
            </div>

            <div class="col-md-3 col-sm-6" style="margin-bottom: 30px;">
                <div class="value-box wow fadeInUp" data-wow-delay="0.8s" style="
                    background: white;
                    padding: 30px;
                    border-radius: 8px;
                    text-align: center;
                    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                    transition: all 0.3s ease;
                " onmouseover="this.style.boxShadow='0 8px 25px rgba(0,0,0,0.15)'; this.style.transform='translateY(-5px)'" onmouseout="this.style.boxShadow='0 2px 10px rgba(0,0,0,0.1)'; this.style.transform='translateY(0)'">
                    <i class="fa fa-lightbulb-o" style="font-size: 2.5rem; color: #f39c12; margin-bottom: 15px; display: block;"></i>
                    <h4 style="color: #333; margin: 0 0 10px 0;">Excellence</h4>
                    <p style="color: #666; font-size: 0.9rem; margin: 0;">We pursue excellence in everything we do</p>
                </div>
            </div>

            <div class="col-md-3 col-sm-6" style="margin-bottom: 30px;">
                <div class="value-box wow fadeInUp" data-wow-delay="1.0s" style="
                    background: white;
                    padding: 30px;
                    border-radius: 8px;
                    text-align: center;
                    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                    transition: all 0.3s ease;
                " onmouseover="this.style.boxShadow='0 8px 25px rgba(0,0,0,0.15)'; this.style.transform='translateY(-5px)'" onmouseout="this.style.boxShadow='0 2px 10px rgba(0,0,0,0.1)'; this.style.transform='translateY(0)'">
                    <i class="fa fa-users" style="font-size: 2.5rem; color: #27ae60; margin-bottom: 15px; display: block;"></i>
                    <h4 style="color: #333; margin: 0 0 10px 0;">Collaboration</h4>
                    <p style="color: #666; font-size: 0.9rem; margin: 0;">We work together for better patient outcomes</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- OUR LOCATIONS -->
<section id="our-locations" style="padding: 80px 0; background-color: #f9f9f9;">
    <div class="container">
        <div class="row" style="margin-bottom: 50px;">
            <div class="col-md-12 text-center wow fadeInUp" data-wow-delay="0.3s">
                <h2 style="color: #333; font-size: 2rem; margin-bottom: 20px; font-weight: 700;">Our Location</h2>
                <p style="color: #666; font-size: 1rem; max-width: 600px; margin: 0 auto;">
                    Visit us at our pharmacy location in Lingayen
                </p>
            </div>
        </div>

        <div class="row" style="display: flex; justify-content: center;">
            <div class="col-md-6 wow fadeInUp" data-wow-delay="0.4s" style="margin-bottom: 30px;">
                <div style="
                    background: white;
                    padding: 35px;
                    border-radius: 8px;
                    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                    text-align: center;
                ">
                    <h4 style="color: #333; margin-bottom: 20px; display: flex; align-items: center; justify-content: center;">
                        <i class="fa fa-map-marker" style="color: #e74c3c; margin-right: 5px;"></i>
                        Sto. Niño De Casipit Hospital and Pharmacy
                    </h4>
                    <p style="color: #666; margin-bottom: 15px;">
                        <strong>Address:</strong><br>
                        Avenida Rizal West, Brgy. Poblacion<br>
                        Lingayen, Pangasinan
                    </p>
                    <p style="color: #666; margin-bottom: 15px;">
                        <strong>Phone:</strong><br>
                        <a href="tel:+63075542661" style="color: #0066b2; text-decoration: none;">+63 (075) 542-6610</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CALL TO ACTION -->
<section id="about-cta" style="padding: 80px 0; background: linear-gradient(135deg, #0066b2 0%, #004f8f 100%); color: white; text-align: center;">
    <div class="container">
        <h2 style="font-size: 2rem; margin-bottom: 20px; font-weight: 700; color: white;">Join Our Healthcare Community</h2>
        <p style="font-size: 1.1rem; margin-bottom: 30px; opacity: 0.9; color: white;">Visit us today or schedule an appointment to experience healthcare excellence</p>
        <a href="<?php echo e(route('frontend.shop')); ?>" class="btn" style="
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
            Shop Products
        </a>
    </div>
</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.home.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views\frontend\home\about.blade.php ENDPATH**/ ?>