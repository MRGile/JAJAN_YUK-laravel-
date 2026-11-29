<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminOrderController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate(['status' => ['nullable', Rule::in(['pending', 'confirmed', 'processing', 'ready', 'completed', 'paid', 'cancelled'])]]);
        $query = Order::query();
        $orders = (clone $query)->with(['tenant:id,name', 'student:id,name', 'cashier:id,name', 'items:id,order_id,product_name,quantity'])
            ->when($request->filled('status'), fn ($builder) => $builder->where('status', $request->string('status')))
            ->latest()->paginate(20)->withQueryString();

        return view('admin.pesanan.index', [
            'orders' => $orders,
            'totalOrders' => (clone $query)->count(),
            'pendingOrders' => (clone $query)->whereIn('status', ['pending', 'confirmed'])->count(),
            'processingOrders' => (clone $query)->whereIn('status', ['processing', 'ready'])->count(),
            'completedOrders' => (clone $query)->whereIn('status', ['completed', 'paid'])->count(),
            'revenue' => (clone $query)->whereIn('status', ['completed', 'paid'])->sum('total'),
        ]);
    }

    public function updateStatus(Request $request, int $order): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::in(['pending', 'confirmed', 'processing', 'ready', 'completed', 'paid', 'cancelled'])]]);
        $record = Order::with('items')->findOrFail($order);
        abort_if($record->status === 'cancelled' && $data['status'] !== 'cancelled', 409, 'Pesanan yang dibatalkan tidak dapat diproses kembali.');

        DB::transaction(function () use ($record, $data) {
            if ($data['status'] === 'cancelled' && $record->status !== 'cancelled') {
                foreach ($record->items as $item) {
                    if ($item->product_id) $item->product()->increment('stock', $item->quantity);
                }
            }
            $record->update($data + ['paid_at' => in_array($data['status'], ['completed', 'paid'], true) ? ($record->paid_at ?? now()) : $record->paid_at]);
        });

        return back()->with('success', 'Status pesanan diperbarui.');
    }
}
