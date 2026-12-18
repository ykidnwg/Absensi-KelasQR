<?php

namespace Tests\Feature;

use App\Models\Kelas;
use App\Models\Mahasiswa;
use App\Models\SesiAbsensi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SesiAbsensiTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_sesi_and_receives_token_once(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $kelas = Kelas::factory()->create();

        $response = $this->actingAs($admin)->postJson('/admin/sesi-absensi', [
            'kelas_id' => $kelas->id,
            'judul' => 'Pertemuan 1',
            'mulai_at' => now()->subMinute()->toDateTimeString(),
            'berakhir_at' => now()->addHour()->toDateTimeString(),
        ]);

        $response->assertCreated()->assertJsonStructure(['data', 'token']);
        $token = $response->json('token');
        $this->assertSame(64, strlen($token));

        $sesi = SesiAbsensi::firstOrFail();
        $this->assertSame(hash('sha256', $token), $sesi->token_hash);
        $this->assertArrayNotHasKey('token_hash', $sesi->toArray());

        $this->actingAs($admin)->getJson('/admin/sesi-absensi')
            ->assertOk()
            ->assertJsonMissingPath('data.0.token_hash');
    }

    public function test_dosen_only_manages_sessions_of_own_kelas(): void
    {
        $dosen = User::factory()->create(['role' => 'dosen']);
        $kelasSendiri = Kelas::factory()->create(['dosen_id' => $dosen->id]);
        $kelasLain = Kelas::factory()->create();

        $this->actingAs($dosen)->postJson('/dosen/sesi-absensi', [
            'kelas_id' => $kelasLain->id,
            'judul' => 'Pertemuan Lain',
            'mulai_at' => now()->toDateTimeString(),
            'berakhir_at' => now()->addHour()->toDateTimeString(),
        ])->assertForbidden();

        $response = $this->actingAs($dosen)->postJson('/dosen/sesi-absensi', [
            'kelas_id' => $kelasSendiri->id,
            'judul' => 'Pertemuan 1',
            'mulai_at' => now()->subMinute()->toDateTimeString(),
            'berakhir_at' => now()->addHour()->toDateTimeString(),
        ])->assertCreated();

        $sesiLain = SesiAbsensi::factory()->create(['kelas_id' => $kelasLain->id]);

        $this->actingAs($dosen)->putJson("/dosen/sesi-absensi/{$sesiLain->id}", [
            'judul' => 'Bajak',
            'mulai_at' => now()->toDateTimeString(),
            'berakhir_at' => now()->addHour()->toDateTimeString(),
            'status' => 'ditutup',
        ])->assertForbidden();

        $this->actingAs($dosen)->deleteJson("/dosen/sesi-absensi/{$sesiLain->id}")->assertForbidden();
        $this->actingAs($dosen)->postJson("/dosen/sesi-absensi/{$sesiLain->id}/regenerate-token")->assertForbidden();

        $sesiId = $response->json('data.id');
        $this->actingAs($dosen)->patchJson("/dosen/sesi-absensi/{$sesiId}", [
            'judul' => 'Pertemuan 1 Revisi',
            'mulai_at' => now()->subMinute()->toDateTimeString(),
            'berakhir_at' => now()->addHour()->toDateTimeString(),
            'status' => 'ditutup',
        ])->assertOk()->assertJsonPath('data.status', 'ditutup');

        $oldToken = $response->json('token');
        $newToken = $this->actingAs($dosen)
            ->postJson("/dosen/sesi-absensi/{$sesiId}/regenerate-token")
            ->assertOk()
            ->json('token');
        $this->assertNotSame($oldToken, $newToken);
        $this->assertSame(hash('sha256', $newToken), SesiAbsensi::findOrFail($sesiId)->token_hash);

        $this->actingAs($dosen)->deleteJson("/dosen/sesi-absensi/{$sesiId}")->assertOk();
        $this->assertDatabaseMissing('sesi_absensi', ['id' => $sesiId]);
    }

    public function test_mahasiswa_cannot_manage_sesi(): void
    {
        $mahasiswa = Mahasiswa::factory()->create();
        $kelas = $mahasiswa->kelas;

        $this->actingAs($mahasiswa->user)->postJson('/admin/sesi-absensi', [
            'kelas_id' => $kelas->id,
            'judul' => 'Coba',
            'mulai_at' => now()->toDateTimeString(),
            'berakhir_at' => now()->addHour()->toDateTimeString(),
        ])->assertForbidden();

        $this->actingAs($mahasiswa->user)->postJson('/dosen/sesi-absensi', [
            'kelas_id' => $kelas->id,
            'judul' => 'Coba',
            'mulai_at' => now()->toDateTimeString(),
            'berakhir_at' => now()->addHour()->toDateTimeString(),
        ])->assertForbidden();
    }
}
