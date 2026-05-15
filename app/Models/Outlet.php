<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Outlet extends Model
{
    protected $fillable = ['name', 'address', 'phone', 'receipt_footer', 'access_token'];

    public function users()
    {
        return $this->belongsToMany(User::class);
    }
}
