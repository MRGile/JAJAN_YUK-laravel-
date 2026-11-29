<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerCatalogController extends Controller
{
    public function index(): View
    {
        $tenants = Tenant::query()->withCount(['products as available_products_count' => fn ($query) => $query->where('is_active', true)->where('stock', '>', 0)])
            ->where('is_open', true)->orderBy('name')->get();

        $products = Product::query()->with('tenant:id,name')->withCount(['orderItems as sold_quantity' => fn ($query) => $query->whereHas('order', fn ($order) => $order->whereIn('status', ['completed', 'paid']))])
            ->where('is_active', true)->where('stock', '>', 0)->whereHas('tenant', fn ($query) => $query->where('is_open', true))
            ->orderByDesc('sold_quantity')->orderBy('name')->limit(8)->get();

        return view('pelanggan.index', [
            'tenants' => $tenants,
            'products' => $products,
            'tenantCount' => $tenants->count(),
            'productCount' => Product::query()->where('is_active', true)->where('stock', '>', 0)->whereHas('tenant', fn ($query) => $query->where('is_open', true))->count(),
        ]);
    }

    public function search(Request $request): View
    {
        $data = $request->validate(['q' => ['nullable', 'string', 'max:100']]);
        $keyword = trim($data['q'] ?? '');
        $products = Product::query()->with('tenant:id,name')->where('is_active', true)->where('stock', '>', 0)
            ->whereHas('tenant', fn ($query) => $query->where('is_open', true))
            ->when($keyword !== '', fn ($query) => $query->where(fn ($matches) => $matches->where('name', 'like', '%'.$keyword.'%')->orWhere('description', 'like', '%'.$keyword.'%')))
            ->orderBy('name')->paginate(24)->withQueryString();

        return view('pelanggan.cari', compact('products', 'keyword'));
    }
}
