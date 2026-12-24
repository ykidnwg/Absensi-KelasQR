<?php

namespace Tests\Feature;

use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\Mahasiswa;
use App\Models\SesiAbsensi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiAbsensiTest extends TestCase
{
    use RefreshDatabase;

    private function sesi(Mahasiswa $mahasiswa, array $atribut = []): SesiAbsensi
    {
        return SesiAbsensi::factory()->create(array_merge([
            'kelas_id' => $mahasiswa->kelas_id,
        ], $atribut));
    }

    public function test_guest_gets_json_unauthorized(): void
    {
        $this->get('/api/absensi')
            ->assertUnauthorized()
            ->assertJsonPath('success', false);

        $this->getJson('/api/absensi')->assertUnauthorized();
    }

    public function test_admin_gets_paginated_filtered_absensi(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $kelas = Kelas::factory()->create();
        $budi = Mahasiswa::factory()->create([
            'kelas_id' => $kelas->id,
            'nim' => '2024001',
        ]);
        $budi->user->update(['name' => 'Budi Santoso']);
        $siti = Mahasiswa::factory()->create([
            'kelas_id' => $kelas->id,
            'nim' => '2024002',
        ]);
        $siti->user->update(['name' => 'Siti Aminah']);

        $sesiBudi = $this->sesi($budi, ['judul' => 'Pertemuan 1']);
        $sesiSiti = $this->sesi($siti, ['judul' => 'Pertemuan 2']);

        Absensi::factory()->create([
            'sesi_absensi_id' => $sesiBudi->id,
            'mahasiswa_id' => $budi->id,
            'status' => 'hadir',
            'waktu_absen' => now()->subDay(),
        ]);
        Absensi::factory()->create([
            'sesi_absensi_id' => $sesiSiti->id,
            'mahasiswa_id' => $siti->id,
            'status' => 'izin',
            'waktu_absen' => now()->subDays(2),
        ]);

        $response = $this->actingAs($admin)->getJson('/api/absensi?per_page=1&page=1');
        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('meta.current_page', 1)
            ->assertJsonPath('meta.per_page', 1)
            ->assertJsonPath('meta.total', 2)
            ->assertJsonPath('meta.last_page', 2)
            ->assertJsonPath('summary.total', 2)
            ->assertJsonPath('summary.hadir', 1)
            ->assertJsonPath('summary.tidak_hadir', 1);

        $filtered = $this->actingAs($admin)->getJson('/api/absensi?status=hadir&search=Budi');
        $filtered->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.mahasiswa.user.name', 'Budi Santoso')
            ->assertJsonPath('data.0.mahasiswa.kelas.id', $kelas->id)
            ->assertJsonPath('data.0.sesi_absensi.judul', 'Pertemuan 1')
            ->assertJsonPath('summary.total', 1)
            ->assertJsonPath('summary.hadir', 1)
            ->assertJsonPath('summary.tidak_hadir', 0);

        $this->actingAs($admin)
            ->getJson('/api/absensi?kelas_id=' . $kelas->id . '&mahasiswa_id=' . $siti->id)
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.mahasiswa_id', $siti->id);

        $this->actingAs($admin)
            ->getJson('/api/absensi?sesi_absensi_id=' . $sesiBudi->id)
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->actingAs($admin)
            ->getJson('/api/absensi?tanggal_mulai=' . now()->subDays(2)->toDateString()
                . '&tanggal_selesai=' . now()->subDays(2)->toDateString())
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.mahasiswa_id', $siti->id);
    }

    public function test_api_validates_query_parameters(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->getJson('/api/absensi?status=tidak-ada&per_page=0&kelas_id=999&mahasiswa_id=999&sesi_absensi_id=999&tanggal_mulai=bukan-tanggal')
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'status',
                'per_page',
                'kelas_id',
                'mahasiswa_id',
                'sesi_absensi_id',
                'tanggal_mulai',
            ]);

        $this->actingAs($admin)
            ->getJson('/api/absensi?tanggal_mulai=2026-12-10&tanggal_selesai=2026-12-01')
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['tanggal_selesai']);
    }

    public function test_dosen_only_gets_own_kelas_and_cannot_filter_other_kelas(): void
    {
        $dosen = User::factory()->create(['role' => 'dosen']);
        $kelas = Kelas::factory()->create(['dosen_id' => $dosen->id]);
        $mahasiswa = Mahasiswa::factory()->create(['kelas_id' => $kelas->id]);
        $sesi = $this->sesi($mahasiswa);

        $kelasLain = Kelas::factory()->create();
        $mahasiswaLain = Mahasiswa::factory()->create(['kelas_id' => $kelasLain->id]);
        $sesiLain = $this->sesi($mahasiswaLain);

        Absensi::factory()->create([
            'sesi_absensi_id' => $sesi->id,
            'mahasiswa_id' => $mahasiswa->id,
        ]);
        Absensi::factory()->create([
            'sesi_absensi_id' => $sesiLain->id,
            'mahasiswa_id' => $mahasiswaLain->id,
        ]);

        $this->actingAs($dosen)
            ->getJson('/api/absensi')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.sesi_absensi.kelas_id', $kelas->id);

        $this->actingAs($dosen)
            ->getJson('/api/absensi?kelas_id=' . $kelas->id)
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->actingAs($dosen)
            ->getJson('/api/absensi?kelas_id=' . $kelasLain->id)
            ->assertForbidden();

        $this->actingAs($dosen)
            ->getJson('/api/absensi?mahasiswa_id=' . $mahasiswaLain->id)
            ->assertForbidden();
    }

    public function test_mahasiswa_only_gets_own_absensi_and_cannot_filter_other_mahasiswa(): void
    {
        $kelas = Kelas::factory()->create();
        $mahasiswa = Mahasiswa::factory()->create(['kelas_id' => $kelas->id]);
        $lain = Mahasiswa::factory()->create(['kelas_id' => $kelas->id]);
        $sesi = $this->sesi($mahasiswa);
        $sesiLain = $this->sesi($lain);

        Absensi::factory()->create([
            'sesi_absensi_id' => $sesi->id,
            'mahasiswa_id' => $mahasiswa->id,
        ]);
        Absensi::factory()->create([
            'sesi_absensi_id' => $sesiLain->id,
            'mahasiswa_id' => $lain->id,
        ]);

        $this->actingAs($mahasiswa->user)
            ->getJson('/api/absensi')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.mahasiswa_id', $mahasiswa->id);

        $this->actingAs($mahasiswa->user)
            ->getJson('/api/absensi?mahasiswa_id=' . $lain->id)
            ->assertForbidden();

        $kelasLain = Kelas::factory()->create();
        $this->actingAs($mahasiswa->user)
            ->getJson('/api/absensi?kelas_id=' . $kelasLain->id)
            ->assertForbidden();
    }

    public function test_admin_rekap_page_is_api_driven(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get('/admin/rekap-absensi')
            ->assertOk()
            ->assertSee('/api/absensi', false)
            ->assertDontSee('$daftarAbsensi', false);
    }
}
