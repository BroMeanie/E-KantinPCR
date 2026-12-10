<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'nama_toko', 'stan_id', 'status', 'nim', 'no_hp', 'driver_tersedia'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $attributes = ['status' => 'aktif'];

    public const STATUS_AKTIF = 'aktif';
    public const STATUS_MENUNGGU = 'menunggu';
    public const STATUS_DITOLAK = 'ditolak';

    public function isAktif(): bool
    {
        return $this->status === self::STATUS_AKTIF;
    }

    public function stan(): BelongsTo
    {
        return $this->belongsTo(Stan::class);
    }

    /**
     * Stan milik penjual ini. Dibuat/ditautkan otomatis dari nama toko bila belum ada.
     */
    public function stanToko(): Stan
    {
        if (! $this->stan_id || ! $this->stan) {
            $stan = Stan::firstOrCreate(
                ['nama_stan' => $this->nama_toko],
                ['jenis' => 'Makanan', 'is_aktif' => true, 'lokasi' => 'Kantin PCR'],
            );
            $this->update(['stan_id' => $stan->id]);
            $this->setRelation('stan', $stan);
        }

        return $this->stan;
    }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'driver_tersedia' => 'boolean',
        ];
    }
}
