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
        'siap_diambil' => 'Siap diambil',
        'diantar' => 'Diantar',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    /** Status yang masih berjalan (belum selesai atau dibatalkan). */
    public const STATUS_AKTIF = ['menunggu_konfirmasi', 'disiapkan', 'siap_diambil', 'diantar'];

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
        'alasan_batal',
        'dibatalkan_oleh',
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
            'siap_diambil' => 'siap',
            'diantar' => 'diantar',
            'selesai' => 'selesai',
            'dibatalkan' => 'batal',
            default => 'blue',
        };
    }
}
