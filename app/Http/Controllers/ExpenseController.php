<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index()
    {
        $expenses = Expense::with('outlet')->latest()->paginate(20);
        return view('expenses.index', compact('expenses'));
    }
}
