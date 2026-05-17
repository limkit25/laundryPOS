<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Expense;
use App\Models\TransactionItem;
use App\Models\Member;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->start_date ? Carbon::parse($request->start_date)->startOfDay() : Carbon::now()->startOfMonth();
        $endDate = $request->end_date ? Carbon::parse($request->end_date)->endOfDay() : Carbon::now()->endOfMonth();
        
        $outletIds = auth()->user()->activeOutletIds();

        // 1. Profit & Loss
        $revenue = Transaction::whereIn('outlet_id', $outletIds)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('payment_status', 'Paid')
            ->sum('total_amount');
            
        $expenses = Expense::whereIn('outlet_id', $outletIds)
            ->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
            ->sum('amount');
            
        $profit = $revenue - $expenses;

        // 2. Top Services
        $topServices = TransactionItem::join('services', 'transaction_items.service_id', '=', 'services.id')
            ->select('services.name as item_name', DB::raw('SUM(qty) as total_qty'), DB::raw('COUNT(*) as total_orders'))
            ->whereHas('transaction', function($q) use ($startDate, $endDate, $outletIds) {
                $q->whereIn('outlet_id', $outletIds)->whereBetween('created_at', [$startDate, $endDate]);
            })
            ->groupBy('services.name')
            ->orderBy('total_qty', 'desc')
            ->take(5)
            ->get();

        // 3. Payment Methods
        $paymentMethods = Transaction::select('payment_method', DB::raw('SUM(total_amount) as total'))
            ->whereIn('outlet_id', $outletIds)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('payment_status', 'Paid')
            ->groupBy('payment_method')
            ->get();

        // 4. Top Members
        $topMembers = Transaction::select('customer_name', 'customer_phone', DB::raw('SUM(total_amount) as total_spend'), DB::raw('COUNT(*) as total_trx'))
            ->whereIn('outlet_id', $outletIds)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('payment_status', 'Paid')
            ->groupBy('customer_name', 'customer_phone')
            ->orderBy('total_spend', 'desc')
            ->take(5)
            ->get();

        return view('reports.index', compact(
            'startDate', 'endDate', 'revenue', 'expenses', 'profit', 
            'topServices', 'paymentMethods', 'topMembers'
        ));
    }

    public function export(Request $request)
    {
        $startDate = $request->start_date ? Carbon::parse($request->start_date)->startOfDay() : Carbon::now()->startOfMonth();
        $endDate = $request->end_date ? Carbon::parse($request->end_date)->endOfDay() : Carbon::now()->endOfMonth();
        
        $outletIds = auth()->user()->activeOutletIds();

        // 1. Profit & Loss
        $revenue = Transaction::whereIn('outlet_id', $outletIds)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('payment_status', 'Paid')
            ->sum('total_amount');
            
        $expenses = Expense::whereIn('outlet_id', $outletIds)
            ->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
            ->sum('amount');
            
        $profit = $revenue - $expenses;

        // 2. Top Services
        $topServices = TransactionItem::join('services', 'transaction_items.service_id', '=', 'services.id')
            ->select('services.name as item_name', DB::raw('SUM(qty) as total_qty'), DB::raw('COUNT(*) as total_orders'))
            ->whereHas('transaction', function($q) use ($startDate, $endDate, $outletIds) {
                $q->whereIn('outlet_id', $outletIds)->whereBetween('created_at', [$startDate, $endDate]);
            })
            ->groupBy('services.name')
            ->orderBy('total_qty', 'desc')
            ->take(5)
            ->get();

        // 3. Payment Methods
        $paymentMethods = Transaction::select('payment_method', DB::raw('SUM(total_amount) as total'))
            ->whereIn('outlet_id', $outletIds)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('payment_status', 'Paid')
            ->groupBy('payment_method')
            ->get();

        // 4. Top Members
        $topMembers = Transaction::select('customer_name', 'customer_phone', DB::raw('SUM(total_amount) as total_spend'), DB::raw('COUNT(*) as total_trx'))
            ->whereIn('outlet_id', $outletIds)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('payment_status', 'Paid')
            ->groupBy('customer_name', 'customer_phone')
            ->orderBy('total_spend', 'desc')
            ->take(5)
            ->get();

        return view('reports.export', compact(
            'startDate', 'endDate', 'revenue', 'expenses', 'profit', 
            'topServices', 'paymentMethods', 'topMembers'
        ));
    }
}
