<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'stan_id',
        'nama_produk',
        'kategori',
        'deskripsi',
        'gambar',
        'harga',
        'stok',
        'is_aktif',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'stok' => 'integer',
            'is_aktif' => 'boolean',
        ];
    }

    public function stan(): BelongsTo
    {
        return $this->belongsTo(Stan::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
