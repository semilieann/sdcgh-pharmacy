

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
                        <li class="breadcrumb-item active" aria-current="page">News</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- PAGE TITLE WITH BANNER -->
<section class="page-title" style="padding: 0; background-color: #f9f9f9; text-align: center; position: relative; min-height: 400px; display: flex; align-items: center; justify-content: center; background-image: url('<?php echo e(asset('frontend/assets/images/news_banner.jpg')); ?>'); background-size: cover; background-position: center; background-attachment: fixed;">
    <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0, 102, 178, 0.7);"></div>
    <div class="container" style="position: relative; z-index: 1;">
        <h1 style="color: white; font-size: 3rem; margin: 0; font-weight: 700;">Latest News & Updates</h1>
        <p style="color: rgba(255,255,255,0.9); font-size: 1.3rem; margin: 20px 0 0 0;">Stay informed with our latest healthcare news</p>
    </div>
</section>

<!-- NEWS SECTION -->
<section id="news" style="padding: 80px 0; background-color: #fff;">
    <div class="container">
        <div class="row">
            <!-- News Article 1 -->
            <div class="col-md-4 col-sm-6" style="margin-bottom: 40px;">
                <div style="background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); transition: all 0.3s ease;" onmouseover="this.style.boxShadow='0 8px 25px rgba(0,0,0,0.15)'; this.style.transform='translateY(-5px)'" onmouseout="this.style.boxShadow='0 2px 10px rgba(0,0,0,0.1)'; this.style.transform='translateY(0)'">
                    <div style="height: 250px; background: linear-gradient(135deg, #0066b2 0%, #004f8f 100%); display: flex; align-items: center; justify-content: center;">
                        <i class="fa fa-newspaper-o" style="font-size: 4rem; color: white;"></i>
                    </div>
                    <div style="padding: 25px;">
                        <p style="color: #0066b2; font-size: 0.85rem; font-weight: 600; margin: 0 0 10px 0;">March 28, 2026</p>
                        <h3 style="color: #333; font-size: 1.3rem; margin-bottom: 15px; font-weight: 700;">Advanced Medical Technology Launched</h3>
                        <p style="color: #666; line-height: 1.6; margin-bottom: 15px;">
                            SDCGH Hospital announces the introduction of cutting-edge medical diagnostic equipment to enhance patient care.
                        </p>
                        <a href="#" style="color: #0066b2; font-weight: 600; text-decoration: none;">Read More →</a>
                    </div>
                </div>
            </div>

            <!-- News Article 2 -->
            <div class="col-md-4 col-sm-6" style="margin-bottom: 40px;">
                <div style="background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); transition: all 0.3s ease;" onmouseover="this.style.boxShadow='0 8px 25px rgba(0,0,0,0.15)'; this.style.transform='translateY(-5px)'" onmouseout="this.style.boxShadow='0 2px 10px rgba(0,0,0,0.1)'; this.style.transform='translateY(0)'">
                    <div style="height: 250px; background: linear-gradient(135deg, #0066b2 0%, #004f8f 100%); display: flex; align-items: center; justify-content: center;">
                        <i class="fa fa-stethoscope" style="font-size: 4rem; color: white;"></i>
                    </div>
                    <div style="padding: 25px;">
                        <p style="color: #0066b2; font-size: 0.85rem; font-weight: 600; margin: 0 0 10px 0;">March 25, 2026</p>
                        <h3 style="color: #333; font-size: 1.3rem; margin-bottom: 15px; font-weight: 700;">New Cardiology Department Opening</h3>
                        <p style="color: #666; line-height: 1.6; margin-bottom: 15px;">
                            We're proud to open our state-of-the-art cardiology department with expert cardiologists and modern facilities.
                        </p>
                        <a href="#" style="color: #0066b2; font-weight: 600; text-decoration: none;">Read More →</a>
                    </div>
                </div>
            </div>

            <!-- News Article 3 -->
            <div class="col-md-4 col-sm-6" style="margin-bottom: 40px;">
                <div style="background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); transition: all 0.3s ease;" onmouseover="this.style.boxShadow='0 8px 25px rgba(0,0,0,0.15)'; this.style.transform='translateY(-5px)'" onmouseout="this.style.boxShadow='0 2px 10px rgba(0,0,0,0.1)'; this.style.transform='translateY(0)'">
                    <div style="height: 250px; background: linear-gradient(135deg, #0066b2 0%, #004f8f 100%); display: flex; align-items: center; justify-content: center;">
                        <i class="fa fa-heart" style="font-size: 4rem; color: white;"></i>
                    </div>
                    <div style="padding: 25px;">
                        <p style="color: #0066b2; font-size: 0.85rem; font-weight: 600; margin: 0 0 10px 0;">March 20, 2026</p>
                        <h3 style="color: #333; font-size: 1.3rem; margin-bottom: 15px; font-weight: 700;">Community Health Awareness Program</h3>
                        <p style="color: #666; line-height: 1.6; margin-bottom: 15px;">
                            SDCGH Hospital launches a comprehensive community health awareness initiative promoting preventive care.
                        </p>
                        <a href="#" style="color: #0066b2; font-weight: 600; text-decoration: none;">Read More →</a>
                    </div>
                </div>
            </div>

            <!-- News Article 4 -->
            <div class="col-md-4 col-sm-6" style="margin-bottom: 40px;">
                <div style="background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); transition: all 0.3s ease;" onmouseover="this.style.boxShadow='0 8px 25px rgba(0,0,0,0.15)'; this.style.transform='translateY(-5px)'" onmouseout="this.style.boxShadow='0 2px 10px rgba(0,0,0,0.1)'; this.style.transform='translateY(0)'">
                    <div style="height: 250px; background: linear-gradient(135deg, #0066b2 0%, #004f8f 100%); display: flex; align-items: center; justify-content: center;">
                        <i class="fa fa-graduation-cap" style="font-size: 4rem; color: white;"></i>
                    </div>
                    <div style="padding: 25px;">
                        <p style="color: #0066b2; font-size: 0.85rem; font-weight: 600; margin: 0 0 10px 0;">March 15, 2026</p>
                        <h3 style="color: #333; font-size: 1.3rem; margin-bottom: 15px; font-weight: 700;">Medical Training Program Accreditation</h3>
                        <p style="color: #666; line-height: 1.6; margin-bottom: 15px;">
                            Our medical training program receives international accreditation, enhancing education standards for healthcare professionals.
                        </p>
                        <a href="#" style="color: #0066b2; font-weight: 600; text-decoration: none;">Read More →</a>
                    </div>
                </div>
            </div>

            <!-- News Article 5 -->
            <div class="col-md-4 col-sm-6" style="margin-bottom: 40px;">
                <div style="background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); transition: all 0.3s ease;" onmouseover="this.style.boxShadow='0 8px 25px rgba(0,0,0,0.15)'; this.style.transform='translateY(-5px)'" onmouseout="this.style.boxShadow='0 2px 10px rgba(0,0,0,0.1)'; this.style.transform='translateY(0)'">
                    <div style="height: 250px; background: linear-gradient(135deg, #0066b2 0%, #004f8f 100%); display: flex; align-items: center; justify-content: center;">
                        <i class="fa fa-flask" style="font-size: 4rem; color: white;"></i>
                    </div>
                    <div style="padding: 25px;">
                        <p style="color: #0066b2; font-size: 0.85rem; font-weight: 600; margin: 0 0 10px 0;">March 10, 2026</p>
                        <h3 style="color: #333; font-size: 1.3rem; margin-bottom: 15px; font-weight: 700;">Enhanced Laboratory Services</h3>
                        <p style="color: #666; line-height: 1.6; margin-bottom: 15px;">
                            New advanced laboratory testing capabilities now available for faster and more accurate diagnostic results.
                        </p>
                        <a href="#" style="color: #0066b2; font-weight: 600; text-decoration: none;">Read More →</a>
                    </div>
                </div>
            </div>

            <!-- News Article 6 -->
            <div class="col-md-4 col-sm-6" style="margin-bottom: 40px;">
                <div style="background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); transition: all 0.3s ease;" onmouseover="this.style.boxShadow='0 8px 25px rgba(0,0,0,0.15)'; this.style.transform='translateY(-5px)'" onmouseout="this.style.boxShadow='0 2px 10px rgba(0,0,0,0.1)'; this.style.transform='translateY(0)'">
                    <div style="height: 250px; background: linear-gradient(135deg, #0066b2 0%, #004f8f 100%); display: flex; align-items: center; justify-content: center;">
                        <i class="fa fa-ambulance" style="font-size: 4rem; color: white;"></i>
                    </div>
                    <div style="padding: 25px;">
                        <p style="color: #0066b2; font-size: 0.85rem; font-weight: 600; margin: 0 0 10px 0;">March 05, 2026</p>
                        <h3 style="color: #333; font-size: 1.3rem; margin-bottom: 15px; font-weight: 700;">24/7 Emergency Services Expansion</h3>
                        <p style="color: #666; line-height: 1.6; margin-bottom: 15px;">
                            SDCGH Hospital expands emergency services with additional ambulances and dedicated emergency response teams.
                        </p>
                        <a href="#" style="color: #0066b2; font-weight: 600; text-decoration: none;">Read More →</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PAGINATION -->
<section style="padding: 40px 0; text-align: center; background-color: #f9f9f9;">
    <div class="container">
        <ul style="list-style: none; padding: 0; margin: 0; display: inline-flex; gap: 10px;">
            <li><a href="#" style="display: inline-block; padding: 10px 15px; background: #0066b2; color: white; border-radius: 4px; text-decoration: none; font-weight: 600;">1</a></li>
            <li><a href="#" style="display: inline-block; padding: 10px 15px; background: #f0f0f0; color: #333; border-radius: 4px; text-decoration: none; font-weight: 600;">2</a></li>
            <li><a href="#" style="display: inline-block; padding: 10px 15px; background: #f0f0f0; color: #333; border-radius: 4px; text-decoration: none; font-weight: 600;">→</a></li>
        </ul>
    </div>
</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.home.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views\frontend\home\news.blade.php ENDPATH**/ ?>