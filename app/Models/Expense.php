<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $fillable = ['outlet_id', 'category', 'amount', 'notes', 'date'];

    public function outlet()
    {
        return $this->belongsTo(Outlet::class);
    }
}
