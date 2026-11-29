@extends('layouts.app')
@section('title', 'Kasir Tenant | JajanYuk')
@section('page', 'owner-cashiers')
@section('content')
<div class="container-fluid p-4"><div class="mb-4"><p class="text-primary fw-semibold small text-uppercase mb-1">Tim tenant</p><h1 class="h3 mb-1">Kasir</h1><p class="text-muted mb-0">Aktivitas kasir di {{ $tenant->name }}.</p></div>
<section class="card"><div class="card-header"><h2 class="card-title">Daftar kasir dan transaksi</h2></div><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead><tr><th>Kasir</th><th>Email</th><th>Transaksi selesai</th><th class="text-end">Pendapatan ditangani</th><th></th></tr></thead><tbody>@forelse($cashiers as $cashier)@php($stat=$stats->get($cashier->id))<tr><td class="fw-semibold">{{ $cashier->name }}</td><td>{{ $cashier->email }}</td><td>{{ number_format((int)($stat?->transaction_count ?? 0),0,',','.') }}</td><td class="text-end">Rp{{ number_format((float)($stat?->revenue ?? 0),0,',','.') }}</td><td><a class="btn btn-sm btn-outline-primary" href="{{ route('owner.transactions', ['cashier_id'=>$cashier->id]) }}">Riwayat</a></td></tr>@empty<tr><td colspan="5" class="text-center text-muted py-4">Belum ada akun kasir yang terhubung dengan tenant ini.</td></tr>@endforelse</tbody></table></div></section>
</div>
@endsection
