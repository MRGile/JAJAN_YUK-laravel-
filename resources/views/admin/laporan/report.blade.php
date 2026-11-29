@extends('layouts.app')

@section('title', 'Laporan Keuangan | Jajanyuk')
@section('page', 'admin-financial-reports')

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div><h1 class="h3 mb-1">Laporan Keuangan</h1><p class="text-muted mb-0">Pantau pemasukan dan pengeluaran setiap tenant.</p></div>
        <div class="d-flex gap-2">
            <a class="btn btn-outline-success" href="{{ route('reports.financial.export', request()->query()) }}"><i class="bi bi-download me-1"></i>Export CSV</a>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#transactionModal" onclick="prepareCreate()"><i class="bi bi-plus-lg me-1"></i>Tambah transaksi</button>
        </div>
    </div>
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
    <form class="card card-body mb-4" method="GET" action="{{ route('reports.financial') }}">
        <div class="row g-3 align-items-end">
            <div class="col-md-3"><label class="form-label">Tenant</label><select class="form-select" name="tenant_id"><option value="">Semua tenant</option>@foreach($tenants as $tenant)<option value="{{ $tenant->id }}" @selected(request('tenant_id') == $tenant->id)>{{ $tenant->name }}</option>@endforeach</select></div>
            <div class="col-md-2"><label class="form-label">Jenis transaksi</label><select name="type" class="form-select"><option value="">Semua</option><option value="income" @selected(request('type')==='income')>Pemasukan</option><option value="expense" @selected(request('type')==='expense')>Pengeluaran</option></select></div>
            <div class="col-md-2"><label class="form-label">Dari tanggal</label><input class="form-control" type="date" name="from" value="{{ request('from') }}"></div>
            <div class="col-md-2"><label class="form-label">Sampai tanggal</label><input class="form-control" type="date" name="to" value="{{ request('to') }}"></div>
            <div class="col-md-2"><label class="form-label">Cari kategori/keterangan</label><input class="form-control" name="search" value="{{ request('search') }}" placeholder="Cari transaksi"></div>
            <div class="col-md-1 d-grid"><button class="btn btn-dark">Filter</button></div>
        </div>
    </form>
    <div class="row g-3 mb-4">
        <div class="col-md-4"><div class="card card-body"><div class="text-muted">Total pemasukan</div><div class="h3 text-success mb-0">Rp {{ number_format((float)$income, 0, ',', '.') }}</div></div></div>
        <div class="col-md-4"><div class="card card-body"><div class="text-muted">Total pengeluaran</div><div class="h3 text-danger mb-0">Rp {{ number_format((float)$expense, 0, ',', '.') }}</div></div></div>
        <div class="col-md-4"><div class="card card-body"><div class="text-muted">Saldo bersih</div><div class="h3 mb-0">Rp {{ number_format((float)$income - (float)$expense, 0, ',', '.') }}</div></div></div>
    </div>
    <div class="card"><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead class="table-light"><tr><th>Tanggal</th><th>Tenant</th><th>Jenis</th><th>Kategori / Keterangan</th><th class="text-end">Jumlah</th><th>Aksi</th></tr></thead><tbody>
        @forelse($transactions as $transaction)<tr><td>{{ $transaction->transaction_date->format('d/m/Y') }}</td><td>{{ $transaction->tenant->name }}</td><td><span class="badge {{ $transaction->type==='income'?'bg-success':'bg-danger' }}">{{ $transaction->type==='income'?'Pemasukan':'Pengeluaran' }}</span></td><td><strong>{{ $transaction->category }}</strong><div class="small text-muted">{{ $transaction->description }}</div></td><td class="text-end">Rp {{ number_format((float)$transaction->amount, 0, ',', '.') }}</td><td><button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#transactionModal" onclick='prepareEdit(@json($transaction))'>Edit</button> <form class="d-inline" method="POST" action="{{ route('reports.financial.destroy',$transaction) }}" onsubmit="return confirm('Hapus transaksi ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr>
        @empty<tr><td colspan="6" class="text-center text-muted py-5">Belum ada transaksi untuk filter ini.</td></tr>@endforelse
    </tbody></table></div><div class="card-body">{{ $transactions->links() }}</div></div>
</div>
<div class="modal fade" id="transactionModal" tabindex="-1"><div class="modal-dialog"><form id="transactionForm" class="modal-content" method="POST" action="{{ route('reports.financial.store') }}">@csrf<div id="methodField"></div><div class="modal-header"><h2 class="modal-title fs-5" id="modalTitle">Tambah transaksi</h2><button class="btn-close" data-bs-dismiss="modal" type="button"></button></div><div class="modal-body">
    <label class="form-label">Tenant</label><select class="form-select mb-3" name="tenant_id" required>@foreach($tenants as $tenant)<option value="{{ $tenant->id }}">{{ $tenant->name }}</option>@endforeach</select>
    <label class="form-label">Jenis</label><select class="form-select mb-3" name="type" required><option value="income">Pemasukan</option><option value="expense">Pengeluaran</option></select>
    <label class="form-label">Kategori</label><input class="form-control mb-3" name="category" maxlength="100" required>
    <label class="form-label">Keterangan</label><input class="form-control mb-3" name="description" maxlength="255">
    <label class="form-label">Jumlah (Rp)</label><input class="form-control mb-3" name="amount" type="number" min="0.01" step="0.01" required>
    <label class="form-label">Tanggal</label><input class="form-control" name="transaction_date" type="date" value="{{ now()->toDateString() }}" required>
    </div><div class="modal-footer"><button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Batal</button><button class="btn btn-primary">Simpan</button></div></form></div></div>
<script>
function prepareCreate(){const f=document.getElementById('transactionForm');f.action=@json(route('reports.financial.store'));f.reset();document.getElementById('methodField').innerHTML='';document.getElementById('modalTitle').textContent='Tambah transaksi';}
function prepareEdit(t){const f=document.getElementById('transactionForm');f.action=`/reports/financial/${t.id}`;f.querySelector('[name=tenant_id]').value=t.tenant_id;f.querySelector('[name=type]').value=t.type;f.querySelector('[name=category]').value=t.category;f.querySelector('[name=description]').value=t.description||'';f.querySelector('[name=amount]').value=t.amount;f.querySelector('[name=transaction_date]').value=t.transaction_date.substring(0,10);document.getElementById('methodField').innerHTML='<input type="hidden" name="_method" value="PATCH">';document.getElementById('modalTitle').textContent='Edit transaksi';}
</script>
@endsection
