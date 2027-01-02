<?php

use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\ChatController;
use App\Http\Controllers\Backend\Medicine\BatchStockController;
use App\Http\Controllers\Backend\Medicine\BatchStockApprovalController;
use App\Http\Controllers\Backend\Report\ReportController;
use App\Http\Controllers\Backend\SupplierController;
use App\Http\Controllers\CustomerController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Backend\Medicine\CategoryController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\RolePermission\PermissionController;
use App\Http\Controllers\Backend\Pos\OrderController;
use App\Http\Controllers\Backend\Medicine\BrandController;
use App\Http\Controllers\Backend\Medicine\PurchaseController;
use App\Http\Controllers\Backend\RolePermission\RoleController;
use App\Http\Controllers\Backend\Medicine\UnitController;
use App\Http\Controllers\Backend\ReturnsController;
use App\Http\Controllers\Backend\WebsiteSettingController;
use App\Http\Controllers\Backend\NotificationController;
use App\Http\Controllers\Backend\PrescriberController;
use App\Http\Controllers\Backend\PrescriptionController;
use App\Http\Controllers\Backend\Medicine\MedicineController;
use App\Http\Controllers\Backend\Pos\CartController;
use App\Http\Controllers\Backend\UserManagementController;
use App\Http\Controllers\Backend\CurrencyController;
use App\Http\Controllers\Backend\WebsiteContentController;
use App\Http\Controllers\Backend\ServiceController;
use App\Http\Controllers\Backend\AppointmentController;
use App\Models\Supplier;

Route::get('/healthcheck', function () {
    return response('OK', 200);
});

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// ====================== FRONTEND ======================

// homepage
Route::get('/', [HomeController::class, 'index'])->name('frontend.home');

// services
Route::get('/services', [PageController::class, 'services'])->name('frontend.services');

// about
Route::get('/about', [PageController::class, 'about'])->name('frontend.about');

// news
Route::get('/news', [PageController::class, 'news'])->name('frontend.news');

// shop & products
Route::get('/shop', [\App\Http\Controllers\Frontend\ShopController::class, 'products'])->name('frontend.shop');

// doctors
Route::get('/doctors', [PageController::class, 'doctors'])->name('frontend.doctors');

// appointment
Route::get('/appointment', [PageController::class, 'appointment'])->name('frontend.appointment');
Route::post('/appointment', [PageController::class, 'storeAppointment'])->middleware('throttle:5,1')->name('frontend.appointment.store');
Route::post('/contact', [PageController::class, 'sendContactMessage'])->middleware('throttle:5,1')->name('frontend.contact.send');

// website chat (forwards messages to n8n)
Route::post('/chat', [ChatController::class, 'send'])->middleware('throttle:10,1')->name('frontend.chat.send');

// hospital and medicine facts for the Messenger bot in n8n
Route::get('/chat/facts', [ChatController::class, 'facts'])->middleware('throttle:60,1')->name('frontend.chat.facts');

// organizational chart
Route::get('/organizational-chart', [PageController::class, 'organizationalChart'])->name('frontend.organizational-chart');

//authentication
Route::match(['get', 'post'], 'login', [AuthController::class, 'login'])->name('login');

Route::get('logout', [AuthController::class, 'logout'])->name('logout');
// Public sign-up is disabled: admins create staff accounts in User Management
Route::redirect('sign-up', '/login');
Route::match(['get', 'post'], 'forget-password', [AuthController::class, 'forgetPassword'])->name('forget.password');
Route::match(['get', 'post'], 'new-password', [AuthController::class, 'newPassword'])->name('new.password');
Route::match(['get', 'post'], 'password-reset', [AuthController::class, 'resetPassword'])->name('password.reset');
Route::get('resend-otp', [AuthController::class, 'resendOtp'])->name('resend.otp');

// google auth
Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback'])->name('auth.google.handle.callback');

// ====================== /FRONTEND =====================

// ====================== BACKEND =======================

Route::prefix('admin')->as('backend.admin.')->middleware(['admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    // Test endpoint inside middleware
    Route::get('middleware-test', function() {
        return response()->json([
            'message' => 'Inside admin middleware - route is working!',
            'user_id' => \Illuminate\Support\Facades\Auth::id(),
            'user_email' => \Illuminate\Support\Facades\Auth::user()?->email ?? 'No user'
        ]);
    })->name('middleware-test');
    
    // API Routes - MUST come before resource routes
    Route::get('api/orders/list-invoices', [OrderController::class, 'listInvoices'])->name('orders.api.list');
    Route::get('api/orders/by-invoice/{invoiceNumber}', [OrderController::class, 'getOrderByInvoice'])->name('orders.api.by-invoice');
    Route::get('orders/returned', [OrderController::class, 'returned'])->name('orders.returned');
    
    Route::resource('medicines', MedicineController::class);
    Route::post('medicines/bulk-delete', [MedicineController::class, 'bulkDelete'])->name('medicines.bulk-delete');
    Route::resource('brands', BrandController::class);
    Route::resource('orders', OrderController::class);
    Route::get('api/orders/{id}', [OrderController::class, 'getOrderData'])->name('orders.api.data');
    Route::resource('purchase', PurchaseController::class);
    Route::post('purchase/bulk-delete', [PurchaseController::class, 'bulkDelete'])->name('purchase.bulk-delete');
    Route::get('purchase/approval/panel', [PurchaseController::class, 'approvalPanel'])->name('purchase.approval');
    Route::get('get-batch-count', [PurchaseController::class, 'getBatchCount'])->name('purchase.batch-count');
    Route::get('generate-batch-number', [PurchaseController::class, 'generateBatchNumber'])->name('purchase.generate-batch');
    Route::get('debug-batch', [PurchaseController::class, 'debugBatchNumber'])->name('purchase.debug-batch');
    Route::put('purchase/{purchase}/update-status', [PurchaseController::class, 'updateStatus'])->name('purchase.update-status');
    Route::get('api/purchases/{id}', [PurchaseController::class, 'getPurchaseQuick'])->name('purchases.api.data');
    Route::get('api/purchases/pending/list', [PurchaseController::class, 'getPendingPurchases'])->name('purchases.api.pending');
    Route::resource('suppliers', SupplierController::class);
    
    // Prescriber & Prescription Routes
    Route::resource('prescribers', PrescriberController::class);
    Route::resource('prescriptions', PrescriptionController::class);
    Route::get('api/prescriptions/customer/{customerId}', [PrescriptionController::class, 'getCustomerPrescriptions'])->name('prescriptions.api.customer');
    Route::post('prescriptions/{prescription}/use-refill', [PrescriptionController::class, 'useRefill'])->name('prescriptions.use-refill');
    Route::get('prescriptions/{prescription}/export-pdf', [PrescriptionController::class, 'exportPdf'])->name('prescriptions.exportPdf');
    Route::get('prescriptions-daily-list', [PrescriptionController::class, 'dailyList'])->name('prescriptions.daily-list');
    
    // Returns Routes
    Route::get('returns', [ReturnsController::class, 'index'])->name('returns.index');
    Route::get('returns/{id}/show/{type?}', [ReturnsController::class, 'show'])->name('returns.show');
    Route::post('returns/{id}/process/{type?}', [ReturnsController::class, 'processReturn'])->name('returns.process');
    Route::post('returns/process-order/{orderId}', [ReturnsController::class, 'processOrderReturn'])->name('process-order-return');
    Route::post('api/returns/customer', [ReturnsController::class, 'storeCustomerReturn'])->name('returns.api.store-customer');
    
    Route::resource('customers', CustomerController::class);
    Route::resource('units', UnitController::class);
    Route::resource('currencies', CurrencyController::class);
    Route::match(['get', 'post'], 'import/medicines', [MedicineController::class,'import'])->name('medicines.import');
    
    // Batch Stock Approval Routes (Admin Only)
    Route::prefix('batch-stocks/approvals')->as('batch-stocks.approvals.')->group(function () {
        Route::get('/', [BatchStockApprovalController::class, 'index'])->name('index');
        Route::get('/{id}', [BatchStockApprovalController::class, 'show'])->name('show');
        Route::post('/approve', [BatchStockApprovalController::class, 'approve'])->name('approve');
        Route::post('/reject', [BatchStockApprovalController::class, 'reject'])->name('reject');
    });
    
    // Batch Stock Routes
    Route::get('medicines/{medicine}/batch-stocks', [BatchStockController::class, 'index'])->name('medicines.batch-stocks.index');
    Route::get('medicines/{medicine}/batch-stocks/create', [BatchStockController::class, 'create'])->name('medicines.batch-stocks.create');
    Route::post('medicines/{medicine}/batch-stocks', [BatchStockController::class, 'store'])->name('medicines.batch-stocks.store');
    Route::get('medicines/{medicine}/batch-stocks/{batchStock}/edit', [BatchStockController::class, 'edit'])->name('medicines.batch-stocks.edit');
    Route::put('medicines/{medicine}/batch-stocks/{batchStock}', [BatchStockController::class, 'update'])->name('medicines.batch-stocks.update');
    Route::delete('medicines/{medicine}/batch-stocks/{batchStock}', [BatchStockController::class, 'destroy'])->name('medicines.batch-stocks.destroy');
    Route::get('currencies/default/{id}', [CurrencyController::class, 'setDefault'])->name('currencies.setDefault');
    Route::get('customers/orders/{id}', [CustomerController::class, 'orders'])->name('customers.orders');
    Route::get('purchase/products/{id}', [PurchaseController::class, 'purchaseProducts'])->name('purchase.products');
    Route::get('orders/invoice/{id}', [OrderController::class,'invoice'])->name('orders.invoice');
    Route::get('orders/pos-invoice/{id}', [OrderController::class, 'posInvoice'])->name('orders.pos-invoice');
    Route::get('orders/transactions/{id}', [OrderController::class, 'transactions'])->name('orders.transactions');
    Route::match(['get', 'post'], 'orders/due/collection/{id}', [OrderController::class, 'collection'])->name('due.collection');
    Route::get('collection/invoice/{id}', [OrderController::class, 'collectionInvoice'])->name('collectionInvoice');
    Route::resource('categories', CategoryController::class);
    //start report

    Route::get('/sale/summery', [ReportController::class, 'saleSummery'])->name('sale.summery');
    Route::get('/sale/report', [ReportController::class, 'saleReport'])->name('sale.report');
    Route::get('/inventory/report', [ReportController::class, 'inventoryReport'])->name('inventory.report');
    Route::get('/inventory/global-stock', [ReportController::class, 'globalStockOverview'])->name('global-stock.overview');
    Route::get('/batch-stock/report', [ReportController::class, 'batchStockReport'])->name('batch-stock.report');
    Route::get('/returns/report', [ReportController::class, 'returnsReport'])->name('returns.report');
    //end report
   // start pos
    Route::get('/get/products', [CartController::class, 'getProducts'])->name('getProducts');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
    Route::put('/cart/increment', [CartController::class, 'increment']);
    Route::put('/cart/decrement', [CartController::class, 'decrement']);
    Route::put('/cart/delete', [CartController::class, 'delete']);
    Route::put('/cart/empty', [CartController::class, 'empty']);
    Route::put('/cart/apply-discount', [CartController::class, 'applyForeignDiscount']);
    Route::put('/order/create', [OrderController::class, 'store']);
    Route::get('/get/customers',[CustomerController::class,'getCustomers']);
    Route::post('/create/customers', [CustomerController::class, 'store']);
    //end pos

    // Notification Routes - Debug endpoints first
    Route::get('/api/test-simple', function() {
        return response()->json(['status' => 'ok', 'message' => 'Simple route works']);
    })->name('test.simple');
    
    Route::get('/api/test-auth', function() {
        return response()->json(['auth_id' => auth()->id(), 'auth_user' => auth()->user() ? auth()->user()->name : 'Not authenticated']);
    })->name('test.auth');
    
    Route::get('/api/test-notifications', [NotificationController::class, 'testData'])->name('test.notifications');
    
    Route::get('/notifications', [NotificationController::class, 'showNotifications'])->name('notifications.list');
    Route::get('/api/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/api/notifications/unread-count', [NotificationController::class, 'unreadCount'])->name('notifications.unread.count');
    Route::get('/api/notifications/unread', [NotificationController::class, 'unread'])->name('notifications.unread');
    Route::post('/api/notifications/{id}/mark-as-read', [NotificationController::class, 'markAsRead'])->name('notifications.mark-as-read');
    Route::post('/api/notifications/{id}/click', [NotificationController::class, 'handleNotificationClick'])->name('notifications.click');
    Route::post('/api/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
    Route::delete('/api/notifications/{id}', [NotificationController::class, 'delete'])->name('notifications.delete');
    Route::delete('/api/notifications/delete-read', [NotificationController::class, 'deleteAllRead'])->name('notifications.delete-read');

    Route::get('profile', [DashboardController::class, 'profile'])->name('profile');
    Route::post('profile/update', [AuthController::class, 'update'])->name('profile.update');

    // user management
    Route::prefix('users')->group(function () {
        Route::get('/', [UserManagementController::class, 'index'])->name('users');
        Route::get('suspend/{id}/{status}', [UserManagementController::class, 'suspend'])->name('user.suspend');
        Route::match(['get', 'post'], 'create', [UserManagementController::class, 'create'])->name('user.create');
        Route::match(['get', 'post'], 'edit/{id}', [UserManagementController::class, 'edit'])->name('user.edit');
        Route::get('delete/{id}', [UserManagementController::class, 'delete'])->name('user.delete');
    });

    // Appointment requests from the public website
    Route::get('appointments', [AppointmentController::class, 'index'])->name('appointments.index');

    // Services Management Routes
    Route::resource('services', ServiceController::class);

    // settings
    Route::prefix('settings')->group(function () {
        // website settings
        Route::prefix('website')->group(function () {
            Route::controller(WebsiteSettingController::class)->prefix('general')->group(function () {
                Route::get('/', 'websiteGeneral')->name('settings.website.general');
                Route::post('update-info', 'websiteInfoUpdate')->name('settings.website.info.update');
                Route::post('update-contacts', 'websiteContactsUpdate')->name('settings.website.contacts.update');
                Route::post('update-social-links', 'websiteSocialLinkUpdate')->name('settings.website.social.link.update');
                Route::post('update-style-settings', 'websiteStyleSettingsUpdate')->name('settings.website.style.settings.update');
                Route::post('update-custom-css', 'websiteCustomCssUpdate')->name('settings.website.custom.css.update');
                Route::post('update-notification-settings', 'websiteNotificationSettingsUpdate')->name('settings.website.notification.settings.update');
                Route::post('update-website-status', 'websiteStatusUpdate')->name('settings.website.status.update');

                Route::post('update-invoice-settings', 'websiteInvoiceUpdate')->name('settings.website.invoice.update');
            });

            // Website Content Management (About Us, Services, etc)
            Route::controller(WebsiteContentController::class)->prefix('content')->group(function () {
                Route::get('/', 'index')->name('website-content.index');
                Route::get('about/edit', 'editAbout')->name('website-content.edit-about');
                Route::post('about/update', 'updateAbout')->name('website-content.update-about');
                Route::get('services/edit', 'editServices')->name('website-content.edit-services');
                Route::post('services/update', 'updateServices')->name('website-content.update-services');
            });

            Route::controller(RoleController::class)->prefix('roles')->group(function () {
                Route::get('/', 'index')->name('roles');
                Route::post('create', 'store')->name('roles.create');
                Route::get('show/{id}', 'show')->name('roles.show');
                Route::put('update/{id}', 'update')->name('roles.update');
                Route::get('delete/{id}', 'destroy')->name('roles.delete');
                Route::post('role-permission/{id}', 'updatePermission')->name('update.role-permissions');
                Route::get('role-wise-permissions/{id?}', 'roleWisePermissions')->name('role-wise-permissions');
            });

            Route::controller(PermissionController::class)->prefix('permissions')->group(function () {
                Route::get('/', 'index')->name('permissions');
                Route::post('create', 'store')->name('permissions.store');
                Route::put('update/{id}', 'update')->name('permissions.update');
                Route::get('delete/{id}', 'destroy')->name('permissions.delete');
            });
        });
    });
});

// ====================== /BACKEND =====================

Route::get('clear-all', function () {
    Artisan::call('optimize:clear');
    return redirect()->back();
});

Route::get('storage-link', function () {
    Artisan::call('storage:link');
    return redirect()->back();
});

Route::get('test', [TestController::class, 'test'])->name('test');
