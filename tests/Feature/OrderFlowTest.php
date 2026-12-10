<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\Stan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderFlowTest extends TestCase
{
    use RefreshDatabase;

    private User $pembeli;
    private User $penjual;
    private User $driver;
    private Stan $stan;
    private Product $produk;

    protected function setUp(): void
    {
        parent::setUp();
        $this->pembeli = User::factory()->create(['role' => 'pembeli']);
        $this->penjual = User::factory()->create(['role' => 'penjual', 'nama_toko' => 'Stan Uji']);
        $this->driver = User::factory()->create(['role' => 'driver'])->refresh();
        $this->stan = $this->penjual->stanToko();
        $this->produk = Product::create(['stan_id' => $this->stan->id, 'nama_produk' => 'Nasi Uji', 'kategori' => 'Makanan', 'harga' => 10000, 'stok' => 5, 'is_aktif' => true]);
    }

    private function buatPesanan(string $status = 'menunggu_konfirmasi', int $jumlah = 2): Order
    {
        $this->produk->decrement('stok', $jumlah);
        $order = Order::create(['stan_id' => $this->stan->id, 'pembeli_id' => $this->pembeli->id, 'nomor' => 'ORD-'.uniqid(), 'pembeli' => 'P', 'pembeli_no_hp' => '0812345678', 'tujuan' => 'Lab', 'total' => 24000, 'biaya_antar' => 4000, 'status' => $status]);
        $order->items()->create(['product_id' => $this->produk->id, 'nama_produk' => 'Nasi Uji', 'jumlah' => $jumlah, 'harga_satuan' => 10000, 'subtotal' => 10000 * $jumlah]);

        return $order;
    }

    private function penjualSession()
    {
        return $this->actingAs($this->penjual)->withSession(['seller_entered_store' => true]);
    }

    public function test_pembeli_melihat_riwayat_dan_detail_pesanan_sendiri(): void
    {
        $order = $this->buatPesanan();
        $lain = User::factory()->create(['role' => 'pembeli']);

        $this->actingAs($this->pembeli)->get('/kantin/pesanan-saya')->assertOk()->assertSee($order->nomor);
        $this->get("/kantin/pesanan-saya/{$order->id}")->assertOk()->assertSee('Menunggu konfirmasi');
        $this->get('/kantin/pesanan-saya?status=selesai')->assertOk()->assertDontSee($order->nomor);

        $this->actingAs($lain)->get("/kantin/pesanan-saya/{$order->id}")->assertNotFound();
        $this->get('/kantin/pesanan-saya')->assertDontSee($order->nomor);
    }

    public function test_pembeli_batal_sebelum_konfirmasi_mengembalikan_stok(): void
    {
        $order = $this->buatPesanan();
        $this->assertSame(3, $this->produk->fresh()->stok);

        $this->actingAs($this->pembeli)->post("/kantin/pesanan-saya/{$order->id}/batal", ['alasan' => 'Salah pesan'])->assertRedirect();

        $this->assertSame('dibatalkan', $order->fresh()->status);
        $this->assertSame('pembeli', $order->fresh()->dibatalkan_oleh);
        $this->assertSame(5, $this->produk->fresh()->stok);
    }

    public function test_pembeli_tidak_bisa_batal_setelah_dikonfirmasi_atau_milik_orang_lain(): void
    {
        $order = $this->buatPesanan('disiapkan');
        $this->actingAs($this->pembeli)->post("/kantin/pesanan-saya/{$order->id}/batal")->assertStatus(409);
        $this->assertSame('disiapkan', $order->fresh()->status);

        $baru = $this->buatPesanan();
        $this->actingAs(User::factory()->create(['role' => 'pembeli']))->post("/kantin/pesanan-saya/{$baru->id}/batal")->assertNotFound();
        $this->assertSame('menunggu_konfirmasi', $baru->fresh()->status);
    }

    public function test_penjual_menolak_dengan_alasan_dan_stok_kembali(): void
    {
        $order = $this->buatPesanan();

        $this->penjualSession()->post("/kantin/pesanan/{$order->id}/tolak", [])->assertSessionHasErrors('alasan');
        $this->post("/kantin/pesanan/{$order->id}/tolak", ['alasan' => 'Bahan habis'])->assertRedirect();

        $this->assertSame('dibatalkan', $order->fresh()->status);
        $this->assertSame('Bahan habis', $order->fresh()->alasan_batal);
        $this->assertSame(5, $this->produk->fresh()->stok);

        $this->actingAs($this->pembeli)->get("/kantin/pesanan-saya/{$order->id}")->assertSee('Bahan habis');
    }

    public function test_penjual_tidak_bisa_menolak_atau_menandai_pesanan_stan_lain(): void
    {
        $order = $this->buatPesanan('disiapkan');
        $lain = User::factory()->create(['role' => 'penjual', 'nama_toko' => 'Stan Lain']);

        $this->actingAs($lain)->withSession(['seller_entered_store' => true])
            ->post("/kantin/pesanan/{$order->id}/tolak", ['alasan' => 'x'])->assertNotFound();
        $this->post("/kantin/pesanan/{$order->id}/siap")->assertNotFound();
        $this->assertSame('disiapkan', $order->fresh()->status);
    }

    public function test_alur_lengkap_konfirmasi_siap_ambil_dan_driver(): void
    {
        $order = $this->buatPesanan();

        // Driver belum melihat pesanan sebelum ditandai siap, dan tidak bisa mengambilnya.
        $this->penjualSession()->post("/kantin/pesanan/{$order->id}/konfirmasi");
        $this->assertSame('disiapkan', $order->fresh()->status);
        $this->flushSession();
        $this->actingAs($this->driver)->get('/kantin/driver')->assertDontSee($order->nomor);
        $this->post("/kantin/pesanan/{$order->id}/ambil")->assertStatus(409);

        $this->penjualSession()->post("/kantin/pesanan/{$order->id}/siap")->assertRedirect();
        $this->assertSame('siap_diambil', $order->fresh()->status);

        $this->actingAs($this->driver)->get('/kantin/driver')->assertSee($order->nomor);
        $this->post("/kantin/pesanan/{$order->id}/ambil")->assertRedirect();
        $this->assertSame('diantar', $order->fresh()->status);
        $this->assertSame($this->driver->id, $order->fresh()->driver_id);

        // Driver lain tidak bisa mengambil pesanan yang sama.
        $driver2 = User::factory()->create(['role' => 'driver'])->refresh();
        $this->actingAs($driver2)->post("/kantin/pesanan/{$order->id}/ambil")->assertStatus(409);

        $this->actingAs($this->pembeli)->get("/kantin/pesanan-saya/{$order->id}")->assertSee($this->driver->name);
    }

    public function test_penjual_tidak_bisa_menandai_siap_pesanan_yang_belum_dikonfirmasi(): void
    {
        $order = $this->buatPesanan();
        $this->penjualSession()->post("/kantin/pesanan/{$order->id}/siap")->assertStatus(409);
        $this->assertSame('menunggu_konfirmasi', $order->fresh()->status);
    }

    public function test_ketersediaan_driver_tersimpan_di_database(): void
    {
        $order = $this->buatPesanan('siap_diambil');
        $this->assertTrue($this->driver->fresh()->driver_tersedia);

        $this->actingAs($this->driver)->post('/kantin/driver/availability')->assertRedirect();
        $this->assertFalse($this->driver->fresh()->driver_tersedia);

        // Tetap tidak tersedia setelah logout dan login ulang, dan tidak bisa mengambil pesanan.
        $this->post('/logout');
        $this->actingAs($this->driver->fresh())->post("/kantin/pesanan/{$order->id}/ambil")->assertForbidden();

        $this->post('/kantin/driver/availability');
        $this->assertTrue($this->driver->fresh()->driver_tersedia);
        $this->post("/kantin/pesanan/{$order->id}/ambil")->assertRedirect();
    }
}
