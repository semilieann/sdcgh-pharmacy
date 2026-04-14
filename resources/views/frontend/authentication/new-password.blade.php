<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        Reset Password | {{ readConfig('site_name') }}
    </title>
    <!-- FAVICON ICON -->
    <link rel="shortcut icon" href="{{ assetImage(readconfig('site_logo')) }}" type="image/svg+xml">
    <!-- BACK-TOP CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/back-top/backToTop.css') }}">
    <!-- BOOTSTRAP CSS (5.3) -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap/bootstrap.min.css') }}">
    <!-- FONTAWESOME CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- APP-CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.min.css') }}">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), 
                        url('{{ asset('assets/images/bg/pharmacy.jpg') }}') center/cover;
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

        .login-form {
            padding: 0;
        }

        .form-title {
            font-size: 28px;
            font-weight: 700;
            color: white;
            margin: 20px 0 10px 0;
        }

        .form-description {
            color: #666;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .back-to-login {
            text-align: center;
            margin-top: 20px;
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

            .login-btn {
                width: 100% !important;
            }
        }
    </style>
</head>

<body>
    <x-simple-alert />

    <!-- BREADCRUMB SECTION -->
    <section class="breadcrumb-section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h4>Reset Password</h4>
                    <ul>
                        <li><a href="{{ route('frontend.home') }}">Home</a></li>
                        <li><a href="{{ route('new.password') }}">Reset Password</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- RESET PASSWORD CONTAINER -->
    <section class="login-container">
        <div class="login-box">
            <form action="{{ route('new.password') }}" method="post" class="login-form needs-validation" novalidate>
                @csrf

                <h3 class="form-title">Reset Password</h3>
                <p class="form-description">Please enter your new password.</p>

                <!-- PASSWORD GROUP -->
                <div class="form-group-wrapper">
                    <div class="icon-badge">
                        <i class="fas fa-lock"></i>
                    </div>
                    <div class="input-wrapper">
                        <input type="password" placeholder="Password" id="password" name="password" required @error('password') is-invalid @enderror>
                        @error('password')
                            <small class="d-block text-danger mt-1">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <!-- CONFIRM PASSWORD GROUP -->
                <div class="form-group-wrapper">
                    <div class="icon-badge">
                        <i class="fas fa-lock"></i>
                    </div>
                    <div class="input-wrapper">
                        <input type="password" placeholder="Confirm Password" id="confirmPassword" name="password_confirmation" required @error('password_confirmation') is-invalid @enderror>
                        @error('password_confirmation')
                            <small class="d-block text-danger mt-1">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <!-- SUBMIT BUTTON -->
                <button type="submit" class="login-btn">Reset Password</button>

                <!-- BACK TO LOGIN -->
                <div class="back-to-login">
                    <p>Back to <a href="{{ route('login') }}">Log in</a></p>
                </div>
            </form>
        </div>
    </section>


    <!-- BOOTSTRAP JS (5.3) -->
    <script src="{{ asset('assets/js/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <!-- BOOTSTRAP-TOOLTIP -->
    <script src="{{ asset('assets/js/tooltip/tooltip.js') }}"></script>
    <!-- BACK-TOP JS -->
    <script src="{{ asset('assets/js/back-top/backToTop.js') }}"></script>
    <script src="{{ asset('assets/js/back-top/backtop.js') }}"></script>
    <!-- COPYRIGHT JS -->
    <script src="{{ asset('assets/js/copyright/copyright.js') }}"></script>
    <script>
        // Get all password input elements and toggle icons
        const passwordInputs = document.querySelectorAll('.form-control[type="password"]');
        const toggleIcons = document.querySelectorAll('.toggle-password');

        // Add click event listeners to toggle icons
        toggleIcons.forEach((toggleIcon, index) => {
            toggleIcon.addEventListener('click', () => {
                // Toggle the visibility of the respective password field
                if (passwordInputs[index].type === 'password') {
                    passwordInputs[index].type = 'text';
                    toggleIcon.querySelector('.eye-icon').classList.add('d-none');
                    toggleIcon.querySelector('.eye-off').classList.remove('d-none');
                } else {
                    passwordInputs[index].type = 'password';
                    toggleIcon.querySelector('.eye-icon').classList.remove('d-none');
                    toggleIcon.querySelector('.eye-off').classList.add('d-none');
                }
            });
        });
    </script>

</body>

</html>
