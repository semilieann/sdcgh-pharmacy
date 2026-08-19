<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0, user-scalable=no, target-densityDpi=device-dpi" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <title>SDGCH- Pharmacy </title>
    <link rel="icon" type="image/png" href="<?php echo e(asset('/admin/assets/images/favicon.png')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('frontend/assets/css/all.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('frontend/assets/css/bootstrap.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('frontend/assets/css/select2.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('frontend/assets/css/slick.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('frontend/assets/css/jquery.nice-number.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('frontend/assets/css/jquery.calendar.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('frontend/assets/css/add_row_custon.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('frontend/assets/css/mobile_menu.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('frontend/assets/css/jquery.exzoom.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('frontend/assets/css/multiple-image-video.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('frontend/assets/css/ranger_style.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('frontend/assets/css/jquery.classycountdown.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('frontend/assets/css/venobox.min.css')); ?>">
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <link rel="stylesheet" href="<?php echo e(asset('frontend/assets/css/style.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('frontend/assets/css/responsive.css')); ?>">

    <!-- <link rel="stylesheet" href="css/rtl.css"> -->
</head>

<body>

    <?php echo $__env->yieldContent('content'); ?>

    <?php echo $__env->make('frontend.home.layouts.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    
 <!--bootstrap js-->
 <script src="<?php echo e(asset('frontend/assets/js/bootstrap.bundle.min.js')); ?>"></script>
 <!--font-awesome js-->
 <script src="<?php echo e(asset('frontend/assets/js/Font-Awesome.js')); ?>"></script>
 <!--select2 js-->
 <script src="<?php echo e(asset('frontend/assets/js/select2.min.js')); ?>"></script>
 <!--slick slider js-->
 <script src="<?php echo e(asset('frontend/assets/js/slick.min.js')); ?>"></script>
 <!--simplyCountdown js-->
 <script src="<?php echo e(asset('frontend/assets/js/simplyCountdown.js')); ?>"></script>
 <!--product zoomer js-->
 <script src="<?php echo e(asset('frontend/assets/js/jquery.exzoom.js')); ?>"></script>
 <!--nice-number js-->
 <script src="<?php echo e(asset('frontend/assets/js/jquery.nice-number.min.js')); ?>"></script>
 <!--counter js-->
 <script src="<?php echo e(asset('frontend/assets/js/jquery.waypoints.min.js')); ?>"></script>
 <script src="<?php echo e(asset('frontend/assets/js/jquery.countup.min.js')); ?>"></script>
 <!--add row js-->
 <script src="<?php echo e(asset('frontend/assets/js/add_row_custon.js')); ?>"></script>
 <!--multiple-image-video js-->
 <script src="<?php echo e(asset('frontend/assets/js/multiple-image-video.js')); ?>"></script>
 <!--sticky sidebar js-->
 <script src="<?php echo e(asset('frontend/assets/js/sticky_sidebar.js')); ?>"></script>
 <!--price ranger js-->
 <script src="<?php echo e(asset('frontend/assets/js/ranger_jquery-ui.min.js')); ?>"></script>
 <script src="<?php echo e(asset('frontend/assets/js/ranger_slider.js')); ?>"></script>
 <!--isotope js-->
 <script src="<?php echo e(asset('frontend/assets/js/isotope.pkgd.min.js')); ?>"></script>
 <!--venobox js-->
 <script src="<?php echo e(asset('frontend/assets/js/venobox.min.js')); ?>"></script>
 <!--classycountdown js-->
 <script src="<?php echo e(asset('frontend/assets/js/jquery.classycountdown.js')); ?>"></script>
 <script src="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
 <!--main/custom js-->
 <script src="<?php echo e(asset('frontend/assets/js/main.js')); ?>"></script>
 <script>
    toastr.options = {
        "progressBar": true,
        "closeButton": true,

    }
    // toastr.success(" <?php echo e(Session::get('message')); ?>");
    //toastr.success(" <?php echo e(Session::get('message')); ?>", 'Success!', {timeOut:10000});
    <?php if($errors->any()): ?>
        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            toastr.error("<?php echo e($error); ?>")
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>
</script>
</body>

</html><?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views\frontend\home\layouts\login-layouts.blade.php ENDPATH**/ ?>