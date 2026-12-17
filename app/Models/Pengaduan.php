<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengaduan extends Model
{
    protected $table = 'pengaduan';

    public const KATEGORI = [
        'pesanan' => 'Pesanan',
        'pembayaran' => 'Pembayaran',
        'pengantaran' => 'Pengantaran',
        'akun' => 'Akun',
        'lainnya' => 'Lainnya',
    ];

    public const STATUS = [
        'baru' => 'Baru',
        'diproses' => 'Diproses',
        'selesai' => 'Selesai',
    ];

    protected $fillable = ['user_id', 'order_id', 'kategori', 'isi', 'status', 'tanggapan', 'ditanggapi_at'];

    protected function casts(): array
    {
        return ['ditanggapi_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function getKategoriLabelAttribute(): string
    {
        return self::KATEGORI[$this->kategori] ?? ucfirst($this->kategori);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS[$this->status] ?? ucfirst($this->status);
    }

    /** Kelas pill sesuai status. */
    public function getStatusPillAttribute(): string
    {
        return match ($this->status) {
            'baru' => 'pill-amber',
            'diproses' => 'pill-blue',
            default => 'pill-green',
        };
    }
}
