<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        Otp Verify | <?php echo e(readConfig('site_name')); ?>

    </title>
    <!-- FAVICON ICON -->
    <link rel="shortcut icon" href="<?php echo e(assetImage(readconfig('site_logo'))); ?>" type="image/svg+xml">
    <!-- BACK-TOP CSS -->
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/back-top/backToTop.css')); ?>">
    <!-- BOOTSTRAP CSS (5.3) -->
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/bootstrap/bootstrap.min.css')); ?>">
    <!-- APP-CSS -->
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/style.min.css')); ?>">
</head>

<body>
    <?php if (isset($component)) { $__componentOriginalb08aa4239620a6eb290863e19f345b5e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb08aa4239620a6eb290863e19f345b5e = $attributes; } ?>
<?php $component = App\View\Components\SimpleAlert::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('simple-alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\SimpleAlert::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb08aa4239620a6eb290863e19f345b5e)): ?>
<?php $attributes = $__attributesOriginalb08aa4239620a6eb290863e19f345b5e; ?>
<?php unset($__attributesOriginalb08aa4239620a6eb290863e19f345b5e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb08aa4239620a6eb290863e19f345b5e)): ?>
<?php $component = $__componentOriginalb08aa4239620a6eb290863e19f345b5e; ?>
<?php unset($__componentOriginalb08aa4239620a6eb290863e19f345b5e); ?>
<?php endif; ?>

    <!-- TOP HEADER WITH VISIT WEBSITE BUTTON -->
    <div class="auth-top-header" style="display: flex; justify-content: flex-end; align-items: center; padding: 15px 30px; background-color: #f8f9fa; border-bottom: 1px solid #dee2e6;">
        <a href="<?php echo e(route('frontend.home')); ?>" class="btn btn-primary" style="padding: 8px 20px; font-weight: 600;">
            <i class="fas fa-globe" style="margin-right: 8px;"></i>Visit Website
        </a>
    </div>

    <!-- AUTHENTICATION-START (LOGIN) -->
    <section class="authentications">
        <div class="left-content">
            <figure class="">
                <img src="<?php echo e(asset('assets/images/authentication/login.svg')); ?>" alt="register image ">
            </figure>
        </div>
        <div class="right-content">
            <form action="<?php echo e(route('login.otp')); ?>" method="post" class="authentication-form px-lg-5 forgot-form">
                <?php echo csrf_field(); ?>
                <div class="authentication-form-header">
                    <a href="<?php echo e(route('frontend.home')); ?>" class="logo">
                        <img src="<?php echo e(assetImage(readconfig('site_logo'))); ?>" width="200px" alt="brand-logo">
                    </a>
                    <h3 class="form-title">Otp Verify</h3>
                    <p class="form-des">Please enter the code we emailed you.</p>
                </div>
                <div class="authentication-form-content">
                    <div class="row g-4">
                        <div class="col-12">
                            <div class="otp-container">
                                <input type="text" maxlength="1" name="number_1" required />
                                <input type="text" maxlength="1" name="number_2" required />
                                <input type="text" maxlength="1" name="number_3" required />
                                <input type="text" maxlength="1" name="number_4" required />
                                <input type="text" maxlength="1" name="number_5" required />
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <button type="submit" class="create-account-btn w-100">Continue</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="authentication-form-footer">
                    <p>Didn’t receive the email? Click to <a href="<?php echo e(route('resend.login.otp')); ?>">resend </a></p>
                    <p>Back to <a href="<?php echo e(route('login')); ?>">Log in </a></p>
                </div>
            </form>
        </div>
    </section>
    <!-- AUTHENTICATION-END -->


    <!-- BOOTSTRAP JS (5.3) -->
    <script src="<?php echo e(asset('assets/js/bootstrap/bootstrap.bundle.min.js')); ?>"></script>
    <!-- BOOTSTRAP-TOOLTIP -->
    <script src="<?php echo e(asset('assets/js/tooltip/tooltip.js')); ?>"></script>
    <!-- BACK-TOP JS -->
    <script src="<?php echo e(asset('assets/js/back-top/backToTop.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/back-top/backtop.js')); ?>"></script>
    <!-- COPYRIGHT JS -->
    <script src="<?php echo e(asset('assets/js/copyright/copyright.js')); ?>"></script>
    <script>
        const otpInputs = document.querySelectorAll('.otp-container input[type="text"]');

        otpInputs.forEach((input, index) => {
            input.addEventListener('input', (event) => {
                const inputLength = event.target.value.length;

                if (inputLength === 1) {
                    if (index < otpInputs.length - 1) {
                        otpInputs[index + 1].focus();
                    } else {
                        otpInputs[index].blur();
                    }
                } else if (inputLength === 0) {
                    if (index > 0) {
                        otpInputs[index - 1].focus();
                    }
                }

                updateInputStyles();
            });

            input.addEventListener('keydown', (event) => {
                const key = event.keyCode || event.charCode;

                if (key === 8 && input.value.length === 0 && index > 0) {
                    otpInputs[index - 1].focus();
                }

                updateInputStyles();
            });
        });

        function updateInputStyles() {
            otpInputs.forEach((input) => {
                if (input.value.length > 0) {
                    input.classList.add('filled');
                } else {
                    input.classList.remove('filled');
                }
            });
        }
    </script>

</body>

</html>
<?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views\frontend\authentication\login-otp.blade.php ENDPATH**/ ?>