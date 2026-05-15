<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class PublicTransactionController extends Controller
{
    public function track($invoice_number)
    {
        $transaction = Transaction::with(['outlet', 'items.service'])
            ->where('invoice_number', $invoice_number)
            ->firstOrFail();

        return view('public.track', compact('transaction'));
    }
}
