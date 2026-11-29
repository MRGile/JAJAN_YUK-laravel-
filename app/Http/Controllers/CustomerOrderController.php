<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Tenant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CustomerOrderController extends Controller
{
    public function tenant(int $id): View
    {
        $tenant = Tenant::findOrFail($id);
        $products = Product::with('category')->where('tenant_id', $tenant->id)->where('is_active', true)->where('stock', '>', 0)->orderBy('name')->get();

        return view('pelanggan.tenant', ['tenantId' => $tenant->id, 'tenant' => $tenant, 'products' => $products]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'tenant_id' => ['required', 'integer', 'exists:tenants,id'],
            'customer_name' => ['required', 'string', 'max:120'],
            'class_name' => ['required', 'string', 'max:80'],
            'order_source' => ['required', 'in:class,direct'],
            'note' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1', 'max:30'],
            'items.*.product_id' => ['required', 'integer', 'distinct'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:50'],
        ]);

        $tenant = Tenant::findOrFail($data['tenant_id']);
        abort_unless($tenant->is_open, 422, 'Tenant sedang tutup.');

        $order = DB::transaction(function () use ($request, $data, $tenant) {
            $products = Product::where('tenant_id', $tenant->id)
                ->where('is_active', true)
                ->whereIn('id', collect($data['items'])->pluck('product_id'))
                ->lockForUpdate()->get()->keyBy('id');

            if ($products->count() !== count($data['items'])) {
                throw ValidationException::withMessages(['items' => 'Ada produk yang sudah tidak tersedia. Muat ulang menu lalu coba lagi.']);
            }

            $total = 0;
            foreach ($data['items'] as $item) {
                $product = $products->get($item['product_id']);
                if ($product->stock < $item['quantity']) {
                    throw ValidationException::withMessages(['items' => "Stok {$product->name} tidak mencukupi."]);
                }
                $total += (float) $product->price * $item['quantity'];
            }

            $number = 'JY-'.now()->format('ymdHis').'-'.Str::upper(Str::random(10));
            $order = Order::create([
                'tenant_id' => $tenant->id,
                'student_id' => $request->user()?->role === 'student' ? $request->user()->id : null,
                'customer_name' => $data['customer_name'],
                'order_number' => $number,
                'order_source' => $data['order_source'],
                'class_name' => $data['class_name'],
                'note' => $data['note'] ?? null,
                'status' => 'pending',
                'total' => $total,
            ]);

            foreach ($data['items'] as $item) {
                $product = $products->get($item['product_id']);
                $subtotal = (float) $product->price * $item['quantity'];
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->price,
                    'subtotal' => $subtotal,
                ]);
                $product->decrement('stock', $item['quantity']);
            }

            return $order;
        });

        return response()->json(['id' => $order->order_number, 'order_id' => $order->id, 'total' => (float) $order->total], 201);
    }

    public function status(string $orderNumber): JsonResponse
    {
        $order = Order::with('tenant:id,name')->where('order_number', $orderNumber)->firstOrFail();
        $labels = ['pending' => 'Menunggu Konfirmasi', 'confirmed' => 'Pesanan Dikonfirmasi', 'processing' => 'Pesanan Sedang Disiapkan', 'ready' => 'Pesanan Siap Diambil', 'completed' => 'Pesanan Selesai', 'cancelled' => 'Pesanan Ditolak'];

        return response()->json([
            'id' => $order->order_number,
            'tenantId' => $order->tenant_id,
            'tenantName' => $order->tenant->name,
            'status' => $labels[$order->status] ?? 'Menunggu Konfirmasi',
            'total' => (float) $order->total,
            'createdAt' => $order->created_at->toIso8601String(),
        ]);
    }
}
