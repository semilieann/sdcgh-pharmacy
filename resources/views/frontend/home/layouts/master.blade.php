<!DOCTYPE html>
<html lang="en">

<head>

    <title>{{ readConfig('site_name') }} </title>
    
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=Edge">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="Tooplate">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

    <!-- FAVICON ICON -->
    <link rel="shortcut icon" href="{{ assetImage(readconfig('favicon_icon')) }}" type="image/svg+xml">

    <!-- FAVICON ICON APPLE -->
    <link href="{{ assetImage(readconfig('favicon_icon_apple')) }}" rel="apple-touch-icon">
    <link href="{{ assetImage(readconfig('favicon_icon_apple')) }}" rel="apple-touch-icon" sizes="72x72">
    <link href="{{ assetImage(readconfig('favicon_icon_apple')) }}" rel="apple-touch-icon" sizes="114x114">
    <link href="{{ assetImage(readconfig('favicon_icon_apple')) }}" rel="apple-touch-icon" sizes="144x144">

    <link rel="stylesheet" href="{{ asset('/admin-assets/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/admin-assets/assets/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/admin-assets/assets/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('/admin-assets/assets/css/owl.carousel.css') }}">
    <link rel="stylesheet" href="{{ asset('/admin-assets/assets/css/owl.theme.default.min.css') }}">

    

    <!-- MAIN CSS -->
    <link rel="stylesheet" href="{{ asset('/admin-assets/assets/css/tooplate-style.css') }}">
    
    <!-- CUSTOM BUTTON STYLES - DARK BLUE THEME -->
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/custom-buttons.css') }}">

    <!-- NAVBAR SCROLL ANIMATION STYLES -->
    <style>
        /* Navbar scroll animation styles */
        #navbar-main {
            background-color: #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }

        #navbar-main.navbar-scrolled {
            padding: 5px 0;
        }

        .navbar-logo {
            /* Logo stays fixed size - no animation */
            height: 80px !important;
            max-width: 100px !important;
        }

        .navbar-title {
            transition: font-size 0.3s ease !important;
        }

        .navbar-scrolled .navbar-title {
            font-size: 12px !important;
        }
    </style>

</head>

<body id="top" data-spy="scroll" data-target=".navbar-collapse" data-offset="50">

    <!-- PRE LOADER -->
    <section class="preloader">
        <div class="spinner">

            <span class="spinner-rotate"></span>

        </div>
    </section>


    <!-- HEADER -->
   

    @yield('content')

    @include('frontend.home.layouts.footer')

    <!-- SCRIPTS -->
    <script src="{{ asset('/admin-assets/assets/js/jquery.js') }}"></script>
    <script src="{{ asset('/admin-assets/assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('/admin-assets/assets/js/jquery.sticky.js') }}"></script>
    <script src="{{ asset('/admin-assets/assets/js/jquery.stellar.min.js') }}"></script>
    <script src="{{ asset('/admin-assets/assets/js/wow.min.js') }}"></script>
    <script src="{{ asset('/admin-assets/assets/js/smoothscroll.js') }}"></script>
    <script src="{{ asset('/admin-assets/assets/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('/admin-assets/assets/js/custom.js') }}"></script>
    <script src="{{ asset('/admin-assets/assets/js/jquery-3.6.0.min.js')}}"></script>

    <!-- NAVBAR SCROLL ANIMATION SCRIPT -->
    <script>
        $(document).ready(function() {
            var navbar = $('#navbar-main');
            var lastScrollTop = 0;
            var isScrolling = false;

            $(window).scroll(function() {
                var currentScroll = $(this).scrollTop();
                
                if (currentScroll > 50) {
                    // Add scrolled class when scrolling down past 50px
                    if (!navbar.hasClass('navbar-scrolled')) {
                        navbar.addClass('navbar-scrolled');
                    }
                } else {
                    // Remove scrolled class when scrolling back to top
                    if (navbar.hasClass('navbar-scrolled')) {
                        navbar.removeClass('navbar-scrolled');
                    }
                }

                lastScrollTop = currentScroll;
            });
        });
    </script>
   
</body>

</html>
   
</body>

</html>
