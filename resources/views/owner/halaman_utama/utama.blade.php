@extends('layouts.app')

@section('title', 'Dashboard Owner | JajanYuk')
@section('page', 'owner-dashboard')

@section('content')
<div class="container-fluid p-4">
    @if (session('success'))
        <div class="alert alert-success d-flex align-items-center gap-2" role="status">
            <i class="bi bi-check-circle" aria-hidden="true"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <header class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            @if ($tenant->logo_path)
                <img src="{{ asset('storage/'.$tenant->logo_path) }}" alt="Logo {{ $tenant->name }}" width="52" height="52" class="rounded object-fit-cover mb-2">
            @endif
            <p class="text-primary fw-semibold small text-uppercase mb-1">Ruang Owner</p>
            <h1 class="h3 mb-1">{{ $tenant->name }}</h1>
            <p class="text-muted mb-0">Ringkasan tenant hari ini, {{ now()->translatedFormat('d F Y') }}</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge rounded-pill {{ $tenant->is_open ? 'text-bg-success' : 'text-bg-secondary' }} px-3 py-2">
                <i class="bi bi-{{ $tenant->is_open ? 'shop-window' : 'door-closed' }} me-1" aria-hidden="true"></i>
                {{ $tenant->is_open ? 'Tenant buka' : 'Tenant tutup' }}
            </span>
            <a class="btn btn-outline-primary" href="#pengaturan-tenant">
                <i class="bi bi-sliders me-1" aria-hidden="true"></i> Pengaturan tenant
            </a>
        </div>
    </header>

    <section class="row g-3 mb-4" aria-label="Ringkasan hari ini">
        <div class="col-sm-6 col-xl">
            <article class="card stats-card h-100"><div class="card-body">
                <p class="h6 text-muted">Pesanan hari ini</p>
                <div class="h3">{{ number_format($todayTransactionCount, 0, ',', '.') }}</div>
                <small class="text-muted">Semua status</small>
            </div></article>
        </div>
        <div class="col-sm-6 col-xl">
            <article class="card stats-card h-100"><div class="card-body">
                <p class="h6 text-muted">Pendapatan hari ini</p>
                <div class="h3">Rp{{ number_format((float) $todayRevenue, 0, ',', '.') }}</div>
                <small class="text-muted">Pesanan selesai / dibayar</small>
            </div></article>
        </div>
        <div class="col-sm-6 col-xl">
            <article class="card stats-card h-100"><div class="card-body">
                <p class="h6 text-muted">Produk aktif</p>
                <div class="h3">{{ number_format($activeProducts, 0, ',', '.') }}</div>
                <small class="text-muted">Menu yang ditampilkan</small>
            </div></article>
        </div>
        <div class="col-sm-6 col-xl">
            <article class="card stats-card h-100"><div class="card-body">
                <p class="h6 text-muted">Produk habis</p>
                <div class="h3">{{ number_format($soldOutProducts, 0, ',', '.') }}</div>
                <small class="text-muted">Stok mencapai nol</small>
            </div></article>
        </div>
        <div class="col-sm-6 col-xl">
            <article class="card stats-card h-100"><div class="card-body">
                <p class="h6 text-muted">Pesanan diproses</p>
                <div class="h3">{{ number_format($processingOrders, 0, ',', '.') }}</div>
                <small class="text-muted">Menunggu atau dikerjakan</small>
            </div></article>
        </div>
    </section>

    <section class="row g-4 mb-4">
        <div class="col-xl-8">
            <article class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h2 class="card-title">Pendapatan 7 hari terakhir</h2>
                    <span class="small text-muted">Pesanan selesai / dibayar</span>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-end gap-2 gap-md-3" style="height: 220px" role="img" aria-label="Grafik pemasukan tujuh hari terakhir">
                        @foreach ($salesChart as $day)
                            @php($barHeight = $day['amount'] > 0 ? max(8, ($day['amount'] / $maxRevenue) * 160) : 4)
                            <div class="d-flex flex-column align-items-center justify-content-end flex-fill h-100">
                                <span class="small text-muted text-truncate w-100 text-center" title="Rp{{ number_format($day['amount'], 0, ',', '.') }}">
                                    {{ $day['amount'] > 0 ? 'Rp'.number_format($day['amount'] / 1000, 0, ',', '.').'k' : '' }}
                                </span>
                                <div class="w-100 rounded-top bg-primary" style="height: {{ $barHeight }}px; opacity: .{{ $day['amount'] > 0 ? '85' : '20' }}" aria-hidden="true"></div>
                                <span class="small text-muted mt-2">{{ ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'][\Carbon\Carbon::parse($day['date'])->dayOfWeek] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </article>
        </div>
        <div class="col-xl-4">
            <article class="card h-100">
                <div class="card-header"><h2 class="card-title">Ketersediaan data</h2></div>
                <div class="card-body">
                    <p class="mb-3">Akses cepat ke pekerjaan harian tenant.</p>
                    <ul class="list-unstyled mb-0 d-grid gap-3">
                        <li class="d-flex gap-2"><i class="bi bi-box text-muted" aria-hidden="true"></i><a href="{{ route('owner.products') }}">Kelola produk dan stok</a></li>
                        <li class="d-flex gap-2"><i class="bi bi-tags text-muted" aria-hidden="true"></i><a href="{{ route('owner.categories') }}">Atur kategori produk</a></li>
                        <li class="d-flex gap-2"><i class="bi bi-receipt text-muted" aria-hidden="true"></i><a href="{{ route('owner.orders') }}">Tinjau pesanan masuk</a></li>
                        <li class="d-flex gap-2"><i class="bi bi-people text-muted" aria-hidden="true"></i><a href="{{ route('owner.cashiers') }}">Lihat {{ number_format($cashierCount, 0, ',', '.') }} kasir tenant</a></li>
                        <li class="d-flex gap-2"><i class="bi bi-graph-up text-muted" aria-hidden="true"></i><a href="{{ route('owner.reports') }}">Buka laporan penjualan</a></li>
                    </ul>
                </div>
            </article>
        </div>
    </section>

    <section class="row g-4">
        <div class="col-xl-7">
            <article class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h2 class="card-title">Pesanan terbaru</h2>
                    <span class="small text-muted">Tenant ini saja</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead><tr><th scope="col">Waktu</th><th scope="col">Pesanan / pemesan</th><th scope="col">Status</th><th scope="col" class="text-end">Total</th></tr></thead>
                        <tbody>
                            @forelse ($recentActivity as $activity)
                                <tr>
                                    <td class="text-nowrap">{{ $activity->created_at->format('d M, H:i') }}</td>
                                    <td><a href="{{ route('owner.orders.show', $activity) }}">{{ $activity->order_number }}</a><div class="small text-muted">{{ $activity->student?->name ?? 'Pesanan langsung' }}</div></td>
                                    <td>{{ ['pending'=>'Menunggu','processing'=>'Diproses','ready'=>'Siap','completed'=>'Selesai','cancelled'=>'Dibatalkan'][$activity->status] ?? ucfirst($activity->status) }}</td>
                                    <td class="text-end text-nowrap">Rp{{ number_format((float) $activity->total, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-4">Belum ada pesanan untuk tenant ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </article>
        </div>

        <div class="col-xl-5" id="pengaturan-tenant">
            <article class="card h-100">
                <div class="card-header"><h2 class="card-title">Pengaturan tenant</h2></div>
                <div class="card-body">
                    <form method="POST" action="{{ route('owner.tenant.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="tenant-name" class="form-label">Nama tenant</label>
                            <input id="tenant-name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $tenant->name) }}" required maxlength="120">
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="tenant-description" class="form-label">Deskripsi</label>
                            <textarea id="tenant-description" name="description" class="form-control @error('description') is-invalid @enderror" rows="3" maxlength="2000">{{ old('description', $tenant->description) }}</textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="tenant-contact" class="form-label">Kontak tenant</label>
                            <input id="tenant-contact" name="contact_phone" type="tel" class="form-control @error('contact_phone') is-invalid @enderror" value="{{ old('contact_phone', $tenant->contact_phone) }}" maxlength="30" autocomplete="tel">
                            @error('contact_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-6"><label for="opening-time" class="form-label">Buka</label><input id="opening-time" type="time" name="opening_time" class="form-control" value="{{ old('opening_time', $tenant->opening_time ? substr($tenant->opening_time, 0, 5) : '') }}"></div>
                            <div class="col-6"><label for="closing-time" class="form-label">Tutup</label><input id="closing-time" type="time" name="closing_time" class="form-control" value="{{ old('closing_time', $tenant->closing_time ? substr($tenant->closing_time, 0, 5) : '') }}"></div>
                        </div>
                        <div class="mb-3">
                            <label for="tenant-logo" class="form-label">Logo tenant</label>
                            <input id="tenant-logo" type="file" name="logo" accept="image/*" class="form-control @error('logo') is-invalid @enderror">
                            @error('logo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-text">PNG, JPG, atau gambar web · maksimal 2 MB.</div>
                        </div>
                        <div class="form-check form-switch mb-4">
                            <input type="hidden" name="is_open" value="0">
                            <input class="form-check-input" type="checkbox" role="switch" id="tenant-open" name="is_open" value="1" @checked(old('is_open', $tenant->is_open))>
                            <label class="form-check-label" for="tenant-open">Tenant sedang buka</label>
                        </div>
                        <button class="btn btn-primary" type="submit"><i class="bi bi-check2 me-1" aria-hidden="true"></i>Simpan pengaturan</button>
                    </form>
                </div>
            </article>
        </div>
    </section>
</div>
@endsection
