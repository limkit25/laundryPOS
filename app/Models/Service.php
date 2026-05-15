<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['name', 'category', 'price', 'unit'];

    public function outlets()
    {
        return $this->belongsToMany(Outlet::class, 'outlet_service');
    }
}
