<?php
$route = request()->route()->getName();
?>
<div class="sidebar">
    <!-- Sidebar user panel (optional) -->

    <!-- <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
            <img src="<?php echo e(auth()->user()->pro_pic); ?>" class="img-circle elevation-2" style="width: 2.5rem; height: 2.5rem;"
                alt="User Image">
        </div>
        <div class="info">
            <a href="<?php echo e(route('backend.admin.profile')); ?>" class="d-block">
                <?php echo e(auth()->user()->name); ?>

            </a>
        </div>
    </div> -->


    <!-- Sidebar Menu -->
    <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('dashboard_view')): ?>
            <li class="nav-item">
                <a href="<?php echo e(route('backend.admin.dashboard')); ?>"
                    class="nav-link <?php echo e($route === 'backend.admin.dashboard' ? 'active' : ''); ?>">
                    <i class="nav-icon fas fa-tachometer-alt"></i>
                    <p>
                        Dashboard
                    </p>
                </a>
            </li>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('sale_create')): ?>
            <li class="nav-item">
                <a href="<?php echo e(route('backend.admin.cart.index')); ?>"
                    class="nav-link <?php echo e($route === 'backend.admin.cart.index' ? 'active' : ''); ?>">
                    <i class="nav-icon fas fa-cart-plus"></i>
                    <p>
                        POS
                    </p>
                </a>
            </li>
            <?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasAnyPermission([
            //customer
            'customer_create',
            'customer_view',
            'customer_update',
            'customer_delete',
            'customer_sales',
            //supplier
            'supplier_create',
            'supplier_view',
            'supplier_update',
            'supplier_delete',
            ])): ?>
            <li class="nav-item <?php echo e(request()->routeIs(['backend.admin.customers.index', 'backend.admin.customers.create', 'backend.admin.customers.edit','backend.admin.suppliers.index', 'backend.admin.suppliers.create', 'backend.admin.suppliers.edit']) ? 'menu-open' : ''); ?>">
                <a href="#" class="nav-link">
                    <i class="fas fa-user-circle nav-icon"></i>
                    <p>
                        People
                        <i class="fas fa-angle-left right"></i>
                    </p>
                </a>
                <ul class="nav nav-treeview">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasAnyPermission(['customer_create','customer_view','customer_update','customer_delete'])): ?>
                    <li class="nav-item">
                        <a href="<?php echo e(route('backend.admin.customers.index')); ?>"
                            class="nav-link <?php echo e(request()->routeIs(['backend.admin.customers.index','backend.admin.customers.edit','backend.admin.customers.create']) ? 'active' : ''); ?>">
                            <i class="fas fa-circle nav-icon"></i>
                            <p>Customer</p>
                        </a>
                    </li>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasAnyPermission(['supplier_create','supplier_view','supplier_update','supplier_delete'])): ?>
                    <li class="nav-item">
                        <a href="<?php echo e(route('backend.admin.suppliers.index')); ?>"
                            class="nav-link <?php echo e(request()->routeIs(['backend.admin.suppliers.index','backend.admin.suppliers.edit','backend.admin.suppliers.create']) ? 'active' : ''); ?>">
                            <i class="fas fa-circle nav-icon"></i>
                            <p>Vendor</p>
                        </a>
                    </li>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </ul>
            </li>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasAnyPermission([
            'product_create',
            'product_view',
            'product_update',
            'product_delete',
            'product_import',
            'product_purchase',
            ])): ?>
            <li class="nav-item <?php echo e(request()->routeIs(['backend.admin.medicines.index', 'backend.admin.medicines.create', 'backend.admin.medicines.edit', 'backend.admin.brands.index', 'backend.admin.brands.create', 'backend.admin.brands.edit', 'backend.admin.categories.index', 'backend.admin.categories.create', 'backend.admin.categories.edit']) ? 'menu-open' : ''); ?>">
                <a href="#" class="nav-link <?php echo e(request()->routeIs(['backend.admin.medicines.index', 'backend.admin.medicines.create', 'backend.admin.medicines.edit', 'backend.admin.brands.index', 'backend.admin.brands.create', 'backend.admin.brands.edit', 'backend.admin.categories.index', 'backend.admin.categories.create', 'backend.admin.categories.edit']) ? 'active' : ''); ?>">

                    <i class="fas fa-box nav-icon"></i>
                    <p>
                        Medicines
                        <i class="fas fa-angle-left right"></i>
                    </p>
                </a>
                <ul class="nav nav-treeview">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasAnyPermission(['product_view','product_update','product_delete'])): ?>
                    <li class="nav-item">
                        <a href="<?php echo e(route('backend.admin.medicines.index')); ?>"
                            class="nav-link <?php echo e(request()->routeIs(['backend.admin.medicines.index', 'backend.admin.medicines.edit']) ? 'active' : ''); ?>">
                            <i class="fas fa-circle nav-icon"></i>
                            <p>Medicine List</p>
                        </a>
                    </li>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('product_create')): ?>
                    <li class="nav-item">
                        <a href="<?php echo e(route('backend.admin.medicines.create')); ?>"
                            class="nav-link <?php echo e(request()->routeIs(['backend.admin.medicines.create']) ? 'active' : ''); ?>">
                            <i class="fas fa-circle nav-icon"></i>
                            <p>Create Medicine</p>
                        </a>
                    </li>
                    <?php endif; ?>

                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('product_import')): ?>
                    <li class="nav-item">
                        <a href="<?php echo e(route('backend.admin.medicines.import')); ?>"
                            class="nav-link <?php echo e(request()->routeIs(['backend.admin.medicines.import']) ? 'active' : ''); ?>">
                            <i class="fas fa-circle nav-icon"></i>
                            <p>Import Medicine</p>
                        </a>
                    </li>
                    <?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasAnyPermission(['brand_create','brand_view','brand_update','brand_delete'])): ?>
                    <li class="nav-item">
                        <a href="<?php echo e(route('backend.admin.brands.index')); ?>"
                            class="nav-link <?php echo e(request()->routeIs(['backend.admin.brands.index', 'backend.admin.brands.create', 'backend.admin.brands.edit']) ? 'active' : ''); ?>">
                            <i class="fas fa-circle nav-icon"></i>
                            <p>Brand</p>
                        </a>
                    </li><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasAnyPermission(['category_create','category_view','category_update','category_delete'])): ?>
                    <li class="nav-item">
                        <a href="<?php echo e(route('backend.admin.categories.index')); ?>"
                            class="nav-link <?php echo e(request()->routeIs([ 'backend.admin.categories.index', 'backend.admin.categories.create', 'backend.admin.categories.edit']) ? 'active' : ''); ?>">
                            <i class="fas fa-circle nav-icon"></i>
                            <p>Category</p>
                        </a>
                    </li><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasAnyPermission(['unit_create','unit_view','unit_update','unit_delete'])): ?>
                    <li class="nav-item">
                        <a href="<?php echo e(route('backend.admin.units.index')); ?>"
                            class="nav-link <?php echo e(request()->routeIs([ 'backend.admin.units.index', 'backend.admin.units.create', 'backend.admin.units.edit']) ? 'active' : ''); ?>">
                            <i class="fas fa-circle nav-icon"></i>
                            <p>Unit</p>
                        </a>
                    </li>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </ul>
            </li>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasAnyPermission([
            'sale_view'
            ])): ?>
            <li class="nav-item">
                <a href="#" class="nav-link <?php echo e(request()->routeIs(['backend.admin.orders.index', 'backend.admin.orders.create', 'backend.admin.orders.edit']) ? 'menu-open' : ''); ?>">
                    <i class="fas fa-tags nav-icon"></i>
                    <p>
                        Sale
                        <i class="fas fa-angle-left right"></i>
                    </p>
                </a>
                <ul class="nav nav-treeview">
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('sale_view')): ?>
                    <li class="nav-item">
                        <a href="<?php echo e(route('backend.admin.orders.index')); ?>"
                            class="nav-link <?php echo e(request()->routeIs(['backend.admin.orders.index']) ? 'active' : ''); ?>">
                            <i class="fas fa-circle nav-icon"></i>
                            <p>Sale List</p>
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </li>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasAnyPermission([
            'purchase_create',
            'purchase_view',
            'purchase_update',
            'purchase_delete',
            ])): ?>
            <li class="nav-item">
                <a href="#" class="nav-link <?php echo e(request()->routeIs(['backend.admin.purchase.index', 'backend.admin.purchase.create', 'backend.admin.purchase.edit', 'backend.admin.purchase.approval']) ? 'menu-open' : ''); ?>">
                    <i class="fas fa-shopping-bag nav-icon"></i>
                    <p>
                        Purchase
                        <i class="fas fa-angle-left right"></i>
                    </p>
                </a>
                <ul class="nav nav-treeview">
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('purchase_view')): ?>
                    <li class="nav-item">
                        <a href="<?php echo e(route('backend.admin.purchase.index')); ?>"
                            class="nav-link <?php echo e(request()->routeIs(['backend.admin.purchase.index']) ? 'active' : ''); ?>">
                            <i class="fas fa-circle nav-icon"></i>
                            <p>Purchase List</p>
                        </a>
                    </li>
                    <?php endif; ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('purchase_create')): ?>
                    <li class="nav-item">
                        <a href="<?php echo e(route('backend.admin.purchase.create')); ?>"
                            class="nav-link <?php echo e(request()->routeIs(['backend.admin.purchase.create']) ? 'active' : ''); ?>">
                            <i class="fas fa-circle nav-icon"></i>
                            <p>Purchase Create</p>
                        </a>
                    </li>
                    <?php endif; ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('purchase_update')): ?>
                    <li class="nav-item">
                        <a href="<?php echo e(route('backend.admin.purchase.approval')); ?>"
                            class="nav-link <?php echo e(request()->routeIs(['backend.admin.purchase.approval']) ? 'active' : ''); ?>">
                            <i class="fas fa-circle nav-icon"></i>
                            <p>Purchase Approval</p>
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </li>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('reports_inventory')): ?>
            <li class="nav-item <?php echo e(request()->routeIs(['backend.admin.global-stock.overview', 'backend.admin.inventory.report', 'backend.admin.batch-stock.report']) ? 'menu-open' : ''); ?>">
                <a href="#" class="nav-link <?php echo e(request()->routeIs(['backend.admin.global-stock.overview', 'backend.admin.inventory.report', 'backend.admin.batch-stock.report']) ? 'active' : ''); ?>">
                    <i class="fas fa-warehouse nav-icon"></i>
                    <p>
                        Inventory
                        <i class="fas fa-angle-left right"></i>
                    </p>
                </a>
                <ul class="nav nav-treeview">
                    <li class="nav-item">
                        <a href="<?php echo e(route('backend.admin.global-stock.overview')); ?>"
                            class="nav-link <?php echo e(request()->routeIs(['backend.admin.global-stock.overview']) ? 'active' : ''); ?>">
                            <i class="fas fa-circle nav-icon"></i>
                            <p>Global Stock Overview</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?php echo e(route('backend.admin.inventory.report')); ?>"
                            class="nav-link <?php echo e(request()->routeIs(['backend.admin.inventory.report']) ? 'active' : ''); ?>">
                            <i class="fas fa-circle nav-icon"></i>
                            <p>Inventory Report</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?php echo e(route('backend.admin.batch-stock.report')); ?>"
                            class="nav-link <?php echo e(request()->routeIs(['backend.admin.batch-stock.report']) ? 'active' : ''); ?>">
                            <i class="fas fa-circle nav-icon"></i>
                            <p>Batch Stock</p>
                        </a>
                    </li>
                </ul>
            </li>
            <?php endif; ?>
            
            
            <li class="nav-item">
                <a href="<?php echo e(route('backend.admin.returns.index')); ?>"
                    class="nav-link <?php echo e(request()->routeIs(['backend.admin.returns.index', 'backend.admin.returns.show']) ? 'active' : ''); ?>">
                    <i class="nav-icon fas fa-undo"></i>
                    <p>
                        Returns
                    </p>
                </a>
            </li>
            

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasAnyPermission([
            'prescriber_create',
            'prescriber_view',
            'prescriber_update',
            'prescriber_delete',
            'prescription_create',
            'prescription_view',
            'prescription_update',
            'prescription_delete',
            ])): ?>
            <li class="nav-item <?php echo e(request()->routeIs(['backend.admin.prescribers.index', 'backend.admin.prescribers.create', 'backend.admin.prescribers.edit', 'backend.admin.prescriptions.index', 'backend.admin.prescriptions.create', 'backend.admin.prescriptions.edit', 'backend.admin.prescriptions.show']) ? 'menu-open' : ''); ?>">
                <a href="#" class="nav-link <?php echo e(request()->routeIs(['backend.admin.prescribers.index', 'backend.admin.prescribers.create', 'backend.admin.prescribers.edit', 'backend.admin.prescriptions.index', 'backend.admin.prescriptions.create', 'backend.admin.prescriptions.edit', 'backend.admin.prescriptions.show']) ? 'active' : ''); ?>">
                    <i class="fas fa-hospital nav-icon"></i>
                    <p>
                        Healthcare
                        <i class="fas fa-angle-left right"></i>
                    </p>
                </a>
                <ul class="nav nav-treeview">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasAnyPermission(['prescriber_create','prescriber_view','prescriber_update','prescriber_delete'])): ?>
                    <li class="nav-item">
                        <a href="<?php echo e(route('backend.admin.prescribers.index')); ?>"
                            class="nav-link <?php echo e(request()->routeIs(['backend.admin.prescribers.index', 'backend.admin.prescribers.create', 'backend.admin.prescribers.edit']) ? 'active' : ''); ?>">
                            <i class="fas fa-circle nav-icon"></i>
                            <p>Prescribers</p>
                        </a>
                    </li>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasAnyPermission(['prescription_create','prescription_view','prescription_update','prescription_delete'])): ?>
                    <li class="nav-item">
                        <a href="<?php echo e(route('backend.admin.prescriptions.index')); ?>"
                            class="nav-link <?php echo e(request()->routeIs(['backend.admin.prescriptions.index', 'backend.admin.prescriptions.create', 'backend.admin.prescriptions.edit', 'backend.admin.prescriptions.show']) ? 'active' : ''); ?>">
                            <i class="fas fa-circle nav-icon"></i>
                            <p>Prescriptions</p>
                        </a>
                    </li>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <li class="nav-item">
                        <a href="<?php echo e(route('backend.admin.services.index')); ?>"
                            class="nav-link <?php echo e(request()->routeIs(['backend.admin.services.index', 'backend.admin.services.create', 'backend.admin.services.edit']) ? 'active' : ''); ?>">
                            <i class="fas fa-circle nav-icon"></i>
                            <p>Services</p>
                        </a>
                    </li>
                </ul>
            </li>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            

            
            <li class="nav-item">
                <a href="<?php echo e(route('backend.admin.notifications.list')); ?>"
                    class="nav-link <?php echo e(request()->routeIs(['backend.admin.notifications.list']) ? 'active' : ''); ?>">
                    <i class="nav-icon fas fa-bell"></i>
                    <p>
                        Notifications
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->notifications()->unread()->exists()): ?>
                            <span class="badge badge-danger right"><?php echo e(auth()->user()->notifications()->unread()->count()); ?></span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </p>
                </a>
            </li>
            

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasAnyPermission([
            'reports_summary',
            'reports_sales',
            'reports_inventory',
            'reports_returns',
            ])): ?>
            <li class="nav-item">
                <a href="#" class="nav-link <?php echo e(request()->routeIs(['backend.admin.sale.report','backend.admin.sale.summery','backend.admin.returns.report']) ? 'menu-open' : ''); ?>">
                    <i class="fas fa-chart-bar nav-icon"></i>
                    <p>
                        Reports
                        <i class="fas fa-angle-left right"></i>
                    </p>
                </a>
                <ul class="nav nav-treeview">
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('reports_summary')): ?>
                    <li class="nav-item">
                        <a href="<?php echo e(route('backend.admin.sale.summery')); ?>"
                            class="nav-link <?php echo e(request()->routeIs(['backend.admin.sale.summery']) ? 'active' : ''); ?>">
                            <i class="fas fa-circle nav-icon"></i>
                            <p>Sales Summary</p>
                        </a>
                    </li>
                    <?php endif; ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('reports_sales')): ?>
                    <li class="nav-item">
                        <a href="<?php echo e(route('backend.admin.sale.report')); ?>"
                            class="nav-link <?php echo e(request()->routeIs(['backend.admin.sale.report']) ? 'active' : ''); ?>">
                            <i class="fas fa-circle nav-icon"></i>
                            <p>Sales</p>
                        </a>
                    </li>
                    <?php endif; ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('reports_returns')): ?>
                    <li class="nav-item">
                        <a href="<?php echo e(route('backend.admin.returns.report')); ?>"
                            class="nav-link <?php echo e(request()->routeIs(['backend.admin.returns.report']) ? 'active' : ''); ?>">
                            <i class="fas fa-circle nav-icon"></i>
                            <p>Returns</p>
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </li>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasAnyPermission([
            //currency
            'currency_create',
            'currency_view',
            'currency_update',
            'currency_delete',
            'currency_set_default',
            //role
            'role_create',
            'role_view',
            'role_update',
            'role_delete',
            'permission_view',
            //user
            'user_create',
            'user_view',
            'user_update',
            'user_delete',
            'user_suspend',
            //setting
            'website_settings',
            'contact_settings',
            'socials_settings',
            'style_settings',
            'custom_settings',
            'notification_settings',
            'website_status_settings',
            'invoice_settings',
            ])): ?>
            <li class="nav-header">SETTINGS</li>

            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="fas fa-cog nav-icon"></i>
                    <p>
                        Website Settings
                        <i class="fas fa-angle-left right"></i>
                    </p>
                </a>
                <ul class="nav nav-treeview">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasAnyPermission([
                    'website_settings',
                    'contact_settings',
                    'socials_settings',
                    'style_settings',
                    'custom_settings',
                    'notification_settings',
                    'website_status_settings',
                    'invoice_settings',
                    ])): ?>
                    <li class="nav-item">
                        <a href="<?php echo e(route('backend.admin.settings.website.general')); ?>?active-tab=website-info"
                            class="nav-link <?php echo e($route === 'backend.admin.settings.website.general' ? 'active' : ''); ?>">
                            <i class="fas fa-circle nav-icon"></i>
                            <p>General Settings</p>
                        </a>
                    </li>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasAnyPermission(['currency_create','currency_view','currency_update','currency_delete'])): ?>
                    <li class="nav-item">
                        <a href="<?php echo e(route('backend.admin.currencies.index')); ?>"
                            class="nav-link <?php echo e(request()->routeIs([ 'backend.admin.currencies.index', 'backend.admin.currencies.create', 'backend.admin.currencies.edit']) ? 'active' : ''); ?>">
                            <i class="fas fa-coins nav-icon"></i>
                            <p>Currency</p>
                        </a>
                    </li>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasAnyPermission([
                    'role_create',
                    'role_view',
                    'role_update',
                    'role_delete',
                    'permission_view',
                    ])): ?>
                    <li class="nav-item">
                        <a href="#" class="nav-link d-flex justify-content-between align-items-center">
                            <span>
                                <i class="fas fa-chevron-circle-right nav-icon"></i>
                                Roles & Permissions
                            </span>
                            <span class="d-flex justify-content-between align-items-center">
                                <i class="fas fa-angle-left right"></i>
                            </span>
                        </a>
                        <ul class="nav nav-treeview">
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('role_view')): ?>
                            <li class="nav-item">
                                <a href="<?php echo e(route('backend.admin.roles')); ?>"
                                    class="nav-link <?php echo e($route === 'backend.admin.roles' ? 'active' : ''); ?>">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Roles</p>
                                </a>
                            </li>
                            <?php endif; ?>
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('permission_view')): ?>
                            <li class="nav-item">
                                <a href="<?php echo e(route('backend.admin.permissions')); ?>"
                                    class="nav-link <?php echo e($route === 'backend.admin.permissions' ? 'active' : ''); ?>">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Permissions</p>
                                </a>
                            </li>
                            <?php endif; ?>
                        </ul>
                    </li>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasAnyPermission([
                    //user
                    'user_create',
                    'user_view',
                    'user_update',
                    'user_delete',
                    'user_suspend',
                    ])): ?>
                    <li class="nav-item">
                        <a href="<?php echo e(route('backend.admin.users')); ?>"
                            class="nav-link <?php echo e($route === 'backend.admin.users' ? 'active' : ''); ?>">
                            <i class="fas fa-circle nav-icon"></i>
                            <p>User Management</p>
                        </a>
                    </li>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </ul>
            </li>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </ul>
    </nav>
    <!-- /.sidebar-menu -->
</div>

<script>
    // Get all elements with the nav-treeview class
    const treeviewElements = document.querySelectorAll('.nav-treeview');

    // Iterate over each treeview element
    treeviewElements.forEach(treeviewElement => {
        // Check if it has the nav-link and active classes
        const navLinkElements = treeviewElement.querySelectorAll('.nav-link.active');

        // If there are nav-link elements with the active class, log the treeview element
        if (navLinkElements.length > 0) {
            // Add the menu-open class to the parent nav-item
            const parentNavItem = treeviewElement.closest('.nav-item');
            if (parentNavItem) {
                parentNavItem.classList.add('menu-open');
            }

            // Add the active class to the immediate child nav-link
            const childNavLink = parentNavItem.querySelector('.nav-link');
            if (childNavLink) {
                childNavLink.classList.add('active');
            }
        }
    });
</script><?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views\backend\layouts\sidebar.blade.php ENDPATH**/ ?>