@extends('layouts.app')
@section('title', 'Pesanan | JajanYuk')
@section('page', 'admin-orders')
@section('content')
<div class="container-fluid p-4">
    <header class="mb-4"><p class="text-primary fw-semibold small text-uppercase mb-1">Administrasi sistem</p><h1 class="h3 mb-1">Pesanan</h1><p class="text-muted mb-0">Data seluruh tenant yang tersimpan.</p></header>
    @if(session('success'))<div class="alert alert-success" role="status">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>@endif
    <div class="row g-3 mb-4">
        @foreach([['Semua pesanan',$totalOrders],['Menunggu',$pendingOrders],['Diproses',$processingOrders],['Selesai',$completedOrders]] as [$label,$value])
            <div class="col-6 col-xl-3"><article class="card stats-card h-100"><div class="card-body"><p class="h6 text-muted">{{ $label }}</p><div class="h3">{{ number_format($value,0,',','.') }}</div></div></article></div>
        @endforeach
        <div class="col-12"><article class="card stats-card"><div class="card-body d-flex justify-content-between align-items-center"><div><p class="h6 text-muted">Pendapatan dari pesanan selesai</p><div class="h3">Rp{{ number_format((float)$revenue,0,',','.') }}</div></div><i class="bi bi-graph-up-arrow fs-2 text-primary" aria-hidden="true"></i></div></article></div>
    </div>
    <section class="card"><div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-3"><h2 class="card-title">Daftar pesanan</h2><form method="GET" class="d-flex gap-2"><label for="admin-order-status" class="visually-hidden">Filter status</label><select id="admin-order-status" class="form-select form-select-sm" name="status"><option value="">Semua status</option>@foreach(['pending'=>'Menunggu','confirmed'=>'Dikonfirmasi','processing'=>'Diproses','ready'=>'Siap','completed'=>'Selesai','paid'=>'Dibayar','cancelled'=>'Dibatalkan'] as $value=>$label)<option value="{{ $value }}" @selected(request('status')===$value)>{{ $label }}</option>@endforeach</select><button class="btn btn-sm btn-outline-primary" type="submit">Filter</button></form></div>
        <div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead><tr><th>No. pesanan</th><th>Pelanggan</th><th>Tenant</th><th>Produk</th><th>Waktu</th><th>Total</th><th>Status</th><th></th></tr></thead><tbody>
            @forelse($orders as $order)<tr><td class="fw-semibold">{{ $order->order_number }}</td><td>{{ $order->customer_name ?: ($order->student?->name ?? '—') }}<div class="small text-muted">{{ $order->class_name ?: 'Pesanan langsung' }}</div></td><td>{{ $order->tenant?->name ?? '—' }}</td><td>{{ $order->items->map(fn($item) => $item->product_name.' × '.$item->quantity)->join(', ') ?: '—' }}</td><td class="text-nowrap">{{ $order->created_at->format('d M Y H:i') }}</td><td class="text-nowrap">Rp{{ number_format((float)$order->total,0,',','.') }}</td><td>{{ ['pending'=>'Menunggu','confirmed'=>'Dikonfirmasi','processing'=>'Diproses','ready'=>'Siap','completed'=>'Selesai','paid'=>'Dibayar','cancelled'=>'Dibatalkan'][$order->status] ?? $order->status }}</td><td><form method="POST" action="{{ route('admin.orders.status',$order) }}" class="d-flex gap-1">@csrf @method('PATCH')<label class="visually-hidden" for="admin-status-{{ $order->id }}">Ubah status {{ $order->order_number }}</label><select class="form-select form-select-sm" id="admin-status-{{ $order->id }}" name="status">@foreach(['pending'=>'Menunggu','confirmed'=>'Dikonfirmasi','processing'=>'Diproses','ready'=>'Siap','completed'=>'Selesai','paid'=>'Dibayar','cancelled'=>'Dibatalkan'] as $value=>$label)<option value="{{ $value }}" @selected($order->status===$value)>{{ $label }}</option>@endforeach</select><button class="btn btn-sm btn-outline-primary" type="submit">Simpan</button></form></td></tr>
            @empty<tr><td colspan="8" class="text-center text-muted py-4">Belum ada pesanan.</td></tr>@endforelse
        </tbody></table></div><div class="card-body">{{ $orders->links() }}</div>
    </section>
</div>
@endsection
