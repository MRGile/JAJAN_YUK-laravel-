<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\FinancialReportController;
use App\Models\Tenant;

Route::get('/', function () {
    return view('admin/halaman_utama/utama', [
        'tenantCount' => Tenant::count(),
    ]);
})->name('dashboard');

Route::get('user', [UserController::class, 'index'])->name('user');
Route::get('/users/data', [UserController::class, 'data'])->name('users.data');
Route::post('/users', [UserController::class, 'store'])->name('users.store');
Route::patch('/users/{user}', [UserController::class, 'update'])->name('users.update');
Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
Route::get('/tenants', [TenantController::class, 'index'])->name('tenants.index');
Route::get('/tenants/data', [TenantController::class, 'data'])->name('tenants.data');
Route::get('/tenants/owners', [TenantController::class, 'owners'])->name('tenants.owners');
Route::post('/tenants', [TenantController::class, 'store'])->name('tenants.store');
Route::patch('/tenants/{tenant}', [TenantController::class, 'update'])->name('tenants.update');
Route::delete('/tenants/{tenant}', [TenantController::class, 'destroy'])->name('tenants.destroy');
Route::get('/reports/financial', [FinancialReportController::class, 'index'])->name('reports.financial');
Route::get('/reports/financial/export', [FinancialReportController::class, 'export'])->name('reports.financial.export');
Route::post('/reports/financial', [FinancialReportController::class, 'store'])->name('reports.financial.store');
Route::patch('/reports/financial/{transaction}', [FinancialReportController::class, 'update'])->name('reports.financial.update');
Route::delete('/reports/financial/{transaction}', [FinancialReportController::class, 'destroy'])->name('reports.financial.destroy');
Route::redirect('/dashboard', '/')->name('ds');



Route::get('/pelanggan', function () {
    return view('pelanggan.index');
});

Route::get('/pelanggan/tenant/{id}', function ($id) {
    return view('pelanggan.tenant', [
        'tenantId' => $id
    ]);
});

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

Route::get('/pelanggan/cari', function () {
    return view('pelanggan.cari');
});

Route::get('/pelanggan/notifikasi', function () {
    return view('pelanggan.notifikasi');
});




Route::get('/kasir/pesanan/{tenantId}', function ($tenantId) {
    abort_unless(in_array((int) $tenantId, [1, 2, 3, 4]), 404);

    return view('kasir.pesanan', [
        'tenantId' => (int) $tenantId
    ]);
});

Route::get('/kasir/dashboard/{tenantId}', function ($tenantId) {
    abort_unless(in_array((int) $tenantId, [1, 2, 3, 4]), 404);

    return view('kasir.dashboard', [
        'tenantId' => (int) $tenantId
    ]);
});
