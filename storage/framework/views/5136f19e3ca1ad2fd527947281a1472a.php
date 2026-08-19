<!DOCTYPE html>
<html lang="en">

<head>

    <title><?php echo e(readConfig('site_name')); ?> </title>
    
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=Edge">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="Tooplate">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

    <?php
        $faviconIcon = readConfig('favicon_icon');
        $favicon = $faviconIcon ? assetImage($faviconIcon) : assetImage(readConfig('site_logo'));
        $appleFaviconIcon = readConfig('favicon_icon_apple');
        $appleFavicon = $appleFaviconIcon ? assetImage($appleFaviconIcon) : assetImage(readConfig('site_logo'));
    ?>

    <!-- FAVICON ICON -->
    <link rel="icon" href="<?php echo e($favicon); ?>">
    <link rel="shortcut icon" href="<?php echo e($favicon); ?>">
    <link rel="alternate icon" href="<?php echo e(asset('favicon.ico')); ?>" type="image/x-icon">

    <!-- FAVICON ICON APPLE -->
    <link href="<?php echo e($appleFavicon); ?>" rel="apple-touch-icon">
    <link href="<?php echo e($appleFavicon); ?>" rel="apple-touch-icon" sizes="72x72">
    <link href="<?php echo e($appleFavicon); ?>" rel="apple-touch-icon" sizes="114x114">
    <link href="<?php echo e($appleFavicon); ?>" rel="apple-touch-icon" sizes="144x144">

    <link rel="stylesheet" href="<?php echo e(asset('/admin-assets/assets/css/bootstrap.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('/admin-assets/assets/css/font-awesome.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('/admin-assets/assets/css/animate.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('/admin-assets/assets/css/owl.carousel.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('/admin-assets/assets/css/owl.theme.default.min.css')); ?>">

    

    <!-- MAIN CSS -->
    <link rel="stylesheet" href="<?php echo e(asset('/admin-assets/assets/css/tooplate-style.css')); ?>">
    
    <!-- CUSTOM BUTTON STYLES - DARK BLUE THEME -->
    <link rel="stylesheet" href="<?php echo e(asset('frontend/assets/css/custom-buttons.css')); ?>">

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
   

    <?php echo $__env->yieldContent('content'); ?>

    <?php echo $__env->make('frontend.home.layouts.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <!-- SCRIPTS -->
    <script src="<?php echo e(asset('/admin-assets/assets/js/jquery.js')); ?>"></script>
    <script src="<?php echo e(asset('/admin-assets/assets/js/bootstrap.min.js')); ?>"></script>
    <script src="<?php echo e(asset('/admin-assets/assets/js/jquery.sticky.js')); ?>"></script>
    <script src="<?php echo e(asset('/admin-assets/assets/js/jquery.stellar.min.js')); ?>"></script>
    <script src="<?php echo e(asset('/admin-assets/assets/js/wow.min.js')); ?>"></script>
    <script src="<?php echo e(asset('/admin-assets/assets/js/smoothscroll.js')); ?>"></script>
    <script src="<?php echo e(asset('/admin-assets/assets/js/owl.carousel.min.js')); ?>"></script>
    <script src="<?php echo e(asset('/admin-assets/assets/js/custom.js')); ?>"></script>
    <script src="<?php echo e(asset('/admin-assets/assets/js/jquery-3.6.0.min.js')); ?>"></script>

    <!-- NAVBAR SCROLL ANIMATION SCRIPT -->
    <script>
        $(document).ready(function() {
            var navbar = $('#navbar-main');

            $(window).scroll(function() {
                var currentScroll = $(this).scrollTop();
                if (currentScroll > 50) {
                    navbar.addClass('navbar-scrolled');
                } else {
                    navbar.removeClass('navbar-scrolled');
                }
            });
        });
    </script>

    <!-- MERIDO-STYLE ANIMATIONS -->
    <script>
    (function () {
        /* ---- Scroll Reveal (fade-up on enter viewport) ---- */
        var revealStyle = document.createElement('style');
        revealStyle.textContent = [
            '.merido-reveal{opacity:0;transform:translateY(36px);transition:opacity .65s cubic-bezier(.4,0,.2,1),transform .65s cubic-bezier(.4,0,.2,1);}',
            '.merido-reveal.is-visible{opacity:1;transform:translateY(0);}'
        ].join('');
        document.head.appendChild(revealStyle);

        function addReveal() {
            var targets = document.querySelectorAll(
                '#about .about-info, #about .col-md-6,' +
                '#services .col-md-4, #services .row .col-md-12 a,' +
                '#stats .col-md-3,' +
                'section h2, section h3, .team-member, .news-thumb, .contact-form'
            );
            targets.forEach(function(el, i) {
                el.classList.add('merido-reveal');
                el.style.transitionDelay = Math.min(i % 4, 3) * 0.1 + 's';
            });

            var io = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        io.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12 });

            targets.forEach(function(el) { io.observe(el); });
        }

        /* ---- Animated Counters ---- */
        function animateCounter(el) {
            var text = el.textContent.trim();
            var match = text.match(/^([\d,]+)/);
            if (!match) return;
            var target = parseInt(match[1].replace(/,/g, ''), 10);
            var suffix = text.replace(match[1], '');
            var start = 0;
            var duration = 1800;
            var step = Math.ceil(target / (duration / 16));
            var timer = setInterval(function() {
                start += step;
                if (start >= target) { start = target; clearInterval(timer); }
                el.textContent = start + suffix;
            }, 16);
        }

        function initCounters() {
            var counterEls = document.querySelectorAll('#stats h2, #stats .counter-num');
            if (!counterEls.length) return;
            var triggered = false;
            var io = new IntersectionObserver(function(entries) {
                if (triggered) return;
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        triggered = true;
                        counterEls.forEach(animateCounter);
                        io.disconnect();
                    }
                });
            }, { threshold: 0.3 });
            io.observe(counterEls[0]);
        }

        /* ---- Card hover lift ---- */
        function initCardHover() {
            var style = document.createElement('style');
            style.textContent = [
                '#services .col-md-4 > div, .team-member, .news-thumb{transition:box-shadow .25s,transform .25s;}',
                '#services .col-md-4 > div:hover, .team-member:hover, .news-thumb:hover{transform:translateY(-6px);box-shadow:0 16px 40px rgba(21,101,216,.13);}'
            ].join('');
            document.head.appendChild(style);
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', function() {
                addReveal();
                initCounters();
                initCardHover();
            });
        } else {
            addReveal();
            initCounters();
            initCardHover();
        }
    })();
    </script>

</body>

</html>
<?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views\frontend\home\layouts\master.blade.php ENDPATH**/ ?>