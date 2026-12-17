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

    public const BAYAR_LABELS = [
        'belum_bayar' => 'Belum dibayar',
        'menunggu_verifikasi' => 'Menunggu verifikasi',
        'lunas' => 'Lunas',
        'bukti_ditolak' => 'Bukti ditolak',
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
        'status_bayar',
        'bukti_pembayaran',
        'catatan_bayar',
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

    public function getBayarLabelAttribute(): string
    {
        return self::BAYAR_LABELS[$this->status_bayar] ?? ucfirst($this->status_bayar);
    }

    /** Kelas pill untuk status pembayaran. */
    public function getBayarPillAttribute(): string
    {
        return match ($this->status_bayar) {
            'lunas' => 'pill-green',
            'menunggu_verifikasi' => 'pill-amber',
            'bukti_ditolak' => 'pill-red',
            default => 'pill-gray',
        };
    }

    /** Pembeli boleh mengunggah (atau mengunggah ulang) bukti selama pesanan belum dibatalkan. */
    public function bisaUnggahBukti(): bool
    {
        return $this->status !== 'dibatalkan' && in_array($this->status_bayar, ['belum_bayar', 'bukti_ditolak'], true);
    }
}
