<?php

namespace Tests\Feature;

use App\Models\Stan;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->admin = User::where('email', 'admin@kantin.test')->first();
    }

    private function admin()
    {
        return $this->actingAs($this->admin);
    }

    public function test_admin_login_masuk_ke_dashboard_admin(): void
    {
        $this->post('/login', ['email' => 'admin@kantin.test', 'password' => 'Kantin123!'])->assertRedirect('/dashboard');
        $this->get('/dashboard')->assertRedirect(route('admin.dashboard'));
        $this->get('/admin')->assertOk()->assertSee('Dashboard admin')->assertSee('Calon Driver');
    }

    public function test_halaman_admin_hanya_untuk_admin(): void
    {
        $urls = ['/admin', '/admin/stan', '/admin/penjual', '/admin/driver'];

        foreach ($urls as $url) {
            $this->get($url)->assertRedirect('/login');
        }

        foreach ($urls as $url) {
            foreach (['pembeli@kantin.test', 'penjual@kantin.test', 'driver@kantin.test'] as $email) {
                $user = User::where('email', $email)->first();
                $this->actingAs($user)->withSession(['seller_entered_store' => true])->get($url)->assertForbidden();
            }
        }
    }

    public function test_admin_tidak_bisa_masuk_halaman_peran_lain(): void
    {
        $this->admin()->get('/kantin/pembeli')->assertForbidden();
        $this->admin()->get('/kantin/driver')->assertForbidden();
        $this->admin()->get('/products')->assertForbidden();
    }

    public function test_admin_menambah_stan_baru(): void
    {
        $this->admin()->get('/admin/stan')->assertOk()->assertSee('Stan Nasi')->assertSee('Koperasi PCR');

        $this->admin()->post('/admin/stan', [
            'nama_stan' => 'Warung Bakso', 'jenis' => 'Makanan', 'lokasi' => 'Kantin PCR', 'is_aktif' => 1,
        ])->assertRedirect('/admin/stan');

        $this->assertDatabaseHas('stan', ['nama_stan' => 'Warung Bakso', 'is_aktif' => true]);
    }

    public function test_validasi_stan(): void
    {
        $this->admin()->post('/admin/stan', ['nama_stan' => 'Stan Nasi', 'jenis' => 'Makanan'])->assertSessionHasErrors('nama_stan');
        $this->admin()->post('/admin/stan', ['nama_stan' => 'X', 'jenis' => 'Lain'])->assertSessionHasErrors('jenis');
        $this->admin()->post('/admin/stan', ['nama_stan' => 'Y', 'jenis' => 'Makanan', 'no_whatsapp' => 'abc'])->assertSessionHasErrors('no_whatsapp');
    }

    public function test_mengubah_nama_stan_ikut_mengubah_nama_toko_penjual(): void
    {
        $stan = Stan::where('nama_stan', 'Stan Nasi')->first();

        $this->admin()->put("/admin/stan/{$stan->id}", ['nama_stan' => 'Nasi Bu Ani', 'jenis' => 'Makanan', 'is_aktif' => 1])
            ->assertRedirect('/admin/stan');

        $this->assertSame('Nasi Bu Ani', User::where('email', 'penjual@kantin.test')->value('nama_toko'));
    }

    public function test_stan_nonaktif_tidak_muncul_di_menu_pembeli(): void
    {
        $stan = Stan::where('nama_stan', 'Koperasi PCR')->first();
        $this->admin()->put("/admin/stan/{$stan->id}", ['nama_stan' => 'Koperasi PCR', 'jenis' => 'Koperasi', 'is_aktif' => 0]);

        $pembeli = User::where('email', 'pembeli@kantin.test')->first();
        $this->actingAs($pembeli)->get('/kantin/menu')->assertOk()->assertDontSee('Roti cokelat');
    }

    public function test_produk_stan_nonaktif_tidak_bisa_dipesan(): void
    {
        $stan = Stan::where('nama_stan', 'Koperasi PCR')->first();
        $stan->update(['is_aktif' => false]);
        $roti = \App\Models\Product::where('nama_produk', 'Roti cokelat')->first();
        $stokAwal = $roti->stok;

        $pembeli = User::where('email', 'pembeli@kantin.test')->first();
        $this->actingAs($pembeli)->post('/kantin/pesanan', [
            'pembeli' => 'Pembeli', 'pembeli_no_hp' => '081234567890', 'tujuan' => 'Gedung Teknik',
            'items' => [$roti->id => 1],
        ])->assertSessionHasErrors('items');

        $this->assertSame($stokAwal, $roti->fresh()->stok);
    }

    public function test_stan_dengan_pesanan_atau_penjual_tidak_bisa_dihapus(): void
    {
        $nasi = Stan::where('nama_stan', 'Stan Nasi')->first();

        $this->admin()->delete("/admin/stan/{$nasi->id}")->assertSessionHas('error');
        $this->assertModelExists($nasi);
    }

    public function test_stan_kosong_bisa_dihapus(): void
    {
        $stan = Stan::create(['nama_stan' => 'Stan Kosong', 'jenis' => 'Camilan', 'is_aktif' => true]);

        $this->admin()->delete("/admin/stan/{$stan->id}")->assertRedirect('/admin/stan');
        $this->assertModelMissing($stan);
    }

    public function test_admin_membuat_akun_penjual_untuk_stan_baru_dan_penjual_bisa_masuk(): void
    {
        $stan = Stan::create(['nama_stan' => 'Warung Bakso', 'jenis' => 'Makanan', 'is_aktif' => true]);

        $this->admin()->post('/admin/penjual', [
            'name' => 'Pak Bakso', 'email' => 'bakso@kantin.test', 'stan_id' => $stan->id, 'password' => 'rahasia123',
        ])->assertRedirect('/admin/penjual');

        $penjual = User::where('email', 'bakso@kantin.test')->first();
        $this->assertSame('penjual', $penjual->role);
        $this->assertSame($stan->id, $penjual->stan_id);
        $this->assertSame('Warung Bakso', $penjual->nama_toko);

        auth()->logout();
        $this->post('/login', ['email' => 'bakso@kantin.test', 'password' => 'rahasia123']);
        $this->get('/dashboard')->assertRedirect(route('seller.entry'));
        $this->post('/penjual/pilih-toko/masuk')->assertRedirect(route('kantin.penjual'));
        $this->get('/kantin/penjual')->assertOk()->assertDontSee('ORD-2484');
    }

    public function test_validasi_akun_penjual(): void
    {
        $stan = Stan::first();

        $this->admin()->post('/admin/penjual', ['name' => 'A', 'email' => 'penjual@kantin.test', 'stan_id' => $stan->id, 'password' => 'rahasia123'])
            ->assertSessionHasErrors('email');
        $this->admin()->post('/admin/penjual', ['name' => 'A', 'email' => 'a@kantin.test', 'stan_id' => 999, 'password' => 'rahasia123'])
            ->assertSessionHasErrors('stan_id');
        $this->admin()->post('/admin/penjual', ['name' => 'A', 'email' => 'a@kantin.test', 'stan_id' => $stan->id, 'password' => '123'])
            ->assertSessionHasErrors('password');
    }

    public function test_admin_mengubah_dan_menghapus_akun_penjual(): void
    {
        $penjual = User::where('email', 'gorengan@kantin.test')->first();
        $koperasi = Stan::where('nama_stan', 'Koperasi PCR')->first();

        $this->admin()->put("/admin/penjual/{$penjual->id}", [
            'name' => 'Gorengan Baru', 'email' => 'gorengan@kantin.test', 'stan_id' => $koperasi->id, 'password' => '',
        ])->assertRedirect('/admin/penjual');

        $penjual->refresh();
        $this->assertSame($koperasi->id, $penjual->stan_id);
        $this->assertSame('Koperasi PCR', $penjual->nama_toko);
        $this->assertTrue(password_verify('Kantin123!', $penjual->password), 'Kata sandi tidak boleh berubah bila dikosongkan.');

        $this->admin()->delete("/admin/penjual/{$penjual->id}")->assertRedirect('/admin/penjual');
        $this->assertModelMissing($penjual);
    }

    public function test_admin_tidak_bisa_mengubah_akun_non_penjual_lewat_menu_penjual(): void
    {
        $pembeli = User::where('email', 'pembeli@kantin.test')->first();

        $this->admin()->get("/admin/penjual/{$pembeli->id}/edit")->assertNotFound();
        $this->admin()->delete("/admin/penjual/{$pembeli->id}")->assertNotFound();
        $this->assertModelExists($pembeli);
    }

    public function test_setujui_hanya_untuk_driver(): void
    {
        $pembeli = User::where('email', 'pembeli@kantin.test')->first();

        $this->admin()->post("/admin/driver/{$pembeli->id}/tolak")->assertNotFound();
        $this->assertSame('aktif', $pembeli->fresh()->status);
    }

    public function test_akun_demo_penjual_langsung_terhubung_ke_stannya(): void
    {
        $this->assertSame('Stan Nasi', User::where('email', 'penjual@kantin.test')->first()->stan->nama_stan);
        $this->assertSame('Penjual Gorengan', User::where('email', 'gorengan@kantin.test')->first()->stan->nama_stan);
        $this->assertSame('Koperasi PCR', User::where('email', 'koperasi@kantin.test')->first()->stan->nama_stan);
    }
}
