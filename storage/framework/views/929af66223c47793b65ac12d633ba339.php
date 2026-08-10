<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        Login | <?php echo e(readConfig('site_name')); ?>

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

        .login-tabs {
            display: flex;
            gap: 20px;
            margin-bottom: 40px;
            justify-content: center;
        }

        .login-tabs button {
            background: transparent;
            border: none;
            font-size: 16px;
            font-weight: 600;
            padding: 12px 30px;
            cursor: pointer;
            transition: all 0.3s ease;
            color: #999;
            border-radius: 25px;
        }

        .login-tabs button.active {
            background: #0066cc;
            color: white;
            font-weight: 700;
        }

        .login-tabs button:not(.active):hover {
            background: rgba(0, 102, 204, 0.1);
            color: #333;
        }

        .login-form {
            padding: 0;
        }

        .form-group-wrapper {
            display: flex;
            align-items: center;
            margin-bottom: 25px;
        }

        .icon-badge {
            width: 50px;
            height: 50px;
            background: #0066cc;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            flex-shrink: 0;
        }

        .icon-badge i {
            color: white;
            font-size: 20px;
        }

        .input-wrapper {
            flex: 1;
        }

        .input-wrapper input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #ddd;
            border-radius: 25px;
            font-size: 14px;
            transition: all 0.3s ease;
            outline: none;
        }

        .input-wrapper input:focus {
            border-color: #0066cc;
            box-shadow: 0 0 8px rgba(0, 102, 204, 0.2);
        }

        .input-wrapper input::placeholder {
            color: #aaa;
        }

        .input-wrapper select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #ddd;
            border-radius: 25px;
            font-size: 14px;
            transition: all 0.3s ease;
            outline: none;
            background: white;
            color: #333;
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23333' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 20px;
            padding-right: 40px;
        }

        .input-wrapper select:focus {
            border-color: #0066cc;
            box-shadow: 0 0 8px rgba(0, 102, 204, 0.2);
        }

        .input-wrapper select option {
            color: #333;
            padding: 8px;
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 25px 0;
            margin-left: 65px;
        }

        .form-check {
            margin: 0;
            display: flex;
            align-items: center;
        }

        .form-check input[type="checkbox"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
            margin-right: 8px;
        }

        .form-check label {
            margin: 0;
            cursor: pointer;
            font-size: 14px;
            color: #666;
        }

        .forget-password {
            color: #ff3333;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .forget-password:hover {
            text-decoration: underline;
        }

        .login-btn {
            width: calc(100% - 65px);
            margin-left: 65px;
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

        .login-btn.w-100-full {
            width: 100% !important;
            margin-left: 0 !important;
        }

        .tab-pane {
            display: none;
        }

        .tab-pane.show {
            display: block;
        }

        .signup-options {
            margin-left: 0 !important;
            justify-content: flex-start;
        }

        .signup-btn {
            width: 100% !important;
            margin-left: 0 !important;
        }
            text-align: center;
            color: #999;
            font-size: 13px;
            margin-bottom: 20px;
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

            .form-group-wrapper,
            .form-options,
            .login-btn {
                margin-left: 0 !important;
                flex-direction: column;
            }



            .form-group-wrapper {
                flex-direction: column;
                align-items: flex-start;
            }

            .icon-badge {
                margin-right: 0;
                margin-bottom: 10px;
            }

            .input-wrapper {
                width: 100%;
            }

            .form-options {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .login-btn,
            .social-links {
                width: 100% !important;
            }

            .login-tabs {
                flex-direction: column;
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
                    <h4>Login</h4>
                    <ul>
                        <li><a href="<?php echo e(route('frontend.home')); ?>">Home</a></li>
                        <li><a href="<?php echo e(route('login')); ?>">Login</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- LOGIN CONTAINER -->
    <section class="login-container">
        <div class="login-box">
            <!-- TABS -->
            <div class="login-tabs">
                <button class="active" type="button" data-bs-toggle="pill" data-bs-target="#login-tab">Login</button>
                <button type="button" data-bs-toggle="pill" data-bs-target="#signup-tab">Signup</button>
            </div>

            <!-- TAB CONTENT -->
            <div class="tab-content">
                <!-- LOGIN TAB -->
                <div id="login-tab" class="tab-pane fade show active">
                    <form action="<?php echo e(route('login')); ?>" method="post" class="login-form needs-validation" novalidate>
                        <?php echo csrf_field(); ?>

                        <!-- EMAIL GROUP -->
                        <div class="form-group-wrapper">
                            <div class="icon-badge">
                                <i class="fas fa-user"></i>
                            </div>
                            <div class="input-wrapper">
                                <input type="email" placeholder="Email" name="email" required <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> value="<?php echo e(old('email')); ?>">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <small class="d-block text-danger mt-1"><?php echo e($message); ?></small>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>

                        <!-- PASSWORD GROUP -->
                        <div class="form-group-wrapper">
                            <div class="icon-badge">
                                <i class="fas fa-lock"></i>
                            </div>
                            <div class="input-wrapper">
                                <input type="password" id="password" placeholder="Password" name="password" required <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <small class="d-block text-danger mt-1"><?php echo e($message); ?></small>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>

                        <!-- REMEMBER ME & FORGOT PASSWORD -->
                        <div class="form-options">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="rememberMe" name="remember">
                                <label class="form-check-label" for="rememberMe">
                                    Remember Me
                                </label>
                            </div>
                            <a href="<?php echo e(route('forget.password')); ?>" class="forget-password">Forget Password ?</a>
                        </div>

                        <!-- LOGIN BUTTON -->
                        <button type="submit" class="login-btn">Login</button>
                    </form>
                </div>

                <!-- SIGNUP TAB -->
                <div id="signup-tab" class="tab-pane fade">
                    <form action="<?php echo e(route('signup')); ?>" method="post" class="login-form needs-validation" novalidate>
                        <?php echo csrf_field(); ?>

                        <!-- NAME GROUP -->
                        <div class="form-group-wrapper">
                            <div class="icon-badge">
                                <i class="fas fa-user"></i>
                            </div>
                            <div class="input-wrapper">
                                <input type="text" placeholder="Name" name="name" required <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> value="<?php echo e(old('name')); ?>">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <small class="d-block text-danger mt-1"><?php echo e($message); ?></small>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>

                        <!-- EMAIL GROUP -->
                        <div class="form-group-wrapper">
                            <div class="icon-badge">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="input-wrapper">
                                <input type="email" placeholder="Email" name="email" required <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> value="<?php echo e(old('email')); ?>">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <small class="d-block text-danger mt-1"><?php echo e($message); ?></small>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>

                        <!-- PASSWORD GROUP -->
                        <div class="form-group-wrapper">
                            <div class="icon-badge">
                                <i class="fas fa-lock"></i>
                            </div>
                            <div class="input-wrapper">
                                <input type="password" placeholder="Password" name="password" required <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <small class="d-block text-danger mt-1"><?php echo e($message); ?></small>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>

                        <!-- CONFIRM PASSWORD GROUP -->
                        <div class="form-group-wrapper">
                            <div class="icon-badge">
                                <i class="fas fa-lock"></i>
                            </div>
                            <div class="input-wrapper">
                                <input type="password" placeholder="Confirm Password" name="password_confirmation" required>
                            </div>
                        </div>

                        <!-- USER TYPE / ROLE GROUP -->
                        <div class="form-group-wrapper">
                            <div class="icon-badge">
                                <i class="fas fa-user-tag"></i>
                            </div>
                            <div class="input-wrapper">
                                <select name="role" required <?php $__errorArgs = ['role'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>>
                                    <option value="">-- Select User Type --</option>
                                    <option value="Admin" <?php echo e(old('role') == 'Admin' ? 'selected' : ''); ?>>Admin</option>
                                    <option value="cashier" <?php echo e(old('role') == 'cashier' ? 'selected' : ''); ?>>Cashier</option>
                                    <option value="sales_associate" <?php echo e(old('role') == 'sales_associate' ? 'selected' : ''); ?>>Sales Associate</option>
                                </select>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['role'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <small class="d-block text-danger mt-1"><?php echo e($message); ?></small>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>

                        <!-- PRIVACY POLICY CHECKBOX -->
                        <div class="form-options signup-options">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="privacyPolicy" name="privacy_policy" required>
                                <label class="form-check-label" for="privacyPolicy">
                                    I Consent To The Privacy Policy
                                </label>
                            </div>
                        </div>

                        <!-- SIGNUP BUTTON -->
                        <button type="submit" class="login-btn signup-btn">Signup</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- BOOTSTRAP JS (5.3) -->
    <script src="<?php echo e(asset('assets/js/bootstrap/bootstrap.bundle.min.js')); ?>"></script>
    <!-- BACK-TOP JS -->
    <script src="<?php echo e(asset('assets/js/back-top/backToTop.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/back-top/backtop.js')); ?>"></script>
    <!-- COPYRIGHT JS -->
    <script src="<?php echo e(asset('assets/js/copyright/copyright.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/validation/validation.js')); ?>"></script>
    <script>
        // Tab switching functionality
        const loginBtn = document.querySelector('button[data-bs-target="#login-tab"]');
        const signupBtn = document.querySelector('button[data-bs-target="#signup-tab"]');
        const loginTab = document.getElementById('login-tab');
        const signupTab = document.getElementById('signup-tab');

        if (loginBtn && signupBtn) {
            loginBtn.addEventListener('click', function() {
                loginBtn.classList.add('active');
                signupBtn.classList.remove('active');
                loginTab.classList.add('show', 'active');
                signupTab.classList.remove('show', 'active');
            });

            signupBtn.addEventListener('click', function() {
                signupBtn.classList.add('active');
                loginBtn.classList.remove('active');
                signupTab.classList.add('show', 'active');
                loginTab.classList.remove('show', 'active');
            });
        }
    </script>

</body>

</html>
<?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views/frontend/authentication/login.blade.php ENDPATH**/ ?>