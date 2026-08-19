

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
                        <li class="breadcrumb-item active" aria-current="page">Our Staff</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- PAGE TITLE WITH BANNER -->
<section class="page-title" style="padding: 0; background-color: #f9f9f9; text-align: center; position: relative; min-height: 400px; display: flex; align-items: center; justify-content: center; background-image: url('<?php echo e(asset('frontend/assets/images/doctors_banner.jpg')); ?>'); background-size: cover; background-position: center; background-attachment: fixed;">
    <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0, 102, 178, 0.7);"></div>
    <div class="container" style="position: relative; z-index: 1;">
        <h1 style="color: white; font-size: 3rem; margin: 0; font-weight: 700;">Our Staff</h1>
        <p style="color: rgba(255,255,255,0.9); font-size: 1.3rem; margin: 20px 0 0 0;">Dedicated healthcare professionals working together for your care</p>
    </div>
</section>

<!-- DOCTORS SECTION -->
<section id="team" style="padding: 80px 0; background-color: #fff;">
    <div class="container">

        <!-- Section Title -->
        <div class="row" style="text-align: center; margin-bottom: 60px;">
            <div class="col-md-12">
                <h2 style="color: #333; font-size: 2.5rem; margin-bottom: 20px; font-weight: 700;">Meet Our Medical Staff</h2>
                <p style="color: #666; font-size: 1.1rem; max-width: 600px; margin: 0 auto; line-height: 1.8;">
                    Our team of highly qualified and experienced professionals is committed to providing excellent medical care and patient satisfaction.
                </p>
            </div>
        </div>

        <!-- Doctors Grid -->
        <div class="row">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($doctors && count($doctors) > 0): ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $doctors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doctor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-md-4 col-sm-6" style="margin-bottom: 40px;">
                    <div style="background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); transition: all 0.3s ease; text-align: center;" onmouseover="this.style.boxShadow='0 8px 25px rgba(0,0,0,0.15)'; this.style.transform='translateY(-5px)'" onmouseout="this.style.boxShadow='0 2px 10px rgba(0,0,0,0.1)'; this.style.transform='translateY(0)'">
                        
                        <!-- Doctor Image -->
                        <div style="position: relative; height: 300px; overflow: hidden; background-color: #f0f0f0; display: flex; align-items: center; justify-content: center;">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($doctor->image): ?>
                                <img src="<?php echo e(asset('storage/' . $doctor->image)); ?>" alt="<?php echo e($doctor->name); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                            <?php else: ?>
                                <div style="width: 100%; height: 100%; background: linear-gradient(135deg, #0066b2 0%, #004f8f 100%); display: flex; align-items: center; justify-content: center;">
                                    <i class="fa fa-user-md" style="font-size: 5rem; color: white; opacity: 0.8;"></i>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <!-- Hover Overlay -->
                            <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0, 102, 178, 0.85); opacity: 0; display: flex; align-items: center; justify-content: center; transition: opacity 0.3s;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0'">
                                <div style="text-align: center;">
                                    <div style="margin-bottom: 15px;">
                                        <a href="mailto:<?php echo e($doctor->email); ?>" style="display: inline-block; width: 45px; height: 45px; background: white; color: #0066b2; border-radius: 50%; text-align: center; line-height: 45px; text-decoration: none; margin: 0 8px; transition: all 0.3s;" onmouseover="this.style.backgroundColor='#0066b2'; this.style.color='white'" onmouseout="this.style.backgroundColor='white'; this.style.color='#0066b2'">
                                            <i class="fa fa-envelope"></i>
                                        </a>
                                        <a href="tel:<?php echo e($doctor->phone); ?>" style="display: inline-block; width: 45px; height: 45px; background: white; color: #0066b2; border-radius: 50%; text-align: center; line-height: 45px; text-decoration: none; margin: 0 8px; transition: all 0.3s;" onmouseover="this.style.backgroundColor='#0066b2'; this.style.color='white'" onmouseout="this.style.backgroundColor='white'; this.style.color='#0066b2'">
                                            <i class="fa fa-phone"></i>
                                        </a>
                                    </div>
                                    <p style="color: white; margin: 0;">Contact this doctor</p>
                                </div>
                            </div>
                        </div>

                        <!-- Doctor Info -->
                        <div style="padding: 30px;">
                            <h3 style="color: #333; font-size: 1.3rem; margin-bottom: 8px; font-weight: 700;">
                                <?php echo e(Str::startsWith($doctor->name, 'Dr.') ? $doctor->name : 'Dr. ' . $doctor->name); ?>

                            </h3>
                            <p style="color: #0066b2; font-size: 1rem; font-weight: 600; margin-bottom: 15px;">
                                <?php echo e($doctor->specialization ?? 'Medical Professional'); ?>

                            </p>
                            <p style="color: #666; line-height: 1.6; font-size: 0.95rem;">
                                <?php echo e(Str::limit($doctor->biography ?? 'Dedicated medical professional with years of experience in healthcare.', 120)); ?>

                            </p>
                        </div>

                        <!-- Action Buttons -->
                        <div style="padding: 0 30px 30px;">
                            <a href="tel:<?php echo e($doctor->phone); ?>" style="
                                display: inline-block;
                                padding: 10px 25px;
                                background: #0066b2;
                                color: white;
                                border: none;
                                border-radius: 4px;
                                text-decoration: none;
                                font-weight: 600;
                                font-size: 0.9rem;
                                transition: all 0.3s;
                                margin-top: 10px;
                            " onmouseover="this.style.backgroundColor='#004f8f'" onmouseout="this.style.backgroundColor='#0066b2'">
                                <i class="fa fa-phone" style="margin-right: 8px;"></i>Call Now
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php else: ?>
                <!-- No Doctors Message -->
                <div class="col-md-12">
                    <div style="text-align: center; padding: 60px 20px; background: #f9f9f9; border-radius: 8px;">
                        <i class="fa fa-user-md" style="font-size: 4rem; color: #0066b2; opacity: 0.5; margin-bottom: 20px; display: block;"></i>
                        <h3 style="color: #666; margin-bottom: 10px;">No doctors available at the moment</h3>
                        <p style="color: #999;">Our medical team is being updated. Please check back soon.</p>
                    </div>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
</section>

<!-- SPECIALIZATIONS SECTION -->
<section style="padding: 80px 0; background-color: #f9f9f9;">
    <div class="container">
        <div class="row" style="text-align: center; margin-bottom: 50px;">
            <div class="col-md-12">
                <h2 style="color: #333; font-size: 2.5rem; margin-bottom: 20px; font-weight: 700;">Medical Specializations</h2>
                <p style="color: #666; font-size: 1.1rem; max-width: 600px; margin: 0 auto;">
                    We offer a wide range of medical specializations to meet all your healthcare needs
                </p>
            </div>
        </div>

        <div class="row" style="display: flex; flex-wrap: wrap;">
            <div class="col-md-4 col-sm-6" style="margin-bottom: 30px; display: flex;">
                <div style="background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); transition: all 0.3s; width: 100%; display: flex; flex-direction: column; align-items: center;" onmouseover="this.style.boxShadow='0 8px 20px rgba(0,0,0,0.1)'; this.style.transform='translateY(-3px)'" onmouseout="this.style.boxShadow='0 2px 10px rgba(0,0,0,0.05)'; this.style.transform='translateY(0)'">
                    <div style="text-align: center; margin-bottom: 20px;">
                        <i class="fa fa-heart" style="font-size: 3rem; color: #0066b2;"></i>
                    </div>
                    <h4 style="color: #333; font-size: 1.2rem; margin-bottom: 10px; font-weight: 700; text-align: center;">Cardiology</h4>
                    <p style="color: #666; text-align: center; line-height: 1.6;">Heart and cardiovascular disease treatment by expert cardiologists.</p>
                </div>
            </div>

            <div class="col-md-4 col-sm-6" style="margin-bottom: 30px; display: flex;">
                <div style="background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); transition: all 0.3s; width: 100%; display: flex; flex-direction: column; align-items: center;" onmouseover="this.style.boxShadow='0 8px 20px rgba(0,0,0,0.1)'; this.style.transform='translateY(-3px)'" onmouseout="this.style.boxShadow='0 2px 10px rgba(0,0,0,0.05)'; this.style.transform='translateY(0)'">
                    <div style="text-align: center; margin-bottom: 20px;">
                        <i class="fa fa-eye" style="font-size: 3rem; color: #0066b2;"></i>
                    </div>
                    <h4 style="color: #333; font-size: 1.2rem; margin-bottom: 10px; font-weight: 700; text-align: center;">Ophthalmology</h4>
                    <p style="color: #666; text-align: center; line-height: 1.6;">Eye care and vision correction services with advanced diagnostics.</p>
                </div>
            </div>

            <div class="col-md-4 col-sm-6" style="margin-bottom: 30px; display: flex;">
                <div style="background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); transition: all 0.3s; width: 100%; display: flex; flex-direction: column; align-items: center;" onmouseover="this.style.boxShadow='0 8px 20px rgba(0,0,0,0.1)'; this.style.transform='translateY(-3px)'" onmouseout="this.style.boxShadow='0 2px 10px rgba(0,0,0,0.05)'; this.style.transform='translateY(0)'">
                    <div style="text-align: center; margin-bottom: 20px;">
                        <i class="fa fa-bone" style="font-size: 3rem; color: #0066b2;"></i>
                    </div>
                    <h4 style="color: #333; font-size: 1.2rem; margin-bottom: 10px; font-weight: 700; text-align: center;">Orthopedics</h4>
                    <p style="color: #666; text-align: center; line-height: 1.6;">Bone and joint disorders treatment and surgical interventions.</p>
                </div>
            </div>

            <div class="col-md-4 col-sm-6" style="margin-bottom: 30px; display: flex;">
                <div style="background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); transition: all 0.3s; width: 100%; display: flex; flex-direction: column; align-items: center;" onmouseover="this.style.boxShadow='0 8px 20px rgba(0,0,0,0.1)'; this.style.transform='translateY(-3px)'" onmouseout="this.style.boxShadow='0 2px 10px rgba(0,0,0,0.05)'; this.style.transform='translateY(0)'">
                    <div style="text-align: center; margin-bottom: 20px;">
                        <i class="fa fa-brain" style="font-size: 3rem; color: #0066b2;"></i>
                    </div>
                    <h4 style="color: #333; font-size: 1.2rem; margin-bottom: 10px; font-weight: 700; text-align: center;">Psychiatry</h4>
                    <p style="color: #666; text-align: center; line-height: 1.6;">Mental health and neurological disorder treatment and counseling.</p>
                </div>
            </div>

            <div class="col-md-4 col-sm-6" style="margin-bottom: 30px; display: flex;">
                <div style="background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); transition: all 0.3s; width: 100%; display: flex; flex-direction: column; align-items: center;" onmouseover="this.style.boxShadow='0 8px 20px rgba(0,0,0,0.1)'; this.style.transform='translateY(-3px)'" onmouseout="this.style.boxShadow='0 2px 10px rgba(0,0,0,0.05)'; this.style.transform='translateY(0)'">
                    <div style="text-align: center; margin-bottom: 20px;">
                        <i class="fa fa-teeth" style="font-size: 3rem; color: #0066b2;"></i>
                    </div>
                    <h4 style="color: #333; font-size: 1.2rem; margin-bottom: 10px; font-weight: 700; text-align: center;">Dentistry</h4>
                    <p style="color: #666; text-align: center; line-height: 1.6;">Comprehensive dental care and cosmetic dentistry services.</p>
                </div>
            </div>

            <div class="col-md-4 col-sm-6" style="margin-bottom: 30px; display: flex;">
                <div style="background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); transition: all 0.3s; width: 100%; display: flex; flex-direction: column; align-items: center;" onmouseover="this.style.boxShadow='0 8px 20px rgba(0,0,0,0.1)'; this.style.transform='translateY(-3px)'" onmouseout="this.style.boxShadow='0 2px 10px rgba(0,0,0,0.05)'; this.style.transform='translateY(0)'">
                    <div style="text-align: center; margin-bottom: 20px;">
                        <i class="fa fa-shield" style="font-size: 3rem; color: #0066b2;"></i>
                    </div>
                    <h4 style="color: #333; font-size: 1.2rem; margin-bottom: 10px; font-weight: 700; text-align: center;">Immunology</h4>
                    <p style="color: #666; text-align: center; line-height: 1.6;">Immune system disorders and allergy treatment with advanced care.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA SECTION -->
<section style="padding: 60px 0; background: linear-gradient(135deg, #0066b2 0%, #004f8f 100%); text-align: center;">
    <div class="container">
        <h2 style="color: white; font-size: 2rem; margin-bottom: 20px; font-weight: 700;">Ready to Schedule an Appointment?</h2>
        <p style="color: rgba(255,255,255,0.9); font-size: 1.1rem; margin-bottom: 30px;">
            Book your consultation with one of our expert doctors today
        </p>
        <a href="<?php echo e(route('frontend.appointment')); ?>" class="smoothScroll" style="
            display: inline-block;
            padding: 14px 45px;
            background: white;
            color: #0066b2;
            border: none;
            border-radius: 4px;
            text-decoration: none;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s;
        " onmouseover="this.style.backgroundColor='#f0f0f0'" onmouseout="this.style.backgroundColor='white'">
            <i class="fa fa-calendar" style="margin-right: 8px;"></i>Book an Appointment
        </a>
    </div>
</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.home.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views\frontend\home\doctors.blade.php ENDPATH**/ ?>