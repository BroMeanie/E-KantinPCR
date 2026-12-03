<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\Stan;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SellerScopeTest extends TestCase
{
    use RefreshDatabase;

    private User $nasi;
    private User $gorengan;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);

        $this->nasi = User::where('email', 'penjual@kantin.test')->first();
        $this->nasi->update(['nama_toko' => 'Stan Nasi']);
        $this->gorengan = User::factory()->create(['role' => 'penjual', 'nama_toko' => 'Penjual Gorengan']);
    }

    private function sebagai(User $user)
    {
        return $this->actingAs($user)->withSession(['seller_entered_store' => true]);
    }

    public function test_dashboard_hanya_menampilkan_pesanan_dan_produk_stan_sendiri(): void
    {
        $this->sebagai($this->nasi)->get('/kantin/penjual')
            ->assertOk()
            ->assertSee('ORD-2484')
            ->assertSee('Nasi ayam geprek')
            ->assertDontSee('ORD-2412')
            ->assertDontSee('Bakwan sayur');

        $this->sebagai($this->gorengan)->get('/kantin/penjual')
            ->assertOk()
            ->assertDontSee('ORD-2484')
            ->assertSee('Bakwan sayur');
    }

    public function test_daftar_produk_hanya_milik_stan_sendiri(): void
    {
        $this->sebagai($this->nasi)->get('/products')
            ->assertSee('Nasi ayam geprek')
            ->assertDontSee('Risol mayo')
            ->assertDontSee('Air mineral');
    }

    public function test_penjual_tidak_bisa_mengubah_atau_menghapus_produk_stan_lain(): void
    {
        $milikLain = Product::where('nama_produk', 'Risol mayo')->first();

        $this->sebagai($this->nasi)->get("/products/{$milikLain->id}/edit")->assertNotFound();
        $this->sebagai($this->nasi)->put("/products/{$milikLain->id}", [
            'nama_produk' => 'Diubah', 'kategori' => 'Camilan', 'harga' => 1, 'stok' => 1,
        ])->assertNotFound();
        $this->sebagai($this->nasi)->delete("/products/{$milikLain->id}")->assertNotFound();

        $this->assertSame('Risol mayo', $milikLain->fresh()->nama_produk);
    }

    public function test_produk_baru_masuk_ke_stan_penjual(): void
    {
        $this->sebagai($this->gorengan)->post('/products', [
            'nama_produk' => 'Tahu isi', 'kategori' => 'Camilan', 'harga' => 2000, 'stok' => 5, 'is_aktif' => 1,
        ])->assertRedirect('/products');

        $this->assertSame(
            Stan::where('nama_stan', 'Penjual Gorengan')->value('id'),
            Product::where('nama_produk', 'Tahu isi')->value('stan_id'),
        );
    }

    public function test_penjual_tidak_bisa_mengonfirmasi_pesanan_stan_lain(): void
    {
        $pesananLain = Order::where('nomor', 'ORD-2484')->first();

        $this->sebagai($this->gorengan)->post("/kantin/pesanan/{$pesananLain->id}/konfirmasi")->assertNotFound();
        $this->assertSame('menunggu_konfirmasi', $pesananLain->fresh()->status);

        $this->sebagai($this->nasi)->post("/kantin/pesanan/{$pesananLain->id}/konfirmasi")->assertRedirect();
        $this->assertSame('disiapkan', $pesananLain->fresh()->status);
    }

    public function test_penjual_hanya_mengelola_stan_sendiri(): void
    {
        $stanLain = Stan::where('nama_stan', 'Koperasi PCR')->first();

        $this->sebagai($this->nasi)->get('/stan')
            ->assertOk()->assertSee('Stan Nasi')->assertDontSee('Koperasi PCR');
        $this->sebagai($this->nasi)->get("/stan/{$stanLain->id}/edit")->assertNotFound();
        $this->sebagai($this->nasi)->put("/stan/{$stanLain->id}", ['nama_stan' => 'X', 'jenis' => 'Makanan'])->assertNotFound();
    }
}
