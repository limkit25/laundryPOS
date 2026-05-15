<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MembershipPackage extends Model
{
    protected $fillable = ['name', 'price', 'quota', 'category'];

    public function outlets()
    {
        return $this->belongsToMany(Outlet::class, 'membership_package_outlet');
    }
}
