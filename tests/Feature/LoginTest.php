<?php

namespace Tests\Feature;

use Database\Seeders\DemoAccountSeeder;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    private const PASSWORD = 'Kantin123!';

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_akun_demo_login_ke_dashboard_sesuai_peran(): void
    {
        $this->post('/login', ['email' => 'pembeli@kantin.test', 'password' => self::PASSWORD])
            ->assertRedirect('/dashboard');
        $this->get('/dashboard')->assertRedirect(route('kantin.pembeli'));
        auth()->logout();

        $this->post('/login', ['email' => 'driver@kantin.test', 'password' => self::PASSWORD])
            ->assertRedirect('/dashboard');
        $this->get('/dashboard')->assertRedirect(route('kantin.driver'));
    }

    public function test_penjual_diarahkan_ke_pengaturan_toko_atau_pilih_toko(): void
    {
        $penjual = User::where('email', 'penjual@kantin.test')->first();
        $penjual->update(['nama_toko' => null]);

        $this->post('/login', ['email' => $penjual->email, 'password' => self::PASSWORD]);
        $this->get('/dashboard')->assertRedirect(route('seller.setup'));

        $penjual->update(['nama_toko' => 'Stan Nasi']);
        auth()->logout();
        $this->post('/login', ['email' => $penjual->email, 'password' => self::PASSWORD]);
        $this->get('/dashboard')->assertRedirect(route('seller.entry'));
    }

    public function test_seeder_mereset_password_akun_demo_yang_sudah_ada(): void
    {
        User::where('email', 'pembeli@kantin.test')->update(['password' => Hash::make('lama')]);

        $this->seed(DemoAccountSeeder::class);

        $this->post('/login', ['email' => 'pembeli@kantin.test', 'password' => self::PASSWORD])
            ->assertRedirect('/dashboard');
        $this->assertAuthenticated();
    }

    public function test_password_salah_ditolak(): void
    {
        $this->from('/login')
            ->post('/login', ['email' => 'pembeli@kantin.test', 'password' => 'salah'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_login_berhasil_tidak_dihitung_oleh_pembatas(): void
    {
        foreach (range(1, 8) as $i) {
            $this->post('/login', ['email' => 'pembeli@kantin.test', 'password' => self::PASSWORD])
                ->assertRedirect('/dashboard');
            auth()->logout();
        }
    }

    public function test_lima_percobaan_gagal_mengunci_login_sementara(): void
    {
        foreach (range(1, 5) as $i) {
            $this->post('/login', ['email' => 'pembeli@kantin.test', 'password' => 'salah']);
        }

        $this->post('/login', ['email' => 'pembeli@kantin.test', 'password' => self::PASSWORD])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
