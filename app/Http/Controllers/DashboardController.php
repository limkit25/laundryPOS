<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $outletIds = auth()->user()->activeOutletIds();
        
        // 1. Order Selesai Hari Ini
        $ordersToday = Transaction::whereIn('outlet_id', $outletIds)
            ->whereDate('created_at', Carbon::today())
            ->where('order_status', 'Finished')
            ->count();

        // 2. Pendapatan Hari Ini
        $revenueToday = Transaction::whereIn('outlet_id', $outletIds)
            ->whereDate('created_at', Carbon::today())
            ->sum('total_amount');

        // 3. Pendapatan Bulan Ini (Monthly Revenue)
        $revenueThisMonth = Transaction::whereIn('outlet_id', $outletIds)
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->sum('total_amount');

        // 4. Tren Mingguan (7 Hari Terakhir)
        $weeklyLabels = [];
        $weeklyData = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $weeklyLabels[] = $date->translatedFormat('l'); // Senin, Selasa, dst.
            
            $count = Transaction::whereIn('outlet_id', $outletIds)
                ->whereDate('created_at', $date)
                ->count();
                
            $weeklyData[] = $count;
        }

        // 5. Tren Bulanan Pendapatan (6 Bulan Terakhir)
        $monthlyRevenueLabels = [];
        $monthlyRevenueData = [];
        for ($i = 5; $i >= 0; $i--) {
            $monthDate = Carbon::today()->startOfMonth()->subMonths($i);
            $monthlyRevenueLabels[] = $monthDate->translatedFormat('F Y');
            $sum = Transaction::whereIn('outlet_id', $outletIds)
                ->whereMonth('created_at', $monthDate->month)
                ->whereYear('created_at', $monthDate->year)
                ->sum('total_amount');
            $monthlyRevenueData[] = (float)$sum;
        }

        // 6. Breakdown Layanan Paling Laris (Top 5 Services)
        $topServices = \App\Models\TransactionItem::whereHas('transaction', function($q) use ($outletIds) {
                $q->whereIn('outlet_id', $outletIds);
            })
            ->select('service_id', \DB::raw('SUM(qty) as total_qty'), \DB::raw('SUM(subtotal) as total_subtotal'))
            ->groupBy('service_id')
            ->orderByDesc('total_qty')
            ->take(5)
            ->with('service')
            ->get();

        $topServiceLabels = [];
        $topServiceData = [];
        foreach ($topServices as $ts) {
            $topServiceLabels[] = $ts->service->name ?? 'Layanan Lain';
            $topServiceData[] = (float)$ts->total_qty;
        }

        // 7. Pelanggan Terbanyak / Top Spending Customers (CRM)
        $topCustomers = Transaction::whereIn('outlet_id', $outletIds)
            ->select('customer_name', 'customer_phone', \DB::raw('COUNT(*) as total_orders'), \DB::raw('SUM(total_amount) as total_spending'))
            ->groupBy('customer_name', 'customer_phone')
            ->orderByDesc('total_spending')
            ->take(5)
            ->get();

        // Hitung persentase dibanding kemarin (Opsional, tapi bagus untuk UI)
        $ordersYesterday = Transaction::whereIn('outlet_id', $outletIds)
            ->whereDate('created_at', Carbon::yesterday())
            ->where('order_status', 'Finished')
            ->count();
            
        $revenueYesterday = Transaction::whereIn('outlet_id', $outletIds)
            ->whereDate('created_at', Carbon::yesterday())
            ->sum('total_amount');

        $orderDiff = $this->calculateDiff($ordersToday, $ordersYesterday);
        $revenueDiff = $this->calculateDiff($revenueToday, $revenueYesterday);

        // 8. Pesanan Belum Bayar (Piutang)
        $unpaidCount = Transaction::whereIn('outlet_id', $outletIds)
            ->where('payment_status', 'Unpaid')
            ->count();
        $unpaidTotal = Transaction::whereIn('outlet_id', $outletIds)
            ->where('payment_status', 'Unpaid')
            ->sum('total_amount');

        return view('dashboard', compact(
            'ordersToday', 
            'revenueToday', 
            'revenueThisMonth',
            'weeklyLabels', 
            'weeklyData',
            'monthlyRevenueLabels',
            'monthlyRevenueData',
            'topServiceLabels',
            'topServiceData',
            'topCustomers',
            'orderDiff',
            'revenueDiff',
            'unpaidCount',
            'unpaidTotal'
        ));
    }

    private function calculateDiff($current, $previous)
    {
        if ($previous == 0) return $current > 0 ? 100 : 0;
        return round((($current - $previous) / $previous) * 100, 2);
    }
}
