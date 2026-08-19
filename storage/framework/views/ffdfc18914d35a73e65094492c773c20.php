

<?php $__env->startSection('content'); ?>

<?php echo $__env->make('frontend.home.layouts.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('frontend.home.layouts.menu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<!-- Breadcrumb -->
<section class="breadcrumb-section" style="background-color: #f5f5f5; padding: 20px 0; margin-top: 20px;">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb" style="background: transparent; margin-bottom: 0;">
                <li class="breadcrumb-item"><a href="<?php echo e(route('frontend.home')); ?>" style="color: #0066b2;">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Doctors</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Page Header -->
<section style="padding: 40px 0; background: linear-gradient(135deg, #0066b2 0%, #004f8f 100%); color: white; text-align: center;">
    <div class="container">
        <h1 style="font-size: 2.5rem; margin: 0; font-weight: 700;">
            <i class="fa fa-stethoscope"></i> Our Doctors
        </h1>
        <p style="margin: 15px 0 0 0; font-size: 1.1rem; opacity: 0.9;">
            Meet our team of experienced medical professionals
        </p>
    </div>
</section>

<!-- Doctors Section -->
<section style="padding: 60px 0; background: white;">
    <div class="container">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($doctors->count() > 0): ?>
            <div class="row">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $doctors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doctor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-md-4 col-sm-6 col-xs-12" style="margin-bottom: 40px;">
                        <div style="
                            background: white;
                            text-align: center;
                            border-radius: 8px;
                            overflow: hidden;
                            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
                            transition: all 0.3s ease;
                            border: 1px solid #eee;
                        " class="doctor-card" onmouseover="this.style.boxShadow='0 8px 20px rgba(0,0,0,0.15)'; this.style.transform='translateY(-5px)'" onmouseout="this.style.boxShadow='0 2px 8px rgba(0,0,0,0.1)'; this.style.transform='translateY(0)'">
                            
                            <!-- Doctor Image -->
                            <div style="
                                position: relative;
                                width: 100%;
                                height: 250px;
                                background: linear-gradient(135deg, #0066b2 0%, #004f8f 100%);
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                overflow: hidden;
                            ">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($doctor->image): ?>
                                    <img src="<?php echo e(asset('storage/' . $doctor->image)); ?>" alt="<?php echo e($doctor->name); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                <?php else: ?>
                                    <i class="fa fa-user-md" style="font-size: 5rem; color: white; opacity: 0.5;"></i>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <!-- Doctor Info -->
                            <div style="padding: 25px;">
                                <!-- Name -->
                                <h4 style="color: #333; margin: 0 0 8px 0; font-size: 1.2rem; font-weight: 700;">
                                    <?php echo e($doctor->name); ?>

                                </h4>

                                <!-- Specialization -->
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($doctor->specialization): ?>
                                    <p style="color: #0066b2; font-size: 0.95rem; margin: 0 0 15px 0; font-weight: 600;">
                                        <?php echo e($doctor->specialization); ?>

                                    </p>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                <!-- Bio -->
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($doctor->bio): ?>
                                    <p style="color: #666; font-size: 0.9rem; margin: 0 0 20px 0; line-height: 1.5;">
                                        <?php echo e(Str::limit($doctor->bio, 120)); ?>

                                    </p>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                <!-- Contact Info -->
                                <div style="border-top: 1px solid #eee; padding-top: 20px; margin-top: 20px;">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($doctor->email): ?>
                                        <p style="color: #666; font-size: 0.9rem; margin: 8px 0;">
                                            <i class="fa fa-envelope" style="color: #0066b2; margin-right: 8px;"></i>
                                            <a href="mailto:<?php echo e($doctor->email); ?>" style="color: #0066b2; text-decoration: none;">
                                                <?php echo e($doctor->email); ?>

                                            </a>
                                        </p>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($doctor->phone): ?>
                                        <p style="color: #666; font-size: 0.9rem; margin: 8px 0;">
                                            <i class="fa fa-phone" style="color: #0066b2; margin-right: 8px;"></i>
                                            <a href="tel:<?php echo e($doctor->phone); ?>" style="color: #0066b2; text-decoration: none;">
                                                <?php echo e($doctor->phone); ?>

                                            </a>
                                        </p>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>

                                <!-- Action Buttons -->
                                <div style="margin-top: 20px; display: flex; gap: 10px;">
                                    <button style="
                                        flex: 1;
                                        padding: 12px;
                                        background: #0066b2;
                                        color: white;
                                        border: none;
                                        border-radius: 4px;
                                        cursor: pointer;
                                        font-weight: 600;
                                        transition: background 0.3s;
                                    " onmouseover="this.style.background='#004f8f'" onmouseout="this.style.background='#0066b2'">
                                        <i class="fa fa-calendar"></i> Appointment
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        <?php else: ?>
            <div style="text-align: center; padding: 60px 20px;">
                <i class="fa fa-user-md" style="font-size: 3rem; color: #ccc; margin-bottom: 20px; display: block;"></i>
                <h4 style="color: #666;">No Doctors Found</h4>
                <p style="color: #999;">Our doctor list will be updated soon.</p>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</section>

<!-- Appointment CTA Section -->
<section style="padding: 60px 0; background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%); color: white; text-align: center;">
    <div class="container">
        <h3 style="font-size: 1.8rem; margin: 0 0 15px 0; font-weight: 700;">
            <i class="fa fa-calendar"></i> Ready to Make an Appointment?
        </h3>
        <p style="font-size: 1.1rem; margin-bottom: 25px; opacity: 0.9;">
            Book a consultation with any of our experienced doctors
        </p>
        <a href="#appointment" class="btn" style="
            display: inline-block;
            padding: 15px 40px;
            background: white;
            color: #f39c12;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 700;
            text-decoration: none;
            transition: transform 0.3s;
        " onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
            Book Now
        </a>
    </div>
</section>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('extra-head'); ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
    .doctor-card {
        transition-property: all;
        transition-duration: 0.3s;
        transition-timing-function: ease;
    }
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.home.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views\frontend\doctors\list.blade.php ENDPATH**/ ?>