<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Menu extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'tenant_id',
        'item_name',
        'price',
        'is_available',
    ];

    protected $casts = [
        'is_available' => 'boolean',
        'price' => 'integer',
    ];

    // Relasi: Menu ini milik stan/tenant tertentu
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}
