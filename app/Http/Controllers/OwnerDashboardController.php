<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Tenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class OwnerDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $tenant = $this->tenantFor($request);
        $today = now()->toDateString();
        $orders = Order::query()->where('tenant_id', $tenant->id);
        $todayOrders = (clone $orders)->whereDate('created_at', $today);

        $dailyRevenue = (clone $orders)->whereIn('status', ['completed', 'paid'])
            ->whereBetween('created_at', [now()->subDays(6)->startOfDay(), now()->endOfDay()])
            ->get(['created_at', 'total'])
            ->groupBy(fn ($order) => $order->created_at->toDateString())
            ->map(fn ($items) => (float) $items->sum('total'));

        $salesChart = collect(range(6, 0))->map(function (int $daysAgo) use ($dailyRevenue) {
            $date = now()->subDays($daysAgo);

            return [
                'label' => $date->translatedFormat('D'),
                'date' => $date->toDateString(),
                'amount' => $dailyRevenue->get($date->toDateString(), 0),
            ];
        });
        $maxRevenue = max(1, (float) $salesChart->max('amount'));

        $cashierCount = $tenant->users()->where('role', 'cashier')->count();
        $recentActivity = (clone $orders)->with(['student:id,name', 'cashier:id,name'])->latest()->limit(5)->get();
        $activeProducts = Product::where('tenant_id', $tenant->id)->where('is_active', true)->count();
        $soldOutProducts = Product::where('tenant_id', $tenant->id)->where('stock', 0)->count();
        $processingOrders = (clone $orders)->whereIn('status', ['pending', 'confirmed', 'processing'])->count();

        return view('owner.halaman_utama.utama', [
            'tenant' => $tenant,
            'todayTransactionCount' => (clone $todayOrders)->count(),
            'todayRevenue' => (clone $todayOrders)->whereIn('status', ['completed', 'paid'])->sum('total'),
            'activeProducts' => $activeProducts,
            'soldOutProducts' => $soldOutProducts,
            'processingOrders' => $processingOrders,
            'cashierCount' => $cashierCount,
            'recentActivity' => $recentActivity,
            'salesChart' => $salesChart,
            'maxRevenue' => $maxRevenue,
        ]);
    }

    public function updateTenant(Request $request): RedirectResponse
    {
        $tenant = $this->tenantFor($request);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'contact_phone' => ['nullable', 'string', 'max:30'],
            'opening_time' => ['nullable', 'date_format:H:i'],
            'closing_time' => ['nullable', 'date_format:H:i'],
            'is_open' => ['required', 'boolean'],
            'logo' => ['nullable', 'image', 'max:2048'],
        ]);

        unset($data['logo']);

        if ($request->hasFile('logo')) {
            if ($tenant->logo_path) {
                Storage::disk('public')->delete($tenant->logo_path);
            }

            $data['logo_path'] = $request->file('logo')->store('tenant-logos', 'public');
        }

        $tenant->update($data);

        return back()->with('success', 'Informasi tenant berhasil diperbarui.');
    }

    private function tenantFor(Request $request): Tenant
    {
        abort_unless($request->user()?->role === 'owner', 403);

        return $request->user()->ownedTenant()->firstOrFail();
    }
}
