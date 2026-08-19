<style>
    .sdcgh-footer {
        background:
            radial-gradient(circle at 20% -15%, rgba(67, 111, 176, 0.22), transparent 54%),
            radial-gradient(circle at 90% 0%, rgba(53, 89, 139, 0.24), transparent 48%),
            #0e2138;
        color: #c9d4e4;
        padding-top: 56px;
        margin-top: 0;
    }

    .sdcgh-footer p,
    .sdcgh-footer li,
    .sdcgh-footer a {
        font-size: 15px;
    }

    .sdcgh-footer-top {
        border-bottom: 1px solid rgba(185, 205, 233, 0.2);
        padding-bottom: 26px;
        margin-bottom: 28px;
    }

    .sdcgh-footer-brand {
        color: #fff;
        font-size: 24px;
        font-weight: 700;
        margin: 0 0 12px;
    }

    .sdcgh-footer-copy {
        margin: 10px 0 0;
        color: #aebed6;
    }

    .sdcgh-footer-title {
        color: #fff;
        margin: 0 0 12px;
        font-size: 17px;
        font-weight: 700;
        letter-spacing: 0.01em;
    }

    .sdcgh-footer-list {
        list-style: none;
        margin: 0;
        padding: 0;
        display: grid;
        gap: 8px;
    }

    .sdcgh-footer-list a,
    .sdcgh-footer-contact a {
        color: #c9d4e4;
        text-decoration: none;
        transition: color 0.2s ease;
    }

    .sdcgh-footer-list a:hover,
    .sdcgh-footer-contact a:hover {
        color: #ffffff;
    }

    .sdcgh-footer-contact {
        display: grid;
        gap: 8px;
    }

    .sdcgh-footer-bottom {
        border-top: 1px solid rgba(185, 205, 233, 0.16);
        padding: 16px 0 20px;
        margin-top: 28px;
    }

    .sdcgh-footer-bottom p {
        margin: 0;
        color: #9ab0cf;
    }

    .sdcgh-footer-social {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
    }

    .sdcgh-footer-social a {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        display: inline-grid;
        place-items: center;
        color: #dce7f6;
        background: rgba(154, 176, 207, 0.2);
        text-decoration: none;
        transition: background 0.2s ease, color 0.2s ease;
    }

    .sdcgh-footer-social a:hover {
        color: #0e2138;
        background: #fff;
    }

    .sdcgh-footer .angle-up-btn {
        position: fixed;
        right: 20px;
        bottom: 100px;
        z-index: 900;
    }

    .sdcgh-footer .angle-up-btn a {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: inline-grid;
        place-items: center;
        background: #0f5fb2;
        color: #fff;
        box-shadow: 0 10px 18px rgba(15, 95, 178, 0.34);
    }

    @media (max-width: 991px) {
        .sdcgh-footer {
            padding-top: 44px;
        }

        .sdcgh-footer-top [class*='col-'] {
            margin-bottom: 22px;
        }

        .sdcgh-footer-social {
            justify-content: flex-start;
            margin-top: 12px;
        }

        .sdcgh-footer .angle-up-btn {
            right: 12px;
            bottom: 90px;
        }
    }
</style>

<footer class="sdcgh-footer" data-stellar-background-ratio="5">
    <div class="container">
        <div class="row sdcgh-footer-top">
            <div class="col-md-4 col-sm-6">
                <h3 class="sdcgh-footer-brand">Sto. Niño De Casipit Hospital</h3>
                <p>Trusted community care with modern treatment, compassionate staff, and patient-first service every day.</p>
                <p class="sdcgh-footer-copy">Copyright &copy; 2026 SDCG Hospital</p>
            </div>

            <div class="col-md-2 col-sm-6">
                <h4 class="sdcgh-footer-title">Quick Links</h4>
                <ul class="sdcgh-footer-list">
                    <li><a href="<?php echo e(route('frontend.home')); ?>">Home</a></li>
                    <li><a href="<?php echo e(route('frontend.about')); ?>">About Us</a></li>
                    <li><a href="<?php echo e(route('frontend.services')); ?>">Services</a></li>
                    <li><a href="<?php echo e(route('frontend.news')); ?>">News</a></li>
                </ul>
            </div>

            <div class="col-md-2 col-sm-6">
                <h4 class="sdcgh-footer-title">Departments</h4>
                <ul class="sdcgh-footer-list">
                    <li><a href="<?php echo e(route('frontend.services')); ?>">Laboratory</a></li>
                    <li><a href="<?php echo e(route('frontend.services')); ?>">Pharmacy</a></li>
                    <li><a href="<?php echo e(route('frontend.doctors')); ?>">Medical Team</a></li>
                    <li><a href="<?php echo e(route('frontend.organizational-chart')); ?>">Org Chart</a></li>
                </ul>
            </div>

            <div class="col-md-4 col-sm-6">
                <h4 class="sdcgh-footer-title">Contact</h4>
                <div class="sdcgh-footer-contact">
                    <a href="tel:+63075292295"><i class="fa fa-phone"></i> +63 (075) 529-2295</a>
                    <a href="mailto:info@sgh.com"><i class="fa fa-envelope-o"></i> info@sgh.com</a>
                    <span><i class="fa fa-clock-o"></i> Hospital: 24/7 | Pharmacy: 8AM-6PM | Lab: 6AM-6PM</span>
                    <a href="<?php echo e(route('frontend.appointment')); ?>"><i class="fa fa-calendar-check-o"></i> Book an Appointment</a>
                </div>
            </div>
        </div>


        <div class="angle-up-btn">
            <a href="#top" class="smoothScroll wow fadeInUp" data-wow-delay="0.2s"><i class="fa fa-angle-up"></i></a>
        </div>
    </div>
</footer><?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views/frontend/home/layouts/footer.blade.php ENDPATH**/ ?>