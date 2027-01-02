<style>
    /* ===== Merido-style Navbar ===== */
    .sdcgh-nav {
        border: 0;
        margin-bottom: 0;
        background: #ffffff;
        box-shadow: 0 4px 20px rgba(13, 39, 74, 0.10);
        position: sticky;
        top: 0;
        z-index: 999;
    }

    .sdcgh-nav .container {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 12px;
        padding-bottom: 12px;
        padding-left: 0 !important;
        padding-right: 15px;
        flex-wrap: nowrap;
    }

    /* Brand / Logo */
    .sdcgh-nav .navbar-brand {
        display: flex;
        align-items: center;
        gap: 10px;
        white-space: nowrap;
        height: auto;
        padding: 0;
        flex-shrink: 0;
        margin-left: 0 !important;
    }

    .sdcgh-nav-logo {
        height: 48px;
        width: auto;
        display: block;
        border-radius: 999px;
    }

    .sdcgh-nav-title {
        color: #0f4c8a;
        font-size: 15px;
        line-height: 1.2;
        font-weight: 700;
        letter-spacing: 0.01em;
    }

    /* Nav links – centered */
    .sdcgh-nav-links {
        display: flex;
        align-items: center;
        gap: 2px;
        list-style: none;
        margin: 0;
        padding: 0;
        flex: 1;
        justify-content: center;
    }

    .sdcgh-nav-links > li > a {
        color: #34475d;
        font-size: 14.5px;
        font-weight: 600;
        padding: 8px 13px;
        border-radius: 999px;
        text-decoration: none;
        display: block;
        transition: color 0.2s, background 0.2s;
        white-space: nowrap;
    }

    .sdcgh-nav-links > li > a:hover,
    .sdcgh-nav-links > li.active > a {
        color: #0a4f9b;
        background: #edf4ff;
    }

    /* Dropdown */
    .sdcgh-nav-links > li.dropdown > a .caret { margin-left: 3px; }

    .sdcgh-nav-links .dropdown-menu {
        border: 1px solid #e2ecf7;
        border-radius: 10px;
        box-shadow: 0 8px 24px rgba(13,39,74,0.12);
        padding: 6px 0;
        min-width: 180px;
        margin-top: 4px;
    }

    .sdcgh-nav-links .dropdown-menu > li > a {
        color: #34475d;
        font-size: 14px;
        font-weight: 500;
        padding: 8px 18px;
        transition: background 0.15s;
    }

    .sdcgh-nav-links .dropdown-menu > li > a:hover {
        background: #edf4ff;
        color: #0a4f9b;
    }

    /* Right section: hotline + appointment btn */
    .sdcgh-nav-right {
        display: flex;
        align-items: center;
        gap: 20px;
        flex-shrink: 0;
    }

    .sdcgh-hotline {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .sdcgh-hotline .hotline-icon {
        width: 38px;
        height: 38px;
        background: #edf4ff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #0f5fb2;
        font-size: 16px;
    }

    .sdcgh-hotline .hotline-text small {
        display: block;
        font-size: 11px;
        color: #888;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        line-height: 1;
    }

    .sdcgh-hotline .hotline-text strong {
        display: block;
        font-size: 14px;
        color: #1a2d45;
        font-weight: 700;
        line-height: 1.4;
        white-space: nowrap;
    }

    .sdcgh-appt-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: #1565d8;
        color: #fff !important;
        font-size: 14px;
        font-weight: 700;
        padding: 11px 22px;
        border-radius: 999px;
        text-decoration: none !important;
        white-space: nowrap;
        box-shadow: 0 6px 18px rgba(21, 101, 216, 0.30);
        transition: background 0.2s, box-shadow 0.2s, transform 0.15s;
    }

    .sdcgh-appt-btn:hover {
        background: #0f50b8;
        box-shadow: 0 8px 22px rgba(21, 101, 216, 0.38);
        transform: translateY(-1px);
        color: #fff !important;
    }

    .sdcgh-appt-btn i { font-size: 13px; }

    /* Mobile toggler */
    .sdcgh-nav-toggler {
        display: none;
        background: none;
        border: 1px solid #cddcec;
        border-radius: 6px;
        padding: 6px 10px;
        cursor: pointer;
        flex-direction: column;
        gap: 4px;
    }

    .sdcgh-nav-toggler span {
        display: block;
        width: 22px;
        height: 2px;
        background: #34475d;
        border-radius: 2px;
    }

    /* Mobile collapse */
    @media (max-width: 1199px) {
        .sdcgh-nav .container {
            flex-wrap: wrap;
            padding: 10px 15px !important;
        }

        /* Bootstrap's clearfix boxes count as flex items and shift the logo and menu button */
        .sdcgh-nav .container::before,
        .sdcgh-nav .container::after { display: none; }

        /* Let a long hospital name wrap on narrow phones instead of pushing the button down */
        .sdcgh-nav .navbar-brand {
            flex: 1 1 0;
            min-width: 0;
            white-space: normal;
        }

        .sdcgh-nav-logo { flex-shrink: 0; }

        .sdcgh-nav-toggler {
            display: flex;
            flex-shrink: 0;
            margin-left: 8px;
        }

        /* The button is blue on every page, so dark bars were hard to see */
        .sdcgh-nav-toggler span { background: #fff; }

        .sdcgh-nav-links,
        .sdcgh-nav-right {
            display: none;
            flex: 0 0 100%;
            width: 100%;
        }

        .sdcgh-nav-links.open,
        .sdcgh-nav-right.open {
            display: flex;
        }

        .sdcgh-nav-links {
            flex-direction: column;
            align-items: flex-start;
            gap: 0;
            padding: 8px 0;
        }

        .sdcgh-nav-links > li { width: 100%; }

        .sdcgh-nav-links > li > a {
            border-radius: 8px;
            padding: 10px 14px;
        }

        .sdcgh-nav-right {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
            padding: 10px 0 6px;
        }

        .sdcgh-nav-title { font-size: 16px; }
        .sdcgh-nav-logo { height: 38px; }
    }

    @media (max-width: 576px) {
        .sdcgh-appt-btn {
            align-self: stretch;
            justify-content: center;
        }
    }
</style>

@php
    $logoPath = readConfig('site_logo');
    // The home page has its own logo; the other pages use the one from the settings
    $logoUrl = request()->routeIs('frontend.home') ? asset('assets/images/hospital-logo-home.png') : assetImage($logoPath);
@endphp

<nav class="sdcgh-nav" id="navbar-main">
    <div class="container">

        {{-- Brand --}}
        <a href="{{ route('frontend.home') }}" class="navbar-brand">
            <img src="{{ $logoUrl }}?v={{ time() }}" alt="Hospital Logo" class="sdcgh-nav-logo">
            <span class="sdcgh-nav-title">Sto.Niño De Casipit Hospital</span>
        </a>

        {{-- Mobile toggler --}}
        <button class="sdcgh-nav-toggler" id="sdcgh-toggler" aria-label="Toggle navigation">
            <span></span><span></span><span></span>
        </button>

        {{-- Nav links --}}
        <ul class="sdcgh-nav-links" id="sdcgh-nav-links">
            <li class="{{ request()->routeIs('frontend.home') ? 'active' : '' }}">
                <a href="{{ route('frontend.home') }}">Home</a>
            </li>
            <li class="{{ request()->routeIs('frontend.about') ? 'active' : '' }}">
                <a href="{{ route('frontend.about') }}">About</a>
            </li>
            <li class="{{ request()->routeIs('frontend.services') ? 'active' : '' }}">
                <a href="{{ route('frontend.services') }}">Services</a>
            </li>
            <li class="dropdown {{ in_array(request()->route()->getName(), ['frontend.shop', 'frontend.news']) ? 'active' : '' }}">
                <a href="#" data-toggle="dropdown">Pages <span class="caret"></span></a>
                <ul class="dropdown-menu">
                    <li class="{{ request()->routeIs('frontend.shop') ? 'active' : '' }}">
                        <a href="{{ route('frontend.shop') }}">Shop</a>
                    </li>
                    <li class="{{ request()->routeIs('frontend.news') ? 'active' : '' }}">
                        <a href="{{ route('frontend.news') }}">News</a>
                    </li>
                    <li class="{{ request()->routeIs('login') ? 'active' : '' }}">
                        <a href="{{ route('login') }}">Login</a>
                    </li>
                </ul>
            </li>
            <li class="dropdown {{ in_array(request()->route()->getName(), ['frontend.doctors', 'frontend.organizational-chart']) ? 'active' : '' }}">
                <a href="#" data-toggle="dropdown">Our Team <span class="caret"></span></a>
                <ul class="dropdown-menu">
                    <li class="{{ request()->routeIs('frontend.doctors') ? 'active' : '' }}">
                        <a href="{{ route('frontend.doctors') }}">Doctors</a>
                    </li>
                    <li class="{{ request()->routeIs('frontend.organizational-chart') ? 'active' : '' }}">
                        <a href="{{ route('frontend.organizational-chart') }}">Org Chart</a>
                    </li>
                </ul>
            </li>
            <li class="{{ request()->routeIs('frontend.appointment') ? 'active' : '' }}">
                <a href="{{ route('frontend.appointment', ['type' => 'question']) }}">Contact</a>
            </li>
        </ul>

        {{-- Right: hotline + appointment --}}
        <div class="sdcgh-nav-right" id="sdcgh-nav-right">
            <div class="sdcgh-hotline">
                <div class="hotline-icon">
                    <i class="fa fa-phone"></i>
                </div>
                <div class="hotline-text">
                    <small>Hotline:</small>
                    <strong>+63 (075) 529-2295</strong>
                </div>
            </div>
            <a href="{{ route('frontend.appointment') }}" class="sdcgh-appt-btn">
                Appointment <i class="fa fa-plus"></i>
            </a>
        </div>

    </div>
</nav>

<script>
    (function () {
        var toggler = document.getElementById('sdcgh-toggler');
        var links   = document.getElementById('sdcgh-nav-links');
        var right   = document.getElementById('sdcgh-nav-right');
        if (toggler) {
            toggler.addEventListener('click', function () {
                links.classList.toggle('open');
                right.classList.toggle('open');
            });
        }
    })();
</script>