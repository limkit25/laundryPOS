<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    protected $fillable = ['outlet_id', 'code', 'discount_type', 'discount_value', 'min_transaction', 'start_date', 'end_date', 'is_active'];

    public function outlet()
    {
        return $this->belongsTo(Outlet::class);
    }
}
