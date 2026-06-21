<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'customer_id',
        'tenant_id',
        'room_number', // Kolom input nomor kelas
        'total_price',
        'status',
    ];

    // Relasi: Pesanan dibuat oleh seorang Customer (User)
    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    // Relasi: Pesanan ditujukan ke Tenant mana
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    // Relasi: Satu nota pesanan berisi banyak rincian item makanan
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
