<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Tenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OwnerOperationsController extends Controller
{
    public function products(Request $request): View
    {
        $tenant = $this->tenantFor($request);

        return view('owner.products.index', [
            'tenant' => $tenant,
            'categories' => Category::where('tenant_id', $tenant->id)->orderBy('name')->get(),
            'products' => Product::with('category')->where('tenant_id', $tenant->id)->orderBy('name')->paginate(12),
            'editing' => $request->filled('edit') ? Product::where('tenant_id', $tenant->id)->findOrFail($request->integer('edit')) : null,
        ]);
    }

    public function storeProduct(Request $request): RedirectResponse
    {
        $tenant = $this->tenantFor($request);
        $data = $this->productData($request, $tenant);
        $data['tenant_id'] = $tenant->id;
        if ($request->hasFile('photo')) $data['photo_path'] = $request->file('photo')->store('products', 'public');
        Product::create($data);

        return back()->with('success', 'Produk berhasil ditambahkan.');
    }

    public function updateProduct(Request $request, int $product): RedirectResponse
    {
        $tenant = $this->tenantFor($request);
        $item = Product::where('tenant_id', $tenant->id)->findOrFail($product);
        $data = $this->productData($request, $tenant);
        if ($request->hasFile('photo')) {
            if ($item->photo_path) Storage::disk('public')->delete($item->photo_path);
            $data['photo_path'] = $request->file('photo')->store('products', 'public');
        }
        $item->update($data);

        return redirect()->route('owner.products')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroyProduct(Request $request, int $product): RedirectResponse
    {
        $tenant = $this->tenantFor($request);
        $item = Product::where('tenant_id', $tenant->id)->findOrFail($product);
        if ($item->photo_path) Storage::disk('public')->delete($item->photo_path);
        $item->delete();

        return back()->with('success', 'Produk berhasil dihapus.');
    }

    private function productData(Request $request, Tenant $tenant): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999'],
            'stock' => ['required', 'integer', 'min:0', 'max:1000000'],
            'category_id' => ['nullable', 'integer', Rule::exists('categories', 'id')->where('tenant_id', $tenant->id)],
            'is_active' => ['required', 'boolean'],
            'photo' => ['nullable', 'image', 'max:2048'],
        ]);
        unset($data['photo']);

        return $data;
    }

    public function categories(Request $request): View
    {
        $tenant = $this->tenantFor($request);
        return view('owner.categories.index', [
            'tenant' => $tenant,
            'categories' => Category::withCount('products')->where('tenant_id', $tenant->id)->orderBy('name')->get(),
            'editing' => $request->filled('edit') ? Category::where('tenant_id', $tenant->id)->findOrFail($request->integer('edit')) : null,
        ]);
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $tenant = $this->tenantFor($request);
        Category::create($this->categoryData($request, $tenant) + ['tenant_id' => $tenant->id]);
        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function updateCategory(Request $request, int $category): RedirectResponse
    {
        $tenant = $this->tenantFor($request);
        Category::where('tenant_id', $tenant->id)->findOrFail($category)->update($this->categoryData($request, $tenant));
        return redirect()->route('owner.categories')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroyCategory(Request $request, int $category): RedirectResponse
    {
        $tenant = $this->tenantFor($request);
        Category::where('tenant_id', $tenant->id)->findOrFail($category)->delete();
        return back()->with('success', 'Kategori dihapus. Produk dalam kategori tersebut tetap tersimpan tanpa kategori.');
    }

    private function categoryData(Request $request, Tenant $tenant): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('categories', 'name')->where('tenant_id', $tenant->id)->ignore($request->route('category'))],
            'description' => ['nullable', 'string', 'max:255'],
        ]);
    }

    public function orders(Request $request): View
    {
        $tenant = $this->tenantFor($request);
        $orders = Order::with(['student:id,name,class_name', 'cashier' => fn ($query) => $query->where('tenant_id', $tenant->id)->where('role', 'cashier')->select('id', 'name', 'tenant_id')])->where('tenant_id', $tenant->id)
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->latest()->paginate(15)->withQueryString();
        return view('owner.orders.index', compact('tenant', 'orders'));
    }

    public function showOrder(Request $request, int $order): View
    {
        $tenant = $this->tenantFor($request);
        $order = Order::with(['items', 'student:id,name,class_name', 'cashier' => fn ($query) => $query->where('tenant_id', $tenant->id)->where('role', 'cashier')->select('id', 'name', 'tenant_id')])
            ->where('tenant_id', $tenant->id)->findOrFail($order);
        return view('owner.orders.show', compact('tenant', 'order'));
    }

    public function updateOrderStatus(Request $request, int $order): RedirectResponse
    {
        $tenant = $this->tenantFor($request);
        $data = $request->validate(['status' => ['required', Rule::in(['pending', 'confirmed', 'processing', 'ready', 'completed', 'cancelled'])]]);
        $record = Order::with('items')->where('tenant_id', $tenant->id)->findOrFail($order);
        abort_if($record->status === 'cancelled' && $data['status'] !== 'cancelled', 409, 'Pesanan yang dibatalkan tidak dapat diproses kembali.');
        DB::transaction(function () use ($record, $data) {
            if ($data['status'] === 'cancelled' && $record->status !== 'cancelled') {
                foreach ($record->items as $item) {
                    if ($item->product_id) $item->product()->increment('stock', $item->quantity);
                }
            }
            $record->update($data + ['paid_at' => $data['status'] === 'completed' ? ($record->paid_at ?? now()) : $record->paid_at]);
        });
        return back()->with('success', 'Status pesanan diperbarui.');
    }

    public function report(Request $request): View
    {
        $tenant = $this->tenantFor($request);
        $filters = $request->validate(['from' => ['nullable', 'date'], 'to' => ['nullable', 'date', 'after_or_equal:from']]);
        $orders = Order::where('tenant_id', $tenant->id)->whereIn('status', ['completed', 'paid'])
            ->when($filters['from'] ?? null, fn ($query, $from) => $query->whereDate('created_at', '>=', $from))
            ->when($filters['to'] ?? null, fn ($query, $to) => $query->whereDate('created_at', '<=', $to));
        $summary = (clone $orders)->selectRaw('COUNT(*) as transactions, COALESCE(SUM(total), 0) as revenue')->first();
        $periodTotals = collect([
            'Hari ini' => now()->startOfDay(),
            'Minggu ini' => now()->startOfWeek(),
            'Bulan ini' => now()->startOfMonth(),
        ])->map(function ($from) use ($tenant) {
            return Order::where('tenant_id', $tenant->id)->whereIn('status', ['completed', 'paid'])->where('created_at', '>=', $from)
                ->selectRaw('COUNT(*) as transactions, COALESCE(SUM(total), 0) as revenue')->first();
        });
        $topProducts = \App\Models\OrderItem::query()->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.tenant_id', $tenant->id)->whereIn('orders.status', ['completed', 'paid'])
            ->when($filters['from'] ?? null, fn ($query, $from) => $query->whereDate('orders.created_at', '>=', $from))
            ->when($filters['to'] ?? null, fn ($query, $to) => $query->whereDate('orders.created_at', '<=', $to))
            ->selectRaw('order_items.product_name, SUM(order_items.quantity) as units, SUM(order_items.subtotal) as revenue')
            ->groupBy('order_items.product_name')->orderByDesc('units')->limit(10)->get();
        $leastProducts = Product::query()->leftJoin('order_items', 'order_items.product_id', '=', 'products.id')
            ->leftJoin('orders', function ($join) use ($tenant, $filters) {
                $join->on('orders.id', '=', 'order_items.order_id')->where('orders.tenant_id', '=', $tenant->id)->whereIn('orders.status', ['completed', 'paid']);
                if ($filters['from'] ?? null) $join->whereDate('orders.created_at', '>=', $filters['from']);
                if ($filters['to'] ?? null) $join->whereDate('orders.created_at', '<=', $filters['to']);
            })
            ->where('products.tenant_id', $tenant->id)
            ->selectRaw('products.name as product_name, COALESCE(SUM(CASE WHEN orders.id IS NULL THEN 0 ELSE order_items.quantity END), 0) as units')
            ->groupBy('products.id', 'products.name')->orderBy('units')->limit(10)->get();
        $cashierStats = Order::query()->leftJoin('users', function ($join) use ($tenant) {
                $join->on('users.id', '=', 'orders.cashier_id')->where('users.tenant_id', '=', $tenant->id)->where('users.role', '=', 'cashier');
            })
            ->where('orders.tenant_id', $tenant->id)->whereIn('orders.status', ['completed', 'paid'])
            ->when($filters['from'] ?? null, fn ($query, $from) => $query->whereDate('orders.created_at', '>=', $from))
            ->when($filters['to'] ?? null, fn ($query, $to) => $query->whereDate('orders.created_at', '<=', $to))
            ->selectRaw("COALESCE(users.name, 'Tanpa kasir') as cashier_name, COUNT(orders.id) as transactions, SUM(orders.total) as revenue")
            ->groupBy('orders.cashier_id', 'users.name')->orderByDesc('revenue')->get();
        return view('owner.reports.index', compact('tenant', 'summary', 'periodTotals', 'topProducts', 'leastProducts', 'cashierStats', 'filters'));
    }

    public function transactions(Request $request): View
    {
        $tenant = $this->tenantFor($request);
        $request->validate(['cashier_id' => ['nullable', 'integer', Rule::exists('users', 'id')->where(fn ($query) => $query->where('tenant_id', $tenant->id)->where('role', 'cashier'))]]);
        $transactions = Order::with(['cashier' => fn ($query) => $query->where('tenant_id', $tenant->id)->where('role', 'cashier')->select('id', 'name', 'tenant_id'), 'student:id,name'])->where('tenant_id', $tenant->id)
            ->when($request->filled('cashier_id'), fn ($query) => $query->where('cashier_id', $request->integer('cashier_id')))
            ->whereIn('status', ['completed', 'paid'])->latest()->paginate(20)->withQueryString();
        $cashiers = $tenant->users()->where('role', 'cashier')->orderBy('name')->get(['id', 'name']);
        return view('owner.transactions.index', compact('tenant', 'transactions', 'cashiers'));
    }

    public function cashiers(Request $request): View
    {
        $tenant = $this->tenantFor($request);
        $cashiers = $tenant->users()->where('role', 'cashier')->orderBy('name')->get();
        $stats = Order::where('tenant_id', $tenant->id)->whereIn('status', ['completed', 'paid'])
            ->selectRaw('cashier_id, COUNT(*) as transaction_count, COALESCE(SUM(total), 0) as revenue')
            ->groupBy('cashier_id')->get()->keyBy('cashier_id');
        return view('owner.cashiers.index', compact('tenant', 'cashiers', 'stats'));
    }

    private function tenantFor(Request $request): Tenant
    {
        abort_unless($request->user()?->role === 'owner', 403);
        return $request->user()->ownedTenant()->firstOrFail();
    }
}
