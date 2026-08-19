<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        Password Reset | <?php echo e(readConfig('site_name')); ?>

    </title>
    <!-- FAVICON ICON -->
    <link rel="shortcut icon" href="<?php echo e(assetImage(readconfig('site_logo'))); ?>" type="image/svg+xml">
    <!-- BACK-TOP CSS -->
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/back-top/backToTop.css')); ?>">
    <!-- BOOTSTRAP CSS (5.3) -->
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/bootstrap/bootstrap.min.css')); ?>">
    <!-- FONTAWESOME CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- APP-CSS -->
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/style.min.css')); ?>">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), 
                        url('<?php echo e(asset('assets/images/bg/pharmacy.jpg')); ?>') center/cover;
            background-attachment: fixed;
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .breadcrumb-section {
            background: linear-gradient(135deg, rgba(0, 102, 204, 0.9) 0%, rgba(0, 153, 255, 0.9) 100%);
            padding: 60px 20px;
            color: white;
            text-align: left;
        }

        .breadcrumb-section h4 {
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 20px;
            color: white;
        }

        .breadcrumb-section ul {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .breadcrumb-section ul li {
            display: flex;
            align-items: center;
        }

        .breadcrumb-section ul li:not(:last-child)::after {
            content: ">";
            margin: 0 15px;
            color: rgba(255, 255, 255, 0.7);
        }

        .breadcrumb-section ul li a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .breadcrumb-section ul li a:hover {
            text-decoration: underline;
        }

        .login-container {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px 20px;
            min-height: calc(100vh - 140px);
        }

        .login-box {
            background: white;
            border-radius: 8px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.2);
            max-width: 600px;
            width: 100%;
            padding: 50px;
        }

        .form-title {
            font-size: 28px;
            font-weight: 700;
            color: white;
            margin: 0 0 10px 0;
        }

        .form-description {
            color: #666;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .otp-container {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin: 30px 0;
        }

        .otp-container input {
            width: 50px;
            height: 50px;
            text-align: center;
            font-size: 24px;
            border: 2px solid #ddd;
            border-radius: 8px;
            outline: none;
            transition: all 0.3s ease;
        }

        .otp-container input:focus {
            border-color: #0066cc;
            box-shadow: 0 0 8px rgba(0, 102, 204, 0.2);
        }

        .login-btn {
            width: 100%;
            padding: 14px 30px;
            background: #0066cc;
            color: white;
            border: none;
            border-radius: 25px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 25px;
        }

        .login-btn:hover {
            background: #0052a3;
            box-shadow: 0 5px 15px rgba(0, 102, 204, 0.3);
            transform: translateY(-2px);
        }

        .login-form {
            padding: 0;
        }

        .back-to-login {
            text-align: center;
            margin-top: 20px;
            color: #666;
            font-size: 14px;
        }

        .back-to-login a {
            color: #0066cc;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .back-to-login a:hover {
            text-decoration: underline;
        }

        .resend-text {
            color: #666;
            font-size: 13px;
            text-align: center;
            margin-bottom: 15px;
        }

        @media (max-width: 576px) {
            .breadcrumb-section {
                padding: 40px 20px;
            }

            .breadcrumb-section h4 {
                font-size: 28px;
            }

            .login-box {
                padding: 30px 20px;
            }

            .otp-container {
                gap: 8px;
            }

            .otp-container input {
                width: 40px;
                height: 40px;
                font-size: 18px;
            }
        }
    </style>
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

    <!-- BREADCRUMB SECTION -->
    <section class="breadcrumb-section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h4>Password Reset</h4>
                    <ul>
                        <li><a href="<?php echo e(route('frontend.home')); ?>">Home</a></li>
                        <li><a href="<?php echo e(route('password.reset')); ?>">Password Reset</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- PASSWORD RESET CONTAINER -->
    <section class="login-container">
        <div class="login-box">
            <form action="<?php echo e(route('password.reset')); ?>" method="post" class="login-form needs-validation" novalidate>
                <?php echo csrf_field(); ?>

                <h3 class="form-title">Password Reset</h3>
                <p class="form-description">Please enter the code we emailed you.</p>

                <!-- OTP INPUT -->
                <div class="otp-container">
                                <input type="text" maxlength="1" name="number_1" required />
                                <input type="text" maxlength="1" name="number_2" required />
                                <input type="text" maxlength="1" name="number_3" required />
                                <input type="text" maxlength="1" name="number_4" required />
                                <input type="text" maxlength="1" name="number_5" required />
                </div>

                <!-- SUBMIT BUTTON -->
                <button type="submit" class="login-btn">Continue</button>

                <!-- RESEND AND LOGIN LINKS -->
                <p class="resend-text">Didn't receive the email? Click to <a href="<?php echo e(route('resend.otp')); ?>" style="color: #0066cc; text-decoration: none; font-weight: 600;">resend</a></p>
                <div class="back-to-login">
                    <p>Back to <a href="<?php echo e(route('login')); ?>">Log in</a></p>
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
<?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views/frontend/authentication/reset.blade.php ENDPATH**/ ?>