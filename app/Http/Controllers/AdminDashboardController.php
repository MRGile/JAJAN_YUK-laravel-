<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $orders = Order::query();
        $today = now()->toDateString();
        $dailySales = (clone $orders)->whereIn('status', ['completed', 'paid'])
            ->whereBetween('created_at', [now()->subDays(6)->startOfDay(), now()->endOfDay()])
            ->get(['created_at', 'total'])->groupBy(fn ($order) => $order->created_at->toDateString())
            ->map(fn ($items) => (float) $items->sum('total'));
        $salesChart = collect(range(6, 0))->map(function (int $daysAgo) use ($dailySales) {
            $date = now()->subDays($daysAgo);
            return ['date' => $date, 'amount' => $dailySales->get($date->toDateString(), 0)];
        });

        return view('admin.halaman_utama.utama', [
            'tenantCount' => Tenant::count(),
            'userCount' => User::count(),
            'cashierCount' => User::where('role', 'cashier')->count(),
            'ownerCount' => User::where('role', 'owner')->count(),
            'todayOrderCount' => (clone $orders)->whereDate('created_at', $today)->count(),
            'todayRevenue' => (clone $orders)->whereDate('created_at', $today)->whereIn('status', ['completed', 'paid'])->sum('total'),
            'activeOrderCount' => (clone $orders)->whereIn('status', ['pending', 'confirmed', 'processing', 'ready'])->count(),
            'recentOrders' => (clone $orders)->with('tenant:id,name')->latest()->limit(8)->get(),
            'salesChart' => $salesChart,
            'maxRevenue' => max(1, (float) $salesChart->max('amount')),
        ]);
    }
}
