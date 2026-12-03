<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    private const PASSWORD = 'Kantin123!';

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    private function dataPembeli(array $override = []): array
    {
        return $override + [
            'name' => 'Budi', 'email' => 'budi@kantin.test', 'no_hp' => '081111111111',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
        ];
    }

    private function dataDriver(array $override = []): array
    {
        return $override + [
            'name' => 'Sari', 'nim' => '2331999', 'no_hp' => '082222222222', 'email' => 'sari@kantin.test',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
        ];
    }

    public function test_halaman_daftar_bisa_dibuka_tamu(): void
    {
        $this->get('/daftar')->assertOk()->assertSee('Buat akun pembeli');
        $this->get('/daftar/driver')->assertOk()->assertSee('NIM');
        $this->get('/login')->assertSee('Daftar sebagai pembeli');
    }

    public function test_pembeli_bisa_mendaftar_dan_langsung_masuk(): void
    {
        $this->post('/daftar', $this->dataPembeli())->assertRedirect('/dashboard');

        $user = User::where('email', 'budi@kantin.test')->first();
        $this->assertSame('pembeli', $user->role);
        $this->assertSame('aktif', $user->status);
        $this->assertAuthenticatedAs($user);
        $this->get('/kantin/pembeli')->assertOk();
    }

    public function test_pendaftar_tidak_bisa_memilih_peran_sendiri(): void
    {
        $this->post('/daftar', $this->dataPembeli(['role' => 'admin', 'status' => 'aktif']));

        $this->assertSame('pembeli', User::where('email', 'budi@kantin.test')->value('role'));
    }

    public function test_validasi_pendaftaran_pembeli(): void
    {
        $this->post('/daftar', $this->dataPembeli(['email' => 'pembeli@kantin.test']))->assertSessionHasErrors('email');
        $this->post('/daftar', $this->dataPembeli(['password_confirmation' => 'beda']))->assertSessionHasErrors('password');
        $this->post('/daftar', $this->dataPembeli(['password' => 'pendek', 'password_confirmation' => 'pendek']))->assertSessionHasErrors('password');
        $this->assertGuest();
    }

    public function test_driver_mendaftar_menunggu_persetujuan_dan_belum_bisa_login(): void
    {
        $this->post('/daftar/driver', $this->dataDriver())->assertRedirect('/login');
        $this->assertGuest();

        $driver = User::where('email', 'sari@kantin.test')->first();
        $this->assertSame('driver', $driver->role);
        $this->assertSame('menunggu', $driver->status);
        $this->assertSame('2331999', $driver->nim);

        $this->post('/login', ['email' => 'sari@kantin.test', 'password' => 'rahasia123'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->get('/kantin/driver')->assertRedirect('/login');
    }

    public function test_driver_wajib_isi_nim_dan_hp_valid(): void
    {
        $this->post('/daftar/driver', $this->dataDriver(['nim' => '']))->assertSessionHasErrors('nim');
        $this->post('/daftar/driver', $this->dataDriver(['nim' => 'abc']))->assertSessionHasErrors('nim');
        $this->post('/daftar/driver', $this->dataDriver(['no_hp' => '']))->assertSessionHasErrors('no_hp');
        $this->post('/daftar/driver', $this->dataDriver(['nim' => '2331001']))->assertSessionHasErrors('nim');
        $this->assertDatabaseMissing('users', ['email' => 'sari@kantin.test']);
    }

    public function test_admin_menyetujui_driver_lalu_driver_bisa_login(): void
    {
        $this->post('/daftar/driver', $this->dataDriver());
        $driver = User::where('email', 'sari@kantin.test')->first();

        $admin = User::where('email', 'admin@kantin.test')->first();
        $this->actingAs($admin)->get('/admin/driver')->assertOk()->assertSee('Sari')->assertSee('2331999');
        $this->actingAs($admin)->post("/admin/driver/{$driver->id}/setujui")->assertRedirect();
        $this->assertSame('aktif', $driver->fresh()->status);

        auth()->logout();
        $this->post('/login', ['email' => 'sari@kantin.test', 'password' => 'rahasia123'])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($driver);
        $this->get('/kantin/driver')->assertOk();
    }

    public function test_driver_yang_ditolak_tidak_bisa_login(): void
    {
        $driver = User::where('email', 'driver.baru@kantin.test')->first();
        $admin = User::where('email', 'admin@kantin.test')->first();

        $this->actingAs($admin)->post("/admin/driver/{$driver->id}/tolak")->assertRedirect();
        auth()->logout();

        $this->post('/login', ['email' => $driver->email, 'password' => self::PASSWORD])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_akun_demo_driver_baru_menunggu_persetujuan(): void
    {
        $this->post('/login', ['email' => 'driver.baru@kantin.test', 'password' => self::PASSWORD])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_driver_aktif_yang_dinonaktifkan_langsung_kehilangan_akses(): void
    {
        $driver = User::where('email', 'driver@kantin.test')->first();
        $this->actingAs($driver)->get('/kantin/driver')->assertOk();

        $driver->update(['status' => 'ditolak']);

        $this->actingAs($driver->fresh())->get('/kantin/driver')->assertForbidden();
    }

    public function test_non_admin_tidak_bisa_menyetujui_driver(): void
    {
        $driver = User::where('email', 'driver.baru@kantin.test')->first();

        $this->actingAs(User::where('email', 'pembeli@kantin.test')->first())
            ->post("/admin/driver/{$driver->id}/setujui")->assertForbidden();
        $this->assertSame('menunggu', $driver->fresh()->status);
    }
}
