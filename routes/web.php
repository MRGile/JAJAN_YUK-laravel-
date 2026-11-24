<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/pelanggan');
});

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


