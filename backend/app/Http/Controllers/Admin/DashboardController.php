<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
\Log::info('daah');
\Log::info('hellp:');
class DashboardController extends Controller
{
    public function index() {
        try {
            $kpis = [
                'total_orders' => \App\Models\Order::count(),
                'total_vendors' => \App\Models\Vendor::count(),
                'total_customers' => \App\Models\User::where('role', 'customer')->count(),
                'revenue' => \App\Models\Order::sum('total'),
            ];
            \Log::info('Dashboard KPIs:', $kpis);
            return response()->json($kpis);
        } catch (\Exception $e) {
            \Log::error('Dashboard error: ' . $e->getMessage());
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
