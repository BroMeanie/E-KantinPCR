<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Stan extends Model
{
    protected $table = 'stan';

    public const JENIS = ['Makanan', 'Camilan', 'Koperasi'];

    protected $fillable = [
        'nama_stan',
        'jenis',
        'nama_pemilik',
        'lokasi',
        'no_whatsapp',
        'is_aktif',
    ];

    public function penjual(): HasMany
    {
        return $this->hasMany(User::class)->where('role', 'penjual');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    protected function casts(): array
    {
        return [
            'is_aktif' => 'boolean',
        ];
    }
}
