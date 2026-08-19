<section id="team" data-stellar-background-ratio="1">
    <div class="container">
         <div class="row">

              <div class="col-md-6 col-sm-6">
                   <div class="about-info">
                        <h2 class="wow fadeInUp" data-wow-delay="0.1s">Our Doctors</h2>
                   </div>
              </div>

              <div class="clearfix"></div>

              <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $doctors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doctor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                   <div class="col-md-4 col-sm-6">
                        <div class="team-thumb wow fadeInUp" data-wow-delay="0.2s">
                             <img src="<?php echo e($doctor->image ? asset('storage/' . $doctor->image) : asset('frontend/assets/images/team_1.jpg')); ?>" class="img-responsive" alt="<?php echo e($doctor->name); ?>">

                                  <div class="team-info">
                                       <h3><?php echo e($doctor->name); ?></h3>
                                       <p><?php echo e($doctor->specialization); ?></p>
                                       <div class="team-contact-info">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($doctor->phone): ?>
                                                 <p><i class="fa fa-phone"></i> <?php echo e($doctor->phone); ?></p>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($doctor->email): ?>
                                                 <p><i class="fa fa-envelope-o"></i> <a href="mailto:<?php echo e($doctor->email); ?>"><?php echo e($doctor->email); ?></a></p>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                       </div>
                                       <ul class="social-icon">
                                            <li><a href="#" class="fa fa-linkedin-square"></a></li>
                                            <li><a href="#" class="fa fa-envelope-o"></a></li>
                                       </ul>
                                  </div>

                        </div>
                   </div>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                   <div class="col-md-12">
                        <p class="text-center">No doctors available.</p>
                   </div>
              <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
              
         </div>
    </div>
</section><?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views\frontend\home\components\team.blade.php ENDPATH**/ ?>