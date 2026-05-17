<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = ['invoice_number', 'outlet_id', 'customer_name', 'customer_phone', 'total_amount', 'discount', 'voucher_code', 'payment_status', 'order_status', 'proof_image_path'];

    public function outlet()
    {
        return $this->belongsTo(Outlet::class);
    }

    public function items()
    {
        return $this->hasMany(TransactionItem::class);
    }
}
