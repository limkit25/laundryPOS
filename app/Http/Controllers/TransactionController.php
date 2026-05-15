<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $outletIds = auth()->user()->activeOutletIds();
        $query = Transaction::with(['outlet', 'items.service'])
            ->whereIn('outlet_id', $outletIds);

        if ($request->status) {
            $query->where('order_status', $request->status);
        }

        $transactions = $query->latest()->paginate(20);
        return view('transactions.index', compact('transactions'));
    }

    public function production(Request $request)
    {
        $status = $request->status ?: 'Received';
        $outletIds = auth()->user()->activeOutletIds();
        
        $query = Transaction::with(['outlet', 'items.service'])
            ->whereIn('outlet_id', $outletIds)
            ->where('order_status', $status);

        $transactions = $query->latest()->paginate(20);
        
        // Count for badges
        $counts = [
            'Received' => Transaction::whereIn('outlet_id', $outletIds)->where('order_status', 'Received')->count(),
            'Production' => Transaction::whereIn('outlet_id', $outletIds)->where('order_status', 'Production')->count(),
            'Finished' => Transaction::whereIn('outlet_id', $outletIds)->where('order_status', 'Finished')->count(),
        ];

        return view('transactions.production', compact('transactions', 'status', 'counts'));
    }

    public function show(Transaction $transaction)
    {
        $transaction->load(['outlet', 'items.service']);
        return view('transactions.show', compact('transaction'));
    }
}
