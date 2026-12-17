<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Pengaduan;
use App\Models\Product;
use App\Models\Stan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PaymentComplaintSearchTest extends TestCase
{
    use RefreshDatabase;

    private User $pembeli;
    private User $penjual;
    private Stan $stan;
    private Product $produk;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        $this->pembeli = User::factory()->create(['role' => 'pembeli']);
        $this->penjual = User::factory()->create(['role' => 'penjual', 'nama_toko' => 'Stan Uji']);
        $this->stan = $this->penjual->stanToko();
        $this->produk = Product::create(['stan_id' => $this->stan->id, 'nama_produk' => 'Nasi Uji', 'kategori' => 'Makanan', 'harga' => 10000, 'stok' => 5, 'is_aktif' => true]);
    }

    private function buatPesanan(string $status = 'menunggu_konfirmasi'): Order
    {
        $order = Order::create(['stan_id' => $this->stan->id, 'pembeli_id' => $this->pembeli->id, 'nomor' => 'ORD-'.uniqid(), 'pembeli' => 'P', 'pembeli_no_hp' => '0812345678', 'tujuan' => 'Lab', 'total' => 14000, 'biaya_antar' => 4000, 'status' => $status]);
        $order->items()->create(['product_id' => $this->produk->id, 'nama_produk' => 'Nasi Uji', 'jumlah' => 1, 'harga_satuan' => 10000, 'subtotal' => 10000]);

        return $order;
    }

    private function penjualSession()
    {
        return $this->actingAs($this->penjual)->withSession(['seller_entered_store' => true]);
    }

    private function foto(): UploadedFile
    {
        return UploadedFile::fake()->image('bukti.jpg');
    }

    // --- Bukti pembayaran ---

    public function test_pembeli_mengunggah_bukti_dan_penjual_menerimanya(): void
    {
        $order = $this->buatPesanan();

        $this->actingAs($this->pembeli)->post("/kantin/pesanan-saya/{$order->id}/bayar", ['bukti_pembayaran' => $this->foto()])->assertSessionHas('success');
        $order->refresh();
        $this->assertSame('menunggu_verifikasi', $order->status_bayar);
        Storage::disk('local')->assertExists($order->bukti_pembayaran);

        $this->penjualSession()->get("/kantin/pesanan/{$order->id}/bukti-bayar")->assertOk();
        $this->post("/kantin/pesanan/{$order->id}/verifikasi-bayar", ['aksi' => 'lunas'])->assertSessionHas('success');
        $this->assertSame('lunas', $order->fresh()->status_bayar);
    }

    public function test_penjual_menolak_bukti_dengan_alasan_lalu_pembeli_mengunggah_ulang(): void
    {
        $order = $this->buatPesanan();
        $this->actingAs($this->pembeli)->post("/kantin/pesanan-saya/{$order->id}/bayar", ['bukti_pembayaran' => $this->foto()]);

        $this->penjualSession()->post("/kantin/pesanan/{$order->id}/verifikasi-bayar", ['aksi' => 'tolak'])->assertSessionHasErrors('alasan');
        $this->post("/kantin/pesanan/{$order->id}/verifikasi-bayar", ['aksi' => 'tolak', 'alasan' => 'Nominal tidak sesuai']);
        $this->assertSame('bukti_ditolak', $order->fresh()->status_bayar);

        $this->actingAs($this->pembeli)->get("/kantin/pesanan-saya/{$order->id}")->assertOk()->assertSee('Nominal tidak sesuai');
        $this->post("/kantin/pesanan-saya/{$order->id}/bayar", ['bukti_pembayaran' => $this->foto()])->assertSessionHas('success');
        $this->assertSame('menunggu_verifikasi', $order->fresh()->status_bayar);
    }

    public function test_penjual_menandai_lunas_untuk_pembayaran_tunai(): void
    {
        $order = $this->buatPesanan();

        $this->penjualSession()->post("/kantin/pesanan/{$order->id}/verifikasi-bayar", ['aksi' => 'lunas'])->assertSessionHas('success');
        $this->assertSame('lunas', $order->fresh()->status_bayar);
    }

    public function test_unggah_bukti_ditolak_untuk_file_bukan_gambar_pesanan_orang_lain_dan_pesanan_batal(): void
    {
        $order = $this->buatPesanan();
        $lain = User::factory()->create(['role' => 'pembeli']);
        $batal = $this->buatPesanan('dibatalkan');

        $this->actingAs($this->pembeli)->post("/kantin/pesanan-saya/{$order->id}/bayar", ['bukti_pembayaran' => UploadedFile::fake()->create('x.pdf', 10, 'application/pdf')])->assertSessionHasErrors('bukti_pembayaran');
        $this->post("/kantin/pesanan-saya/{$batal->id}/bayar", ['bukti_pembayaran' => $this->foto()])->assertStatus(409);
        $this->actingAs($lain)->post("/kantin/pesanan-saya/{$order->id}/bayar", ['bukti_pembayaran' => $this->foto()])->assertNotFound();
    }

    public function test_bukti_pembayaran_hanya_bisa_dilihat_pembeli_dan_penjual_terkait(): void
    {
        $order = $this->buatPesanan();
        $this->actingAs($this->pembeli)->post("/kantin/pesanan-saya/{$order->id}/bayar", ['bukti_pembayaran' => $this->foto()]);

        $this->get("/kantin/pesanan/{$order->id}/bukti-bayar")->assertOk();
        $lain = User::factory()->create(['role' => 'pembeli']);
        $this->actingAs($lain)->get("/kantin/pesanan/{$order->id}/bukti-bayar")->assertNotFound();
        $penjualLain = User::factory()->create(['role' => 'penjual', 'nama_toko' => 'Stan Lain']);
        $this->actingAs($penjualLain)->withSession(['seller_entered_store' => true])->get("/kantin/pesanan/{$order->id}/bukti-bayar")->assertNotFound();
        $driver = User::factory()->create(['role' => 'driver']);
        $this->actingAs($driver)->get("/kantin/pesanan/{$order->id}/bukti-bayar")->assertForbidden();
    }

    public function test_penjual_lain_tidak_bisa_memverifikasi_pembayaran(): void
    {
        $order = $this->buatPesanan();
        $penjualLain = User::factory()->create(['role' => 'penjual', 'nama_toko' => 'Stan Lain']);

        $this->actingAs($penjualLain)->withSession(['seller_entered_store' => true])->post("/kantin/pesanan/{$order->id}/verifikasi-bayar", ['aksi' => 'lunas'])->assertNotFound();
        $this->assertSame('belum_bayar', $order->fresh()->status_bayar);
    }

    // --- Pengaduan ---

    public function test_pembeli_mengirim_pengaduan_dan_admin_menanggapi(): void
    {
        $order = $this->buatPesanan();
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($this->pembeli)->post('/kantin/pengaduan', ['kategori' => 'pesanan', 'order_id' => $order->id, 'isi' => 'Pesanan saya belum juga diproses.'])->assertRedirect('/kantin/pengaduan');
        $pengaduan = Pengaduan::firstOrFail();
        $this->assertSame('baru', $pengaduan->status);

        $this->actingAs($admin)->get('/admin/pengaduan')->assertOk()->assertSee('Pesanan saya belum juga diproses.');
        $this->post("/admin/pengaduan/{$pengaduan->id}", ['status' => 'selesai', 'tanggapan' => 'Sudah kami hubungi penjual.'])->assertSessionHas('success');

        $this->actingAs($this->pembeli)->get('/kantin/pengaduan')->assertOk()->assertSee('Sudah kami hubungi penjual.');
    }

    public function test_pengaduan_divalidasi_dan_hanya_boleh_mengaitkan_pesanan_sendiri(): void
    {
        $order = $this->buatPesanan();
        $lain = User::factory()->create(['role' => 'pembeli']);

        $this->actingAs($lain)->post('/kantin/pengaduan', ['kategori' => 'pesanan', 'order_id' => $order->id, 'isi' => 'Ini bukan pesanan saya.'])->assertSessionHasErrors('order_id');
        $this->post('/kantin/pengaduan', ['kategori' => 'pesanan', 'isi' => 'pendek'])->assertSessionHasErrors('isi');
        $this->post('/kantin/pengaduan', ['kategori' => 'ngawur', 'isi' => 'Isi yang cukup panjang.'])->assertSessionHasErrors('kategori');
        $this->assertSame(0, Pengaduan::count());
    }

    public function test_penjual_dan_driver_bisa_melapor_tetapi_admin_dan_tamu_tidak_lewat_jalur_pengguna(): void
    {
        $driver = User::factory()->create(['role' => 'driver']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->penjualSession()->post('/kantin/pengaduan', ['kategori' => 'akun', 'isi' => 'Saya tidak bisa mengubah profil toko.'])->assertSessionHasNoErrors();
        $this->actingAs($driver)->post('/kantin/pengaduan', ['kategori' => 'pengantaran', 'isi' => 'Alamat pembeli kurang jelas.'])->assertSessionHasNoErrors();
        $this->assertSame(2, Pengaduan::count());

        $this->actingAs($admin)->get('/kantin/pengaduan')->assertForbidden();
        $this->actingAs($this->pembeli)->get('/admin/pengaduan')->assertForbidden();
        auth()->logout();
        $this->get('/admin/pengaduan')->assertRedirect('/login');
    }

    // --- Pencarian menu ---

    public function test_menu_bisa_dicari_dan_difilter(): void
    {
        $lain = Stan::create(['nama_stan' => 'Stan Minum', 'jenis' => 'Minuman', 'lokasi' => 'Kantin', 'is_aktif' => true]);
        Product::create(['stan_id' => $lain->id, 'nama_produk' => 'Es Jeruk Segar', 'kategori' => 'Minuman', 'harga' => 5000, 'stok' => 9, 'is_aktif' => true]);

        $this->actingAs($this->pembeli)->get('/kantin/menu?q=jeruk')->assertOk()->assertSee('Es Jeruk Segar')->assertDontSee('Nasi Uji');
        $this->get('/kantin/menu?kategori=Makanan')->assertOk()->assertSee('Nasi Uji')->assertDontSee('Es Jeruk Segar');
        $this->get('/kantin/menu?stan_id='.$lain->id)->assertOk()->assertSee('Es Jeruk Segar')->assertDontSee('Nasi Uji');
        $this->get('/kantin/menu?q=tidakadamenuini')->assertOk()->assertSee('Tidak ada menu yang cocok');
    }

    // --- Bahasa ---

    public function test_pesan_validasi_berbahasa_indonesia(): void
    {
        $this->actingAs($this->pembeli)->post('/kantin/pesanan', [])->assertSessionHasErrors(['pembeli', 'tujuan', 'items']);
        $pesan = session('errors')->first('pembeli');
        $this->assertStringContainsString('wajib diisi', $pesan);
    }
}
