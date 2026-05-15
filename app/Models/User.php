<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'outlet_id',
    ];

    public function outlets()
    {
        return $this->belongsToMany(Outlet::class);
    }

    public function activeOutlet()
    {
        if ($this->role === 'superadmin') {
            $outletId = session('active_outlet_id');
            if ($outletId === 'all') return null;
            return $outletId ? Outlet::find($outletId) : Outlet::first();
        }
        
        $outletId = session('active_outlet_id');
        if ($outletId === 'all') return null;
        
        if ($outletId) {
            return $this->outlets()->where('outlets.id', $outletId)->first() ?: $this->outlets()->first();
        }
        
        return $this->outlets()->first();
    }

    public function activeOutletIds()
    {
        $session = session('active_outlet_id');
        
        if ($session === 'all') {
            if ($this->role === 'superadmin') {
                return Outlet::pluck('id')->toArray();
            }
            return $this->outlets->pluck('id')->toArray();
        }
        
        $active = $this->activeOutlet();
        return $active ? [$active->id] : [];
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
