<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
        {{-- <li class="nav-item d-none d-sm-inline-block">
            <a href="index3.html" class="nav-link">Home</a>
        </li> --}}
        {{-- <li class="nav-item d-none d-sm-inline-block">
            <a href="#" class="nav-link">Contact</a>
        </li> --}}
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
        <!-- Live Clock -->
        <li class="nav-item d-none d-md-block">
            <div id="navbarClock">
                <span id="clock-time">00:00:00</span>
                <span id="clock-date">Loading...</span>
            </div>
        </li>

        <!-- Light/Dark Mode Toggle -->
        <li class="nav-item">
            <button type="button" class="topbar-btn btn-toggle-theme" id="themeToggleBtn" title="Toggle Dark/Light Mode">
                <i class="fas fa-moon" id="themeIcon"></i>
            </button>
        </li>

        @can('sale_create')
        <li class="nav-item dropdown">
            <a class="topbar-btn topbar-pos" href="{{route('backend.admin.cart.index')}}">
                <i class="fas fa-cart-plus"></i> POS
            </a>
        </li>
        @endcan
        <li class="nav-item">
            <a class="topbar-btn topbar-site" href="{{ url('/') }}" target="_blank" title="Visit website">
                <i class="fas fa-globe"></i>
            </a>
        </li>
        <!-- Notifications Dropdown Menu -->
        <div id="notification-bell-mount"></div>
        <li class="nav-item d-none d-md-block">
            <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                <i class="fas fa-expand-arrows-alt"></i>
            </a>
        </li>
        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#">
                <i class="fas fa-user-circle"></i>
                <span class="d-none d-sm-inline-block ml-2">
                    @forelse(auth()->user()->roles as $role)
                        <span class="badge badge-primary">{{ ucfirst($role->name) }}</span>
                    @empty
                        <span class="badge badge-secondary">User</span>
                    @endforelse
                </span>
                <i class="fas fa-angle-double-down d-none d-sm-inline-block"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-right">
                <div class="dropdown-header">
                    <strong>{{ auth()->user()->name }}</strong>
                    <br>
                    @forelse(auth()->user()->roles as $role)
                        <small class="text-muted">{{ ucfirst($role->name) }}</small>
                    @empty
                        <small class="text-muted">No Role Assigned</small>
                    @endforelse
                </div>
                <div class="dropdown-divider"></div>
                <a href="{{ route('backend.admin.profile') }}" class="dropdown-item dropdown-footer">
                    <i class="fas fa-address-card"></i>
                    Profile
                </a>
                <div class="dropdown-divider"></div>
                <a href="{{ route('logout') }}" class="dropdown-item dropdown-footer">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </a>
            </div>
        </li>
    </ul>
</nav>

{{-- Printed here, not pushed: the style stack in the page head is already output when this file loads --}}
<style>
    .main-header .navbar-nav {
        align-items: center;
    }

    #navbarClock {
        display: flex;
        flex-direction: column;
        align-items: center;
        min-width: 130px;
        margin-right: 8px;
        line-height: 1.25;
        color: #1f2937;
    }

    #clock-time {
        font-size: 0.9rem;
        font-weight: 600;
    }

    #clock-date {
        font-size: 0.75rem;
        color: #6c757d;
    }

    .topbar-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        height: 38px;
        min-width: 38px;
        padding: 0 10px;
        margin: 0 4px;
        border: 1px solid transparent;
        border-radius: 8px;
        font-weight: 600;
        line-height: 1;
        cursor: pointer;
    }

    .topbar-pos,
    .topbar-pos:hover {
        background-color: #003d82;
        color: #fff;
    }

    .topbar-site,
    .topbar-site:hover {
        background-color: #138496;
        color: #fff;
    }

    .btn-toggle-theme {
        background: none;
        border-color: #cbd5e1;
        color: #495057;
    }

    .btn-toggle-theme:hover {
        background-color: rgba(0, 0, 0, 0.05);
        color: #007bff;
    }

    @media (max-width: 359.98px) {
        .topbar-btn {
            margin: 0 1px;
        }

        .main-header .nav-link {
            padding-right: .5rem;
            padding-left: .5rem;
        }
    }
</style>

<!-- Dark Mode Styles -->
@push('style')
<style>
    /* Dark Mode Theme */
    body.dark-mode {
        background-color: #1a1a1a !important;
        color: #e0e0e0 !important;
    }

    body.dark-mode .main-header {
        background-color: #222 !important;
        border-bottom: 1px solid #444 !important;
    }

    body.dark-mode .wrapper {
        background-color: #1a1a1a !important;
    }

    body.dark-mode .content-wrapper {
        background-color: #1a1a1a !important;
    }

    body.dark-mode .main-sidebar {
        background-color: #222 !important;
    }

    body.dark-mode .sidebar a {
        color: #e0e0e0 !important;
    }

    body.dark-mode .card {
        background-color: #2a2a2a !important;
        border-color: #444 !important;
        color: #e0e0e0 !important;
    }

    body.dark-mode .form-control,
    body.dark-mode input[type="text"],
    body.dark-mode input[type="email"],
    body.dark-mode input[type="password"],
    body.dark-mode textarea,
    body.dark-mode select {
        background-color: #2a2a2a !important;
        color: #e0e0e0 !important;
        border-color: #444 !important;
    }

    body.dark-mode .table {
        color: #e0e0e0;
        background-color: #2a2a2a;
    }

    body.dark-mode .table th {
        background-color: #222;
        color: #e0e0e0;
        border-color: #444;
    }

    body.dark-mode .table td {
        border-color: #444;
    }

    body.dark-mode .footer {
        background-color: #222;
        border-color: #444;
    }

    body.dark-mode .nav-pills .nav-link.active {
        background-color: #2196F3 !important;
    }

    body.dark-mode .btn-secondary {
        background-color: #444 !important;
        border-color: #555 !important;
    }

    body.dark-mode .btn-secondary:hover {
        background-color: #555 !important;
    }

    body.dark-mode .modal-content {
        background-color: #2a2a2a !important;
        color: #e0e0e0 !important;
        border-color: #444 !important;
    }

    body.dark-mode .modal-header {
        border-color: #444 !important;
    }

    body.dark-mode .modal-body {
        color: #e0e0e0 !important;
    }

    body.dark-mode .close {
        color: #e0e0e0 !important;
    }

    body.dark-mode .dropdown-menu {
        background-color: #2a2a2a !important;
        border-color: #444 !important;
    }

    body.dark-mode .dropdown-item {
        color: #e0e0e0 !important;
    }

    body.dark-mode .dropdown-item:hover,
    body.dark-mode .dropdown-item:focus {
        background-color: #3a3a3a !important;
        color: #e0e0e0 !important;
    }

    body.dark-mode .alert {
        background-color: #2a2a2a !important;
        border-color: #444 !important;
        color: #e0e0e0 !important;
    }
</style>
@endpush

<!-- Clock and Theme Toggle Scripts -->
@push('script')
<script>
    // Initialize clock
    function updateClock() {
        const now = new Date();
        const time = now.toLocaleTimeString('en-US', { 
            hour: '2-digit', 
            minute: '2-digit', 
            second: '2-digit',
            hour12: true 
        });
        const date = now.toLocaleDateString('en-US', { 
            weekday: 'short', 
            month: 'short', 
            day: '2-digit', 
            year: 'numeric' 
        });

        document.getElementById('clock-time').textContent = time;
        document.getElementById('clock-date').textContent = date;
    }

    // Update clock every second
    updateClock();
    setInterval(updateClock, 1000);

    // Theme Toggle Functionality
    const themeToggleBtn = document.getElementById('themeToggleBtn');
    const themeIcon = document.getElementById('themeIcon');
    const htmlElement = document.documentElement;

    // Load saved theme preference
    const savedTheme = localStorage.getItem('theme') || 'light';
    if (savedTheme === 'dark') {
        document.body.classList.add('dark-mode');
        themeIcon.classList.remove('fa-moon');
        themeIcon.classList.add('fa-sun');
    }

    // Theme toggle handler
    themeToggleBtn.addEventListener('click', function(e) {
        e.preventDefault();
        document.body.classList.toggle('dark-mode');
        
        if (document.body.classList.contains('dark-mode')) {
            localStorage.setItem('theme', 'dark');
            themeIcon.classList.remove('fa-moon');
            themeIcon.classList.add('fa-sun');
        } else {
            localStorage.setItem('theme', 'light');
            themeIcon.classList.remove('fa-sun');
            themeIcon.classList.add('fa-moon');
        }
    });
</script>
@endpush