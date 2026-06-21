<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'order_id',
        'menu_id',
        'quantity',
    ];

    // Relasi: Item ini bagian dari transaksi Order yang mana
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    // Relasi: Item ini merujuk ke Menu yang mana
    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }
}
