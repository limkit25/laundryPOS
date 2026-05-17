<?php

namespace App\Http\Controllers;

use App\Models\CashierShift;
use Illuminate\Http\Request;

class ShiftReportController extends Controller
{
    public function index(Request $request)
    {
        $outletIds = auth()->user()->activeOutletIds();

        // Auto-heal table if not exist
        if (!\Illuminate\Support\Facades\Schema::hasTable('cashier_shifts')) {
            \Illuminate\Support\Facades\Schema::create('cashier_shifts', function ($table) {
                $table->id();
                $table->unsignedBigInteger('outlet_id')->nullable();
                $table->string('cashier_name');
                $table->dateTime('start_time');
                $table->dateTime('end_time')->nullable();
                $table->decimal('starting_cash', 15, 2);
                $table->decimal('sold_cash', 15, 2)->default(0.00);
                $table->decimal('sold_non_cash', 15, 2)->default(0.00);
                $table->decimal('expected_closing_cash', 15, 2)->default(0.00);
                $table->decimal('actual_closing_cash', 15, 2)->nullable();
                $table->decimal('difference', 15, 2)->nullable();
                $table->text('notes')->nullable();
                $table->string('status')->default('open');
                $table->timestamps();
            });
        }

        $query = CashierShift::with('outlet')->whereIn('outlet_id', $outletIds);

        if ($request->cashier_name) {
            $query->where('cashier_name', 'like', "%{$request->cashier_name}%");
        }

        if ($request->start_date) {
            $query->whereDate('start_time', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $query->whereDate('start_time', '<=', $request->end_date);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $shifts = $query->latest('start_time')->paginate(20)->withQueryString();

        // Calculate Shift Stats for active filter
        $totalShifts = $query->count();
        $totalStartingCash = $query->sum('starting_cash');
        $totalSoldCash = $query->sum('sold_cash');
        $totalSoldNonCash = $query->sum('sold_non_cash');
        $totalDiscrepancy = $query->sum('difference');

        return view('shifts.index', compact(
            'shifts',
            'totalShifts',
            'totalStartingCash',
            'totalSoldCash',
            'totalSoldNonCash',
            'totalDiscrepancy'
        ));
    }
}
