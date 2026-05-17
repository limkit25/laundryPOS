<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CashierShift extends Model
{
    protected $fillable = [
        'outlet_id',
        'cashier_name',
        'start_time',
        'end_time',
        'starting_cash',
        'sold_cash',
        'sold_non_cash',
        'expected_closing_cash',
        'actual_closing_cash',
        'difference',
        'notes',
        'status',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'starting_cash' => 'decimal:2',
        'sold_cash' => 'decimal:2',
        'sold_non_cash' => 'decimal:2',
        'expected_closing_cash' => 'decimal:2',
        'actual_closing_cash' => 'decimal:2',
        'difference' => 'decimal:2',
    ];

    public function outlet()
    {
        return $this->belongsTo(Outlet::class);
    }
}
