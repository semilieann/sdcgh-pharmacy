<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<section class="content">
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('dashboard_view')): ?>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box">
                    <span class="info-box-icon bg-info elevation-1"><i class="fas fa-cog"></i></span>

                    <div class="info-box-content">
                        <span class="info-box-text">Sale SubTotal</span>
                        <span class="info-box-number">
                            <?php echo e(currency()->symbol??''); ?> <?php echo e(number_format($sub_total,2,'.',',')); ?>

                            <small></small>
                        </span>
                    </div>
                    <!-- /.info-box-content -->
                </div>
                <!-- /.info-box -->
            </div>
            <!-- /.col -->
            <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box mb-3">
                    <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-thumbs-up"></i></span>

                    <div class="info-box-content">
                        <span class="info-box-text">Sale Discount</span>
                        <span class="info-box-number"><?php echo e(currency()->symbol??''); ?> <?php echo e(number_format($discount,2,'.',',')); ?></span>
                    </div>
                    <!-- /.info-box-content -->
                </div>
                <!-- /.info-box -->
            </div>
            <!-- /.col -->

            <!-- fix for small devices only -->
            <div class="clearfix hidden-md-up"></div>

            <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box mb-3">
                    <span class="info-box-icon bg-success elevation-1"><i class="fas fa-shopping-cart"></i></span>

                    <div class="info-box-content">
                        <span class="info-box-text">Sale</span>
                        <span class="info-box-number"><?php echo e(currency()->symbol??''); ?> <?php echo e(number_format($total,2,'.',',')); ?></span>
                    </div>
                    <!-- /.info-box-content -->
                </div>
                <!-- /.info-box -->
            </div>
            <!-- /.col -->
            <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box mb-3">
                    <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-users"></i></span>

                    <div class="info-box-content">
                        <span class="info-box-text">Sale Due </span>
                        <span class="info-box-number"><?php echo e(currency()->symbol??''); ?> <?php echo e(number_format($due,2,'.',',')); ?></span>
                    </div>
                    <!-- /.info-box-content -->
                </div>
                <!-- /.info-box -->
            </div>
            <!-- /.col -->
        </div>

        <!-- Small boxes (Stat box) -->
        <div class="row">
            <div class="col-lg-3 col-6">
                <!-- small box -->
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3><?php echo e($total_customer); ?></h3>
                        <p>Customers</p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-bag"></i>
                    </div>
                    <a href="<?php echo e(route('backend.admin.customers.index')); ?>" class="small-box-footer">
                        More info
                        <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
            <!-- ./col -->
            <div class="col-lg-3 col-6">
                <!-- small box -->
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3><?php echo e($total_product); ?></h3>
                        <p>Medicines</p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-stats-bars"></i>
                    </div>
                    <a href="<?php echo e(route('backend.admin.medicines.index')); ?>" class="small-box-footer">
                        More info
                        <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
            <!-- ./col -->
            <div class="col-lg-3 col-6">
                <!-- small box -->
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3><?php echo e($total_order); ?></h3>
                        <p>Sale</p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-person-add"></i>
                    </div>
                    <a href="<?php echo e(route('backend.admin.orders.index')); ?>" class="small-box-footer">
                        More info
                        <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
            <!-- ./col -->
            <div class="col-lg-3 col-6">
                <!-- small box -->
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h3><?php echo e($total_sale_item); ?></h3>
                        <p>Sale Item</p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-pie-graph"></i>
                    </div>
                    <a href="<?php echo e(route('backend.admin.orders.index')); ?>" class="small-box-footer">
                        More info
                        <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
            <!-- ./col -->
        </div>
        <!-- /.row -->

        <!-- Recent Activity & Top Stores Section -->
        <div class="row mt-4">
            <!-- Recent Activity Feed -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header border-bottom">
                        <h5 class="mb-0">
                            <i class="fas fa-history mr-2"></i>Recent Activity Feed
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="activity-feed">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $recentOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div class="activity-item mb-3 pb-3 border-bottom">
                                    <div class="d-flex align-items-start">
                                        <div class="activity-icon mr-3">
                                            <i class="fas fa-receipt text-warning"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->total >= 1000): ?>
                                                    <strong>High-Value Sale:</strong>
                                                <?php else: ?>
                                                    <strong>Sale:</strong>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                INV-<?php echo e($order->id); ?> - <?php echo e(currency()->symbol); ?><?php echo e(number_format($order->total, 2)); ?>

                                            </h6>
                                            <small class="text-muted">
                                                <?php
                                                    $hoursAgo = $order->created_at->diffInHours(now());
                                                    $daysAgo = $order->created_at->diffInDays(now());
                                                ?>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($hoursAgo < 24): ?>
                                                    <?php echo e($hoursAgo); ?> hours ago
                                                <?php elseif($daysAgo < 7): ?>
                                                    <?php echo e($daysAgo); ?> days ago
                                                <?php else: ?>
                                                    <?php echo e($order->created_at->format('M d, Y')); ?>

                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <p class="text-muted text-center py-4">No recent activity</p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Top Performing Stores -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header border-bottom">
                        <h5 class="mb-0">
                            <i class="fas fa-star mr-2"></i>Top Performing Stores
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="top-stores-list">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $topStores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $store): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div class="store-item d-flex align-items-center justify-content-between mb-3 pb-3 border-bottom">
                                    <div class="d-flex align-items-center flex-grow-1">
                                        <div class="store-rank mr-3">
                                            <span class="badge badge-warning" style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; font-size: 18px; font-weight: bold;">
                                                <?php echo e($index + 1); ?>

                                            </span>
                                        </div>
                                        <div class="store-info">
                                            <h6 class="mb-1"><?php echo e($store->name); ?></h6>
                                            <small class="text-muted"><?php echo e($store->transaction_count); ?> transactions</small>
                                        </div>
                                    </div>
                                    <div class="store-sales text-right ml-2">
                                        <strong class="text-success d-block">
                                            <?php echo e(currency()->symbol); ?><?php echo e(number_format($store->total_sales ?? 0, 2)); ?>

                                        </strong>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <p class="text-muted text-center py-4">No store data available</p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Return Items Section -->
        <div class="row mt-4">
            <!-- Customer Returns -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header border-bottom bg-light">
                        <h5 class="mb-0">
                            <i class="fas fa-undo mr-2 text-danger"></i>Customer Returns
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="returns-list">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $customerReturns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $return): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div class="return-item d-flex align-items-start mb-3 pb-3 border-bottom">
                                    <div class="return-icon mr-3">
                                        <span class="badge badge-danger rounded-circle" style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-exclamation"></i>
                                        </span>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">
                                            <?php echo e($return->product->name ?? 'Product'); ?>

                                            <span class="badge badge-danger ml-2"><?php echo e($return->return_quantity); ?> returned</span>
                                        </h6>
                                        <small class="text-muted d-block">Order #<?php echo e($return->order_id); ?></small>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($return->return_reason): ?>
                                            <small class="text-danger d-block">Reason: <?php echo e($return->return_reason); ?></small>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                    <div class="ml-2">
                                        <strong class="text-danger d-block text-right">
                                            <?php echo e(currency()->symbol); ?><?php echo e(number_format($return->return_quantity * ($return->total / $return->quantity), 2)); ?>

                                        </strong>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <p class="text-muted text-center py-4">No customer returns</p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Supplier Returns -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header border-bottom bg-light">
                        <h5 class="mb-0">
                            <i class="fas fa-arrow-left mr-2 text-warning"></i>Supplier Returns
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="returns-list">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $supplierReturns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $return): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div class="return-item d-flex align-items-start mb-3 pb-3 border-bottom">
                                    <div class="return-icon mr-3">
                                        <span class="badge badge-warning rounded-circle" style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-cube"></i>
                                        </span>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">
                                            <?php echo e($return->product->name ?? 'Product'); ?>

                                            <span class="badge badge-warning ml-2"><?php echo e($return->return_quantity); ?> returned</span>
                                        </h6>
                                        <small class="text-muted d-block">
                                            Supplier: <?php echo e($return->purchase->supplier->name ?? 'Unknown'); ?>

                                        </small>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($return->return_reason): ?>
                                            <small class="text-warning d-block">Reason: <?php echo e($return->return_reason); ?></small>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                    <div class="ml-2">
                                        <strong class="text-warning d-block text-right">
                                            <?php echo e(currency()->symbol); ?><?php echo e(number_format($return->return_quantity * ($return->price), 2)); ?>

                                        </strong>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <p class="text-muted text-center py-4">No supplier returns</p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-6">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Daily Total Sales <small><?php echo e($dateRange); ?></small></h5>
                        <div class="input-group w-auto">
                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="far fa-calendar-alt"></i>
                                </span>
                            </div>
                            <input type="text" class="form-control" id="reservation" style="width: 180px;">
                        </div>
                    </div>

                    <div class="card-body">
                        <canvas id="dailySaleLineChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Monthly Total Sales <small>for <?php echo e($currentYear); ?></small></h5>
                    </div>
                    <div class="card-body">
                        <canvas id="barChartYear"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
    <!-- /.container-fluid -->
</section>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('script'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const dailySaleChart = document.getElementById('dailySaleLineChart');
    const barChartYear = document.getElementById('barChartYear');

    new Chart(dailySaleChart, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($dates, 15, 512) ?>,
            datasets: [{
                label: 'Sales',
                data: <?php echo json_encode($totalAmounts, 15, 512) ?>,
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    new Chart(barChartYear, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($months, 15, 512) ?>,
            datasets: [{
                label: 'Sales',
                data: <?php echo json_encode($totalAmountMonth, 15, 512) ?>,
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
<script>
    $(function() {
        //Date range picker
        $('#reservation').daterangepicker().on('apply.daterangepicker', function(e, picker) {
            let selectedDateRange = picker.startDate.format('YYYY-MM-DD') + ' to ' + picker.endDate.format('YYYY-MM-DD');

            // Update URL with daterange query parameter
            let url = new URL(window.location.href);
            url.searchParams.set('daterange', selectedDateRange);
            window.location.href = url.toString();
        });

    })
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('backend.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views\backend\index.blade.php ENDPATH**/ ?>