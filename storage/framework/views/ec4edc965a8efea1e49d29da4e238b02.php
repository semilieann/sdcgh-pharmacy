

<?php $__env->startSection('content'); ?>;

<?php echo $__env->make('frontend.home.layouts.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<?php echo $__env->make('frontend.home.layouts.menu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>


     <!-- HOME -->
     <?php echo $__env->make('frontend.home.components.home', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>


   <!-- ABOUT -->
   <?php echo $__env->make('frontend.home.components.about', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>


   <!-- MAKE AN APPOINTMENT -->
   <?php echo $__env->make('frontend.home.components.make-appointment', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>


   <!-- GOOGLE MAP -->
   <?php echo $__env->make('frontend.home.components.google', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>          

   <?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.home.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views\frontend\home\index.blade.php ENDPATH**/ ?>