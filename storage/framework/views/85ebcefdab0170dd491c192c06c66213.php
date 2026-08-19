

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
                        <li class="breadcrumb-item active" aria-current="page">Appointment</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- PAGE BANNER -->
<section style="padding: 0; position: relative; min-height: 300px; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #0066b2 0%, #004f8f 100%);">
    <div class="container" style="position: relative; z-index: 1; text-align: center;">
        <h1 style="color: white; font-size: 2.8rem; margin: 0; font-weight: 700;">Book an Appointment</h1>
        <p style="color: rgba(255,255,255,0.9); font-size: 1.2rem; margin: 15px 0 0 0;">Schedule a consultation with our expert medical team</p>
    </div>
</section>

<!-- APPOINTMENT FORM SECTION -->
<section style="padding: 80px 0; background-color: #f9f9f9;">
    <div class="container">
        <div class="row justify-content-center">

            <!-- Form -->
            <div class="col-md-8">
                <div style="background: white; padding: 50px; border-radius: 8px; box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
                    <h2 style="color: #333; font-size: 1.8rem; margin-bottom: 8px; font-weight: 700;">Appointment Details</h2>
                    <p style="color: #888; margin-bottom: 35px;">Fill in the form below and our team will confirm your appointment.</p>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
                    <div class="alert alert-success" style="background: #e8f5e9; color: #2e7d32; padding: 15px 20px; border-radius: 6px; margin-bottom: 25px; border-left: 4px solid #43a047;">
                        <i class="fa fa-check-circle" style="margin-right: 8px;"></i><?php echo e(session('success')); ?>

                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <form id="appointmentForm">
                        <?php echo csrf_field(); ?>
                        <div class="row">
                            <!-- Full Name -->
                            <div class="col-md-6" style="margin-bottom: 22px;">
                                <label style="display: block; color: #555; font-weight: 600; margin-bottom: 8px; font-size: 0.95rem;">Full Name <span style="color: #e53935;">*</span></label>
                                <input type="text" name="full_name" placeholder="Juan Dela Cruz" required style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; font-size: 0.95rem; outline: none; transition: border 0.2s;" onfocus="this.style.borderColor='#0066b2'" onblur="this.style.borderColor='#ddd'">
                            </div>

                            <!-- Phone -->
                            <div class="col-md-6" style="margin-bottom: 22px;">
                                <label style="display: block; color: #555; font-weight: 600; margin-bottom: 8px; font-size: 0.95rem;">Phone Number <span style="color: #e53935;">*</span></label>
                                <input type="tel" name="phone" placeholder="+63 9XX XXX XXXX" required style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; font-size: 0.95rem; outline: none; transition: border 0.2s;" onfocus="this.style.borderColor='#0066b2'" onblur="this.style.borderColor='#ddd'">
                            </div>

                            <!-- Email -->
                            <div class="col-md-6" style="margin-bottom: 22px;">
                                <label style="display: block; color: #555; font-weight: 600; margin-bottom: 8px; font-size: 0.95rem;">Email Address</label>
                                <input type="email" name="email" placeholder="you@email.com" style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; font-size: 0.95rem; outline: none; transition: border 0.2s;" onfocus="this.style.borderColor='#0066b2'" onblur="this.style.borderColor='#ddd'">
                            </div>

                            <!-- Preferred Date -->
                            <div class="col-md-6" style="margin-bottom: 22px;">
                                <label style="display: block; color: #555; font-weight: 600; margin-bottom: 8px; font-size: 0.95rem;">Preferred Date <span style="color: #e53935;">*</span></label>
                                <input type="date" name="preferred_date" required min="<?php echo e(date('Y-m-d')); ?>" style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; font-size: 0.95rem; outline: none; transition: border 0.2s;" onfocus="this.style.borderColor='#0066b2'" onblur="this.style.borderColor='#ddd'">
                            </div>

                            <!-- Preferred Time -->
                            <div class="col-md-6" style="margin-bottom: 22px;">
                                <label style="display: block; color: #555; font-weight: 600; margin-bottom: 8px; font-size: 0.95rem;">Preferred Time <span style="color: #e53935;">*</span></label>
                                <select name="preferred_time" required style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; font-size: 0.95rem; outline: none; background: white; transition: border 0.2s;" onfocus="this.style.borderColor='#0066b2'" onblur="this.style.borderColor='#ddd'">
                                    <option value="">-- Select Time --</option>
                                    <option value="06:00 AM">06:00 AM</option>
                                    <option value="07:00 AM">07:00 AM</option>
                                    <option value="08:00 AM">08:00 AM</option>
                                    <option value="09:00 AM">09:00 AM</option>
                                    <option value="10:00 AM">10:00 AM</option>
                                    <option value="11:00 AM">11:00 AM</option>
                                    <option value="12:00 PM">12:00 PM</option>
                                    <option value="01:00 PM">01:00 PM</option>
                                    <option value="02:00 PM">02:00 PM</option>
                                    <option value="03:00 PM">03:00 PM</option>
                                    <option value="04:00 PM">04:00 PM</option>
                                    <option value="05:00 PM">05:00 PM</option>
                                    <option value="06:00 PM">06:00 PM</option>
                                    <option value="07:00 PM">07:00 PM</option>
                                    <option value="08:00 PM">08:00 PM</option>
                                    <option value="09:00 PM">09:00 PM</option>
                                    <option value="10:00 PM">10:00 PM</option>
                                </select>
                            </div>

                            <!-- Doctor -->
                            <div class="col-md-6" style="margin-bottom: 22px;">
                                <label style="display: block; color: #555; font-weight: 600; margin-bottom: 8px; font-size: 0.95rem;">Preferred Doctor</label>
                                <select name="doctor" style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; font-size: 0.95rem; outline: none; background: white; transition: border 0.2s;" onfocus="this.style.borderColor='#0066b2'" onblur="this.style.borderColor='#ddd'">
                                    <option value="">-- Any Available Doctor --</option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $doctors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doctor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($doctor->id); ?>"><?php echo e(Str::startsWith($doctor->name, 'Dr.') ? $doctor->name : 'Dr. ' . $doctor->name); ?><?php echo e($doctor->specialization ? ' — '.$doctor->specialization : ''); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </select>
                            </div>

                            <!-- Reason / Notes -->
                            <div class="col-md-12" style="margin-bottom: 30px;">
                                <label style="display: block; color: #555; font-weight: 600; margin-bottom: 8px; font-size: 0.95rem;">Reason for Visit</label>
                                <textarea name="reason" rows="4" placeholder="Briefly describe your concern or reason for the appointment..." style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; font-size: 0.95rem; outline: none; resize: vertical; transition: border 0.2s;" onfocus="this.style.borderColor='#0066b2'" onblur="this.style.borderColor='#ddd'"></textarea>
                            </div>

                            <!-- Submit -->
                            <div class="col-md-12 text-center">
                                <button type="submit" id="submitBtn" style="
                                    display: inline-block;
                                    padding: 14px 50px;
                                    background: #0066b2;
                                    color: white;
                                    border: none;
                                    border-radius: 6px;
                                    font-size: 1rem;
                                    font-weight: 700;
                                    cursor: pointer;
                                    transition: background 0.3s;
                                " onmouseover="this.style.background='#004f8f'" onmouseout="this.style.background='#0066b2'">
                                    <i class="fa fa-calendar-check-o" style="margin-right: 8px;"></i>Submit Appointment Request
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Success message (hidden by default) -->
                    <div id="successMsg" style="display:none; text-align:center; padding: 40px 20px;">
                        <i class="fa fa-check-circle" style="font-size: 4rem; color: #43a047; margin-bottom: 20px; display: block;"></i>
                        <h3 style="color: #333; margin-bottom: 10px;">Appointment Request Sent!</h3>
                        <p style="color: #666;">Thank you! Our team will contact you to confirm your appointment schedule.</p>
                        <a href="<?php echo e(route('frontend.home')); ?>" style="display: inline-block; margin-top: 20px; padding: 12px 35px; background: #0066b2; color: white; border-radius: 6px; text-decoration: none; font-weight: 600;">Back to Home</a>
                    </div>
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
                        <span style="color: #555; line-height: 1.6;"><?php echo e(readConfig('contact_address')); ?></span>
                    </div>
                    <div style="margin-bottom: 18px; display: flex; align-items: center;">
                        <i class="fa fa-phone" style="color: #0066b2; margin-right: 12px; width: 16px;"></i>
                        <a href="tel:<?php echo e(readConfig('contact_phone')); ?>" style="color: #555; text-decoration: none;"><?php echo e(readConfig('contact_phone')); ?></a>
                    </div>
                    <div style="margin-bottom: 18px; display: flex; align-items: center;">
                        <i class="fa fa-envelope" style="color: #0066b2; margin-right: 12px; width: 16px;"></i>
                        <a href="mailto:<?php echo e(readConfig('contact_email')); ?>" style="color: #555; text-decoration: none;"><?php echo e(readConfig('contact_email')); ?></a>
                    </div>
                    <div style="display: flex; align-items: center;">
                        <i class="fa fa-clock-o" style="color: #0066b2; margin-right: 12px; width: 16px;"></i>
                        <span style="color: #555;"><?php echo e(readConfig('working_hour')); ?></span>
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

<?php $__env->startPush('script'); ?>
<script>
document.getElementById('appointmentForm').addEventListener('submit', function(e) {
    e.preventDefault();
    var btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.textContent = 'Submitting...';

    // Simulate submission — replace with real AJAX/form POST when backend is ready
    setTimeout(function() {
        document.getElementById('appointmentForm').style.display = 'none';
        document.getElementById('successMsg').style.display = 'block';
    }, 800);
});
</script>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.home.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views/frontend/home/appointment.blade.php ENDPATH**/ ?>