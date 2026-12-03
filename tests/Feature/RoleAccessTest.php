<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    private function as(string $role)
    {
        $user = User::where('role', $role)->firstOrFail();

        if ($role === 'penjual') {
            $user->update(['nama_toko' => 'Stan Nasi']);
        }

        return $this->actingAs($user)->withSession(['seller_entered_store' => true]);
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        foreach (['/kantin/pembeli', '/kantin/penjual', '/kantin/driver', '/products', '/stan'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
    }

    public function test_pembeli_hanya_boleh_halaman_pembeli(): void
    {
        $this->as('pembeli')->get('/kantin/pembeli')->assertOk();
        $this->as('pembeli')->get('/kantin/menu')->assertOk();
        $this->as('pembeli')->get('/kantin/penjual')->assertForbidden();
        $this->as('pembeli')->get('/kantin/driver')->assertForbidden();
        $this->as('pembeli')->get('/products')->assertForbidden();
        $this->as('pembeli')->get('/stan')->assertForbidden();
    }

    public function test_penjual_hanya_boleh_halaman_penjual(): void
    {
        $this->as('penjual')->get('/kantin/penjual')->assertOk();
        $this->as('penjual')->get('/products')->assertOk();
        $this->as('penjual')->get('/stan')->assertOk();
        $this->as('penjual')->get('/kantin/pembeli')->assertForbidden();
        $this->as('penjual')->get('/kantin/driver')->assertForbidden();
    }

    public function test_driver_hanya_boleh_halaman_driver(): void
    {
        $this->as('driver')->get('/kantin/driver')->assertOk();
        $this->as('driver')->get('/kantin/pembeli')->assertForbidden();
        $this->as('driver')->get('/kantin/penjual')->assertForbidden();
        $this->as('driver')->get('/products')->assertForbidden();
    }
}
