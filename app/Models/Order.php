<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const STATUS_LABELS = [
        'menunggu_konfirmasi' => 'Menunggu konfirmasi',
        'disiapkan' => 'Disiapkan',
        'diantar' => 'Diantar',
        'selesai' => 'Selesai',
    ];

    protected $fillable = [
        'stan_id',
        'pembeli_id',
        'driver_id',
        'nomor',
        'pembeli',
        'pembeli_no_hp',
        'tujuan',
        'total',
        'biaya_antar',
        'status',
        'catatan',
        'bukti_pengantaran',
    ];

    protected function casts(): array
    {
        return [
            'total' => 'decimal:2',
            'biaya_antar' => 'decimal:2',
        ];
    }

    public function stan(): BelongsTo
    {
        return $this->belongsTo(Stan::class);
    }

    public function pembeliAkun(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pembeli_id');
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst($this->status);
    }

    public function getStatusKeyAttribute(): string
    {
        return match ($this->status) {
            'menunggu_konfirmasi' => 'menunggu',
            'disiapkan' => 'disiapkan',
            'diantar' => 'diantar',
            'selesai' => 'selesai',
            default => 'blue',
        };
    }
}
