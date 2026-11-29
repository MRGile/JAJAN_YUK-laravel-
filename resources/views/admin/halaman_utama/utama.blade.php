@extends('layouts.app')

@section('title', 'Dashboard Admin | JajanYuk')
@section('page', 'admin-dashboard')

@section('content')
<div class="container-fluid p-4">
    <header class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div><p class="text-primary fw-semibold small text-uppercase mb-1">Administrasi sistem</p><h1 class="h3 mb-1">Dashboard</h1><p class="text-muted mb-0">Ringkasan data JajanYuk, {{ now()->translatedFormat('d F Y') }}.</p></div>
        <a class="btn btn-outline-primary" href="{{ route('admin.orders.index') }}"><i class="bi bi-receipt me-2" aria-hidden="true"></i>Lihat pesanan</a>
    </header>

    <section class="row g-3 mb-4" aria-label="Ringkasan sistem">
        @foreach([
            ['Tenant', $tenantCount, 'bi-shop'],
            ['Pengguna', $userCount, 'bi-people'],
            ['Kasir', $cashierCount, 'bi-person-badge'],
            ['Pesanan hari ini', $todayOrderCount, 'bi-receipt'],
            ['Pesanan aktif', $activeOrderCount, 'bi-hourglass-split'],
        ] as [$label, $value, $icon])
            <div class="col-sm-6 col-xl">
                <article class="card stats-card h-100"><div class="card-body">
                    <p class="h6 text-muted">{{ $label }}</p><div class="h3">{{ number_format($value, 0, ',', '.') }}</div>
                    <span class="small text-muted"><i class="bi {{ $icon }} me-1" aria-hidden="true"></i>Data database</span>
                </div></article>
            </div>
        @endforeach
    </section>

    <section class="row g-4 mb-4">
        <div class="col-xl-8"><article class="card h-100"><div class="card-header d-flex justify-content-between align-items-center"><h2 class="card-title">Penjualan 7 hari terakhir</h2><span class="small text-muted">Pesanan selesai/dibayar</span></div>
            <div class="card-body"><div class="d-flex align-items-end gap-2 gap-md-3" style="height:230px" role="img" aria-label="Penjualan harian tujuh hari terakhir">
                @foreach($salesChart as $day)
                    @php($barHeight = $day['amount'] > 0 ? max(8, ($day['amount'] / $maxRevenue) * 165) : 4)
                    <div class="d-flex flex-column align-items-center justify-content-end flex-fill h-100"><span class="small text-muted">{{ $day['amount'] > 0 ? 'Rp'.number_format($day['amount']/1000,0,',','.').'k' : '' }}</span><div class="w-100 bg-primary rounded-top" style="height:{{ $barHeight }}px;opacity:.{{ $day['amount'] > 0 ? '85' : '20' }}" aria-hidden="true"></div><span class="small text-muted mt-2">{{ $day['date']->translatedFormat('D') }}</span></div>
                @endforeach
            </div></div>
        </article></div>
        <div class="col-xl-4"><article class="card h-100"><div class="card-header"><h2 class="card-title">Pendapatan hari ini</h2></div><div class="card-body d-flex flex-column justify-content-center"><p class="display-6 fw-semibold mb-1">Rp{{ number_format((float)$todayRevenue,0,',','.') }}</p><p class="text-muted mb-0">Dari pesanan selesai atau dibayar.</p><hr><p class="mb-1">Owner terdaftar <strong>{{ number_format($ownerCount,0,',','.') }}</strong></p><p class="text-muted small mb-0">Setiap Owner terhubung ke tenant melalui akun masing-masing.</p></div></article></div>
    </section>

    <section class="card"><div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2"><h2 class="card-title">Pesanan terbaru</h2><a href="{{ route('admin.orders.index') }}">Semua pesanan <i class="bi bi-arrow-right" aria-hidden="true"></i></a></div>
        <div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead><tr><th>No. pesanan</th><th>Pelanggan</th><th>Tenant</th><th>Waktu</th><th>Status</th><th class="text-end">Total</th></tr></thead><tbody>
            @forelse($recentOrders as $order)<tr><td class="fw-semibold">{{ $order->order_number }}</td><td>{{ $order->customer_name ?: ($order->student?->name ?? '—') }}</td><td>{{ $order->tenant?->name ?? '—' }}</td><td>{{ $order->created_at->format('d M Y H:i') }}</td><td>{{ ['pending'=>'Menunggu','confirmed'=>'Dikonfirmasi','processing'=>'Diproses','ready'=>'Siap','completed'=>'Selesai','paid'=>'Dibayar','cancelled'=>'Dibatalkan'][$order->status] ?? $order->status }}</td><td class="text-end">Rp{{ number_format((float)$order->total,0,',','.') }}</td></tr>
            @empty<tr><td colspan="6" class="text-center text-muted py-4">Belum ada data pesanan.</td></tr>@endforelse
        </tbody></table></div>
    </section>
</div>
@endsection
