<?php

namespace Tests\Feature\Pengasuh;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaporanHarianIndexTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_pengasuh_dengan_izin_dapat_membuka_halaman_laporan_harian(): void
    {
        $pengasuh = User::factory()->create(['nama' => 'Siti Rahmawati'])->assignRole('pengasuh');

        $this->actingAs($pengasuh)
            ->get(route('pengasuh.laporan-harian.index'))
            ->assertOk()
            ->assertSee('Laporan Harian');
    }

    public function test_orang_tua_ditolak_mengakses_halaman_laporan_harian_pengasuh(): void
    {
        $ortu = User::factory()->create(['nama' => 'Budi Santoso'])->assignRole('orang_tua');

        $this->actingAs($ortu)
            ->get(route('pengasuh.laporan-harian.index'))
            ->assertForbidden();
    }
}
