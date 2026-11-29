
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\TenantController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\FinancialReportController;
use App\Http\Controllers\OwnerDashboardController;
use App\Http\Controllers\Auth\SessionController;
use App\Http\Controllers\OwnerOperationsController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\CashierOrderController;
use App\Http\Controllers\CustomerCatalogController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AdminProfileController;

use App\Http\Middleware\PreventOwnerAccess;
use App\Http\Middleware\EnsureOwnerRole;
use App\Http\Middleware\EnsureCashierRole;
use App\Http\Middleware\EnsureAdminRole;

// ==========================================
// AUTHENTICATION
// ==========================================

Route::get('/login', [SessionController::class, 'create'])
    ->name('login');

Route::post('/login', [SessionController::class, 'store'])
    ->name('login.store');

Route::post('/logout', [SessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');


// ==========================================
// DASHBOARD UTAMA
// ==========================================

Route::get('/', function () {

    if (!Auth::check()) {
        return redirect()->route('login');
    }
    if (Auth::user()->role === 'owner') {
        return redirect()->route('owner.dashboard');
    }
    if (Auth::user()->role === 'cashier' && Auth::user()->tenant_id) {
        return redirect()->route('kasir.dashboard', ['tenantId' => Auth::user()->tenant_id]);
    }
    if (Auth::user()->role === 'student') {
        return redirect('/pelanggan');
    }
    abort_unless(Auth::user()->role === 'admin', 403);

    return app(AdminDashboardController::class)->index();

})->name('dashboard');


// ==========================================
// OWNER
// ==========================================

Route::middleware(['auth', EnsureOwnerRole::class])
    ->prefix('owner')
    ->name('owner.')
    ->group(function () {

        Route::get('/dashboard', [OwnerDashboardController::class, 'index'])
            ->name('dashboard');

        Route::put('/tenant', [OwnerDashboardController::class, 'updateTenant'])
            ->name('tenant.update');

        Route::get('/produk', [OwnerOperationsController::class, 'products'])->name('products');
        Route::post('/produk', [OwnerOperationsController::class, 'storeProduct'])->name('products.store');
        Route::put('/produk/{product}', [OwnerOperationsController::class, 'updateProduct'])->name('products.update');
        Route::delete('/produk/{product}', [OwnerOperationsController::class, 'destroyProduct'])->name('products.destroy');
        Route::get('/kategori', [OwnerOperationsController::class, 'categories'])->name('categories');
        Route::post('/kategori', [OwnerOperationsController::class, 'storeCategory'])->name('categories.store');
        Route::put('/kategori/{category}', [OwnerOperationsController::class, 'updateCategory'])->name('categories.update');
        Route::delete('/kategori/{category}', [OwnerOperationsController::class, 'destroyCategory'])->name('categories.destroy');
        Route::get('/pesanan', [OwnerOperationsController::class, 'orders'])->name('orders');
        Route::get('/pesanan/{order}', [OwnerOperationsController::class, 'showOrder'])->name('orders.show');
        Route::patch('/pesanan/{order}', [OwnerOperationsController::class, 'updateOrderStatus'])->name('orders.status');
        Route::get('/laporan', [OwnerOperationsController::class, 'report'])->name('reports');
        Route::get('/transaksi', [OwnerOperationsController::class, 'transactions'])->name('transactions');
        Route::get('/kasir', [OwnerOperationsController::class, 'cashiers'])->name('cashiers');

    });


// ==========================================
// ADMIN
// OWNER DILARANG MASUK
// ==========================================

Route::middleware(['auth', EnsureAdminRole::class])
    ->group(function () {

        // USER
        Route::get('/user', [UserController::class, 'index'])
            ->name('user');

        Route::get('/users/data', [UserController::class, 'data'])
            ->name('users.data');

        Route::post('/users', [UserController::class, 'store'])
            ->name('users.store');

        Route::patch('/users/{user}', [UserController::class, 'update'])
            ->name('users.update');

        Route::delete('/users/{user}', [UserController::class, 'destroy'])
            ->name('users.destroy');


        // TENANT
        Route::get('/tenants', [TenantController::class, 'index'])
            ->name('tenants.index');

        Route::get('/tenants/data', [TenantController::class, 'data'])
            ->name('tenants.data');

        Route::get('/tenants/owners', [TenantController::class, 'owners'])
            ->name('tenants.owners');

        Route::post('/tenants', [TenantController::class, 'store'])
            ->name('tenants.store');

        Route::patch('/tenants/{tenant}', [TenantController::class, 'update'])
            ->name('tenants.update');

        Route::delete('/tenants/{tenant}', [TenantController::class, 'destroy'])
            ->name('tenants.destroy');


        // LAPORAN KEUANGAN
        Route::get('/reports/financial', [FinancialReportController::class, 'index'])
            ->name('reports.financial');

        Route::get('/reports/financial/export', [FinancialReportController::class, 'export'])
            ->name('reports.financial.export');

        Route::post('/reports/financial', [FinancialReportController::class, 'store'])
            ->name('reports.financial.store');

        Route::patch('/reports/financial/{transaction}', [FinancialReportController::class, 'update'])
            ->name('reports.financial.update');

        Route::delete('/reports/financial/{transaction}', [FinancialReportController::class, 'destroy'])
            ->name('reports.financial.destroy');


        // PESANAN ADMIN
        Route::get('/admin/pesanan', [AdminOrderController::class, 'index'])->name('admin.orders.index');
        Route::patch('/admin/pesanan/{order}', [AdminOrderController::class, 'updateStatus'])->name('admin.orders.status');


        // PROFILE ADMIN
        Route::get('/admin/profile', [AdminProfileController::class, 'index'])->name('admin.profile');
        Route::put('/admin/profile', [AdminProfileController::class, 'update'])->name('admin.profile.update');
        Route::put('/admin/profile/password', [AdminProfileController::class, 'updatePassword'])->name('admin.profile.password');


        // REDIRECT DASHBOARD
        Route::redirect('/dashboard', '/')->name('ds');

    });


// ==========================================
// PELANGGAN DAN KASIR
// OWNER DILARANG MASUK
// ==========================================

Route::middleware(PreventOwnerAccess::class)
    ->group(function () {

        // PELANGGAN
        Route::get('/pelanggan', [CustomerCatalogController::class, 'index']);

        Route::get('/pelanggan/tenant/{id}', [CustomerOrderController::class, 'tenant']);

        Route::post('/pelanggan/pesanan', [CustomerOrderController::class, 'store'])->middleware('throttle:10,1');
        Route::get('/pelanggan/pesanan/{orderNumber}/status', [CustomerOrderController::class, 'status'])->middleware('throttle:60,1');

        Route::get('/pelanggan/keranjang', function () {
            return view('pelanggan.keranjang');
        });

        Route::get('/pelanggan/checkout', function () {
            return view('pelanggan.checkout');
        });

        Route::get('/pelanggan/pesanan', function () {
            return view('pelanggan.pesanan');
        });

        Route::get('/pelanggan/profil', function () {
            return view('pelanggan.profil');
        });

        Route::get('/pelanggan/cari', [CustomerCatalogController::class, 'search']);

        Route::get('/pelanggan/notifikasi', function () {
            return view('pelanggan.notifikasi');
        });


    });

Route::middleware(['auth', EnsureCashierRole::class])->prefix('kasir')->group(function () {
    Route::get('/pesanan/{tenantId}', [CashierOrderController::class, 'index'])->name('kasir.orders');
    Route::get('/dashboard/{tenantId}', [CashierOrderController::class, 'dashboard'])->name('kasir.dashboard');
    Route::patch('/pesanan/{tenantId}/{order}/status', [CashierOrderController::class, 'updateStatus'])->name('kasir.orders.status');
});
