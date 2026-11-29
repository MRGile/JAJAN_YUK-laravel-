<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CashierOrderController extends Controller
{
    private const TO_UI = [
        'pending' => 'Menunggu Konfirmasi', 'confirmed' => 'Pesanan Dikonfirmasi', 'processing' => 'Pesanan Sedang Disiapkan',
        'ready' => 'Pesanan Siap Diambil', 'completed' => 'Pesanan Selesai', 'cancelled' => 'Pesanan Ditolak',
    ];

    private const FROM_UI = [
        'Pesanan Dikonfirmasi' => 'confirmed', 'Pesanan Sedang Disiapkan' => 'processing',
        'Pesanan Siap Diambil' => 'ready', 'Pesanan Selesai' => 'completed', 'Pesanan Ditolak' => 'cancelled',
    ];

    public function dashboard(Request $request): View
    {
        $tenantId = $request->user()->tenant_id;
        $orders = Order::with('items')->where('tenant_id', $tenantId)->latest()->limit(100)->get();
        return view('kasir.dashboard', ['tenantId' => $tenantId, 'orders' => $this->forUi($orders)]);
    }

    public function index(Request $request): View
    {
        $tenantId = $request->user()->tenant_id;
        $orders = Order::with('items')->where('tenant_id', $tenantId)->latest()->limit(100)->get();
        return view('kasir.pesanan', ['tenantId' => $tenantId, 'orders' => $this->forUi($orders)]);
    }

    public function updateStatus(Request $request, int $tenantId, int $order): JsonResponse
    {
        $data = $request->validate(['status' => ['required', Rule::in(array_keys(self::FROM_UI))]]);
        $order = Order::with('items')->where('tenant_id', $tenantId)->findOrFail($order);
        abort_if($order->status === 'cancelled' && $data['status'] !== 'Pesanan Ditolak', 409, 'Pesanan yang dibatalkan tidak dapat diproses kembali.');

        DB::transaction(function () use ($order, $data, $request) {
            $status = self::FROM_UI[$data['status']];
            if ($status === 'cancelled' && $order->status !== 'cancelled') {
                foreach ($order->items as $item) {
                    if ($item->product_id) $item->product()->increment('stock', $item->quantity);
                }
            }
            $order->update([
                'status' => $status,
                'cashier_id' => $request->user()->id,
                'paid_at' => $status === 'completed' ? ($order->paid_at ?? now()) : $order->paid_at,
            ]);
        });

        return response()->json(['status' => self::TO_UI[$order->fresh()->status]]);
    }

    private function forUi($orders): array
    {
        return $orders->map(fn (Order $order) => [
            'databaseId' => $order->id,
            'id' => $order->order_number,
            'tenantId' => $order->tenant_id,
            'studentName' => $order->customer_name ?: ($order->student?->name ?? 'Pelanggan'),
            'studentClass' => $order->class_name,
            'classDetail' => '',
            'orderMethod' => $order->order_source === 'class' ? 'kelas' : 'kantin',
            'note' => $order->note,
            'items' => $order->items->map(fn ($item) => ['name' => $item->product_name, 'price' => (float) $item->unit_price, 'qty' => $item->quantity])->values(),
            'total' => (float) $order->total,
            'status' => self::TO_UI[$order->status] ?? self::TO_UI['pending'],
            'createdAt' => $order->created_at?->toIso8601String(),
        ])->values()->all();
    }
}
