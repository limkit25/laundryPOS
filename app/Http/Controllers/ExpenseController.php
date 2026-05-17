<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $outletIds = auth()->user()->activeOutletIds();
        $query = Expense::with('outlet')->whereIn('outlet_id', $outletIds);

        if ($request->start_date) {
            $query->whereDate('date', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $query->whereDate('date', '<=', $request->end_date);
        }
        if ($request->category) {
            $query->where('category', $request->category);
        }

        $expenses = $query->latest('date')->paginate(20)->withQueryString();

        // Get distinct categories for filter dropdown
        $categories = Expense::whereIn('outlet_id', $outletIds)->select('category')->distinct()->pluck('category');

        return view('expenses.index', compact('expenses', 'categories'));
    }

    public function create()
    {
        return view('expenses.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'category' => 'required|string|max:100',
            'amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string|max:500',
            'date' => 'required|date',
        ]);

        $outletIds = auth()->user()->activeOutletIds();

        Expense::create([
            'outlet_id' => $outletIds[0] ?? null,
            'category' => $request->category,
            'amount' => $request->amount,
            'notes' => $request->notes,
            'date' => $request->date,
        ]);

        return redirect()->route('expenses.index')->with('success', 'Pengeluaran berhasil ditambahkan!');
    }

    public function destroy(Expense $expense)
    {
        $expense->delete();
        return redirect()->route('expenses.index')->with('success', 'Pengeluaran berhasil dihapus!');
    }
}
