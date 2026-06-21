<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasUuids;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // Penting untuk membedakan 'customer' atau 'tenant'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Relasi: User (jika sebagai tenant) punya satu profil Toko/Tenant
    public function tenant(): HasOne
    {
        return $this->hasOne(Tenant::class);
    }

    // Relasi: User (jika sebagai customer) bisa punya banyak pesanan
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'customer_id');
    }
}
