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

        // 3. Tren Mingguan (7 Hari Terakhir)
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

        return view('dashboard', compact(
            'ordersToday', 
            'revenueToday', 
            'weeklyLabels', 
            'weeklyData',
            'orderDiff',
            'revenueDiff'
        ));
    }

    private function calculateDiff($current, $previous)
    {
        if ($previous == 0) return $current > 0 ? 100 : 0;
        return round((($current - $previous) / $previous) * 100, 2);
    }
}
