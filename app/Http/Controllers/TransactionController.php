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

        if ($request->start_date) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        if ($request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%")
                  ->orWhere('invoice_number', 'like', "%{$search}%");
            });
        }

        $transactions = $query->latest()->paginate(20)->withQueryString();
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

    public function updateStatus(Request $request, Transaction $transaction)
    {
        $request->validate([
            'order_status' => 'required|in:Received,Production,Finished,Delivered,Cancelled'
        ]);

        $transaction->update([
            'order_status' => $request->order_status,
            'finish_date' => $request->order_status == 'Finished' ? now() : $transaction->finish_date,
            'pickup_date' => $request->order_status == 'Delivered' ? now() : $transaction->pickup_date,
            'process_date' => $request->order_status == 'Production' ? now() : $transaction->process_date,
        ]);

        return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui');
    }
}
