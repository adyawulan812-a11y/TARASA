<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nama',
        'email',
        'password',
        'alamat',
        'no_hp',
        'role', // 'user' atau 'admin'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // 🔗 Relasi: 1 user bisa punya banyak pesanan
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    // Cek apakah user adalah admin
    public function isAdmin()
    {
        return $this->role === 'admin';
    }
}
