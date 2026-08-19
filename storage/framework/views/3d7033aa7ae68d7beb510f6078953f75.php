<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
        
        
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
        <!-- Live Clock -->
        <li class="nav-item">
            <div class="nav-link" id="navbarClock" style="cursor: default; padding: 8px 15px !important; display: flex; flex-direction: column; align-items: center; min-width: 140px;">
                <span id="clock-time" style="font-size: 0.9rem; font-weight: 600;">00:00:00</span>
                <span id="clock-date" style="font-size: 0.75rem; color: #6c757d;">Loading...</span>
            </div>
        </li>

        <!-- Light/Dark Mode Toggle -->
        <li class="nav-item">
            <button type="button" class="nav-link btn-toggle-theme" id="themeToggleBtn" title="Toggle Dark/Light Mode" style="padding: 8px 12px;">
                <i class="fas fa-moon" id="themeIcon"></i>
            </button>
        </li>

        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('sale_create')): ?>
        <li class="nav-item dropdown">
            <a class="nav-link btn text-white" href="<?php echo e(route('backend.admin.cart.index')); ?>" style="background-color: #003d82; border-color: #003d82; margin: 0 8px; border-radius: 4px; padding: 5px 12px;">
                <i class="fas fa-cart-plus"> POS</i>
            </a>
        </li>
        <?php endif; ?>
        <li class="nav-item">
            <a class="nav-link btn bg-gradient-info text-white" href="<?php echo e(url('/')); ?>" target="_blank" style="margin: 0 8px; border-radius: 4px; padding: 5px 12px;">
                <i class="fas fa-globe"></i>
            </a>
        </li>
        <!-- Notifications Dropdown Menu -->
        <div id="notification-bell-mount"></div>
        <li class="nav-item">
            <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                <i class="fas fa-expand-arrows-alt"></i>
            </a>
        </li>
        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#">
                <i class="fas fa-user-circle"></i>
                <span class="d-sm-inline-block ml-2">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = auth()->user()->roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <span class="badge badge-primary"><?php echo e(ucfirst($role->name)); ?></span>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <span class="badge badge-secondary">User</span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </span>
                <i class="fas fa-angle-double-down"></i>
            </a>
            <div class="dropdown-menu ">
                <div class="dropdown-header">
                    <strong><?php echo e(auth()->user()->name); ?></strong>
                    <br>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = auth()->user()->roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <small class="text-muted"><?php echo e(ucfirst($role->name)); ?></small>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <small class="text-muted">No Role Assigned</small>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <div class="dropdown-divider"></div>
                <a href="<?php echo e(route('backend.admin.profile')); ?>" class="dropdown-item dropdown-footer">
                    <i class="fas fa-address-card"></i>
                    Profile
                </a>
                <div class="dropdown-divider"></div>
                <a href="<?php echo e(route('logout')); ?>" class="dropdown-item dropdown-footer">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </a>
            </div>
        </li>
    </ul>
</nav>

<!-- Clock and Theme Toggle Styles -->
<?php $__env->startPush('style'); ?>
<style>
    /* Clock and Theme Toggle Navbar Styles */
    #navbarClock {
        background-color: #1f2937;
        color: #ffffff;
        border-radius: 4px;
        margin: 0 8px;
    }

    #navbarClock #clock-date {
        color: #d1d5db !important;
    }

    .btn-toggle-theme {
        background: none;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        color: #495057;
        padding: 8px 12px !important;
        cursor: pointer;
        transition: all 0.3s ease;
        margin: 0 4px;
    }

    .btn-toggle-theme:hover {
        background-color: rgba(0, 0, 0, 0.05);
        color: #007bff;
    }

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

    body.dark-mode .btn-toggle-theme {
        border-color: #444;
        color: #e0e0e0;
    }

    body.dark-mode #navbarClock {
        background-color: #f3f4f6;
        color: #1f2937;
    }

    body.dark-mode #navbarClock #clock-date {
        color: #6b7280 !important;
    }
</style>
<?php $__env->stopPush(); ?>

<!-- Clock and Theme Toggle Scripts -->
<?php $__env->startPush('script'); ?>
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
<?php $__env->stopPush(); ?><?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views/backend/layouts/navbar.blade.php ENDPATH**/ ?>