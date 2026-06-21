<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tenant extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'user_id',
        'tenant_name',
        'is_open',
    ];

    protected $casts = [
        'is_open' => 'boolean',
    ];

    // Relasi: Tenant ini dimiliki oleh seorang User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Tenant punya banyak menu makanan/minuman
    public function menus(): HasMany
    {
        return $this->hasMany(Menu::class);
    }

    // Relasi: Tenant menerima banyak pesanan masuk
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
