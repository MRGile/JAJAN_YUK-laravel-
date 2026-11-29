@extends('layouts.app')
@section('title', 'Produk Tenant | JajanYuk')
@section('page', 'owner-products')
@section('content')
<div class="container-fluid p-4">
    <div class="mb-4"><p class="text-primary fw-semibold small text-uppercase mb-1">Katalog</p><h1 class="h3 mb-1">Produk</h1><p class="text-muted mb-0">Kelola menu untuk {{ $tenant->name }}.</p></div>
    @if(session('success'))<div class="alert alert-success" role="status">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger" role="alert"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <div class="row g-4">
        <div class="col-xl-4"><section class="card"><div class="card-header"><h2 class="card-title">{{ $editing ? 'Ubah produk' : 'Tambah produk' }}</h2></div><div class="card-body">
            <form method="POST" action="{{ $editing ? route('owner.products.update', $editing) : route('owner.products.store') }}" enctype="multipart/form-data">
                @csrf @if($editing) @method('PUT') @endif
                <div class="mb-3"><label class="form-label" for="product-name">Nama produk</label><input class="form-control" id="product-name" name="name" required maxlength="150" value="{{ old('name', $editing?->name) }}"></div>
                <div class="mb-3"><label class="form-label" for="product-description">Deskripsi</label><textarea class="form-control" id="product-description" name="description" rows="3">{{ old('description', $editing?->description) }}</textarea></div>
                <div class="row g-3 mb-3"><div class="col-6"><label class="form-label" for="product-price">Harga (Rp)</label><input class="form-control" id="product-price" name="price" type="number" min="0" step="100" required value="{{ old('price', $editing?->price) }}"></div><div class="col-6"><label class="form-label" for="product-stock">Stok</label><input class="form-control" id="product-stock" name="stock" type="number" min="0" required value="{{ old('stock', $editing?->stock ?? 0) }}"></div></div>
                <div class="mb-3"><label class="form-label" for="product-category">Kategori</label><select class="form-select" id="product-category" name="category_id"><option value="">Tanpa kategori</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id', $editing?->category_id) == $category->id)>{{ $category->name }}</option>@endforeach</select><div class="form-text"><a href="{{ route('owner.categories') }}">Kelola kategori</a></div></div>
                <div class="mb-3"><label class="form-label" for="product-photo">Foto produk</label><input class="form-control" id="product-photo" name="photo" type="file" accept="image/*"><div class="form-text">Maksimal 2 MB.</div></div>
                <div class="form-check form-switch mb-4"><input type="hidden" name="is_active" value="0"><input class="form-check-input" type="checkbox" role="switch" id="product-active" name="is_active" value="1" @checked(old('is_active', $editing?->is_active ?? true))><label class="form-check-label" for="product-active">Produk aktif</label></div>
                <button class="btn btn-primary" type="submit">{{ $editing ? 'Simpan perubahan' : 'Tambah produk' }}</button>@if($editing)<a class="btn btn-link" href="{{ route('owner.products') }}">Batal</a>@endif
            </form>
        </div></section></div>
        <div class="col-xl-8"><section class="card"><div class="card-header d-flex justify-content-between"><h2 class="card-title">Daftar produk</h2><span class="small text-muted">{{ $products->total() }} produk</span></div><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead><tr><th>Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
            @forelse($products as $product)<tr><td><div class="d-flex align-items-center gap-2">@if($product->photo_path)<img src="{{ asset('storage/'.$product->photo_path) }}" alt="" width="40" height="40" class="rounded object-fit-cover">@endif<div><strong>{{ $product->name }}</strong><div class="small text-muted">{{ Str::limit($product->description, 48) }}</div></div></div></td><td>{{ $product->category?->name ?? '—' }}</td><td class="text-nowrap">Rp{{ number_format((float)$product->price, 0, ',', '.') }}</td><td>{{ $product->stock }}{{ $product->stock === 0 ? ' · Habis' : '' }}</td><td><span class="badge {{ $product->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $product->is_active ? 'Aktif' : 'Nonaktif' }}</span></td><td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="{{ route('owner.products', ['edit' => $product->id]) }}">Ubah</a> <form class="d-inline" method="POST" action="{{ route('owner.products.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button></form></td></tr>@empty<tr><td colspan="6" class="text-center text-muted py-4">Belum ada produk. Tambahkan menu pertama dari formulir.</td></tr>@endforelse
        </tbody></table></div><div class="card-body">{{ $products->links() }}</div></section></div>
    </div>
</div>
@endsection
