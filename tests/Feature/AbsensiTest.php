<?php

namespace Tests\Feature;

use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\Mahasiswa;
use App\Models\SesiAbsensi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AbsensiTest extends TestCase
{
    use RefreshDatabase;

    private function buatSesi(Mahasiswa $mahasiswa, array $atribut = []): array
    {
        $token = bin2hex(random_bytes(32));
        $sesi = SesiAbsensi::factory()->create(array_merge([
            'kelas_id' => $mahasiswa->kelas_id,
            'token_hash' => hash('sha256', $token),
        ], $atribut));

        return [$sesi, $token];
    }

    public function test_mahasiswa_can_scan_qr_once(): void
    {
        $mahasiswa = Mahasiswa::factory()->create();
        [$sesi, $token] = $this->buatSesi($mahasiswa);

        $this->actingAs($mahasiswa->user)
            ->postJson('/mahasiswa/scan-qr', ['token' => $token])
            ->assertCreated()
            ->assertJsonPath('data.status', 'hadir')
            ->assertJsonPath('data.sesi_absensi_id', $sesi->id);

        $this->assertDatabaseHas('absensi', [
            'sesi_absensi_id' => $sesi->id,
            'mahasiswa_id' => $mahasiswa->id,
            'status' => 'hadir',
        ]);

        $this->actingAs($mahasiswa->user)
            ->postJson('/mahasiswa/scan-qr', ['token' => $token])
            ->assertStatus(409);
    }

    public function test_scan_rejects_invalid_token_closed_session_and_wrong_kelas(): void
    {
        $mahasiswa = Mahasiswa::factory()->create();
        [$sesi, $token] = $this->buatSesi($mahasiswa);

        $this->actingAs($mahasiswa->user)
            ->postJson('/mahasiswa/scan-qr', ['token' => 'token-salah'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['token']);

        $sesi->update(['status' => 'ditutup']);
        $this->actingAs($mahasiswa->user)
            ->postJson('/mahasiswa/scan-qr', ['token' => $token])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['token']);

        $sesi->update([
            'status' => 'aktif',
            'mulai_at' => now()->subHours(3),
            'berakhir_at' => now()->subHour(),
        ]);
        $this->actingAs($mahasiswa->user)
            ->postJson('/mahasiswa/scan-qr', ['token' => $token])
            ->assertUnprocessable();

        $mahasiswaLain = Mahasiswa::factory()->create();
        [$sesiLain, $tokenLain] = $this->buatSesi($mahasiswaLain);
        $this->actingAs($mahasiswa->user)
            ->postJson('/mahasiswa/scan-qr', ['token' => $tokenLain])
            ->assertForbidden();

        $this->assertDatabaseCount('absensi', 0);
    }

    public function test_mahasiswa_can_scan_signed_qr_payload(): void
    {
        $this->freezeTime();
        $mahasiswa = Mahasiswa::factory()->create();
        [$sesi] = $this->buatSesi($mahasiswa);
        $slot = intdiv(now()->timestamp, 15);
        $signature = hash_hmac('sha256', $sesi->id . ':' . $slot, $sesi->token_hash . config('app.key'));

        $this->actingAs($mahasiswa->user)
            ->postJson('/mahasiswa/scan-qr', ['qr' => $sesi->id . ':' . $slot . ':' . $signature])
            ->assertCreated()
            ->assertJsonPath('data.status', 'hadir');

        $mahasiswaLain = Mahasiswa::factory()->create(['kelas_id' => $mahasiswa->kelas_id]);
        $this->actingAs($mahasiswaLain->user)
            ->postJson('/mahasiswa/scan-qr', ['qr' => $sesi->id . ':' . $slot . ':' . str_repeat('0', 64)])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['qr']);
    }

    public function test_riwayat_only_returns_own_absensi(): void
    {
        $mahasiswa = Mahasiswa::factory()->create();
        $lain = Mahasiswa::factory()->create();
        [$sesi] = $this->buatSesi($mahasiswa);

        Absensi::factory()->create(['sesi_absensi_id' => $sesi->id, 'mahasiswa_id' => $mahasiswa->id, 'status' => 'hadir']);
        Absensi::factory()->create(['sesi_absensi_id' => $sesi->id, 'mahasiswa_id' => $lain->id, 'status' => 'alpa']);

        $this->actingAs($mahasiswa->user)
            ->getJson('/mahasiswa/riwayat-absensi')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.mahasiswa_id', $mahasiswa->id);
    }

    public function test_manual_absensi_crud_and_class_validation(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $mahasiswa = Mahasiswa::factory()->create();
        $mahasiswaLainKelas = Mahasiswa::factory()->create();
        [$sesi] = $this->buatSesi($mahasiswa);

        $this->actingAs($admin)->postJson('/admin/absensi', [
            'sesi_absensi_id' => $sesi->id,
            'mahasiswa_id' => $mahasiswaLainKelas->id,
            'status' => 'izin',
        ])->assertUnprocessable()->assertJsonValidationErrors(['mahasiswa_id']);

        $response = $this->actingAs($admin)->postJson('/admin/absensi', [
            'sesi_absensi_id' => $sesi->id,
            'mahasiswa_id' => $mahasiswa->id,
            'status' => 'izin',
            'keterangan' => 'Sakit demam',
        ])->assertCreated()->assertJsonPath('data.keterangan', 'Sakit demam');

        $absensiId = $response->json('data.id');

        $this->actingAs($admin)->postJson('/admin/absensi', [
            'sesi_absensi_id' => $sesi->id,
            'mahasiswa_id' => $mahasiswa->id,
            'status' => 'hadir',
        ])->assertUnprocessable();

        $this->actingAs($admin)->patchJson("/admin/absensi/{$absensiId}", [
            'status' => 'hadir',
            'keterangan' => 'Diperbaiki',
        ])->assertOk()->assertJsonPath('data.status', 'hadir')->assertJsonPath('data.keterangan', 'Diperbaiki');

        $this->actingAs($admin)->getJson('/admin/absensi?status=hadir')
            ->assertOk()->assertJsonCount(1, 'data');

        $this->actingAs($admin)->deleteJson("/admin/absensi/{$absensiId}")->assertOk();
        $this->assertDatabaseCount('absensi', 0);
    }

    public function test_dosen_cannot_manage_absensi_of_other_kelas(): void
    {
        $dosen = User::factory()->create(['role' => 'dosen']);
        $mahasiswa = Mahasiswa::factory()->create();
        [$sesi] = $this->buatSesi($mahasiswa);
        $absensi = Absensi::factory()->create([
            'sesi_absensi_id' => $sesi->id,
            'mahasiswa_id' => $mahasiswa->id,
        ]);

        $this->actingAs($dosen)->getJson('/dosen/absensi')->assertOk()->assertJsonCount(0, 'data');
        $this->actingAs($dosen)->postJson('/dosen/absensi', [
            'sesi_absensi_id' => $sesi->id,
            'mahasiswa_id' => $mahasiswa->id,
            'status' => 'hadir',
        ])->assertForbidden();
        $this->actingAs($dosen)->patchJson("/dosen/absensi/{$absensi->id}", ['status' => 'alpa'])->assertForbidden();
        $this->actingAs($dosen)->deleteJson("/dosen/absensi/{$absensi->id}")->assertForbidden();
    }

    public function test_dosen_rekap_is_scoped_to_own_kelas_and_filtered(): void
    {
        $dosen = User::factory()->create(['role' => 'dosen']);
        $kelas = Kelas::factory()->create(['dosen_id' => $dosen->id]);
        $mahasiswa = Mahasiswa::factory()->create(['kelas_id' => $kelas->id]);
        $mahasiswa2 = Mahasiswa::factory()->create(['kelas_id' => $kelas->id]);
        $kelasLain = Kelas::factory()->create();
        $mahasiswaLain = Mahasiswa::factory()->create(['kelas_id' => $kelasLain->id]);

        [$sesi] = $this->buatSesi($mahasiswa, ['kelas_id' => $kelas->id]);
        [$sesiLain] = $this->buatSesi($mahasiswaLain, ['kelas_id' => $kelasLain->id]);

        [$sesiKedua] = $this->buatSesi($mahasiswa, ['kelas_id' => $kelas->id]);

        Absensi::factory()->create(['sesi_absensi_id' => $sesi->id, 'mahasiswa_id' => $mahasiswa->id, 'status' => 'hadir']);
        Absensi::factory()->create(['sesi_absensi_id' => $sesiKedua->id, 'mahasiswa_id' => $mahasiswa->id, 'status' => 'hadir']);
        Absensi::factory()->create(['sesi_absensi_id' => $sesi->id, 'mahasiswa_id' => $mahasiswa2->id, 'status' => 'sakit']);
        Absensi::factory()->create(['sesi_absensi_id' => $sesiLain->id, 'mahasiswa_id' => $mahasiswaLain->id, 'status' => 'hadir']);
        Absensi::factory()->create(['sesi_absensi_id' => $sesiLain->id, 'mahasiswa_id' => $mahasiswa->id, 'status' => 'alpa']);

        $response = $this->actingAs($dosen)->getJson('/dosen/rekap-absensi')->assertOk();
        $response->assertJsonCount(2, 'data');
        $data = collect($response->json('data'))->keyBy('mahasiswa_id');

        $this->assertSame(
            ['hadir' => 2, 'izin' => 0, 'sakit' => 0, 'alpa' => 0, 'total' => 2],
            $data[$mahasiswa->id]['rekap']
        );
        $this->assertSame(
            ['hadir' => 0, 'izin' => 0, 'sakit' => 1, 'alpa' => 0, 'total' => 1],
            $data[$mahasiswa2->id]['rekap']
        );

        $this->actingAs($dosen)->getJson("/dosen/rekap-absensi?kelas_id={$kelas->id}")->assertOk()->assertJsonCount(2, 'data');
        $this->actingAs($dosen)->getJson("/dosen/rekap-absensi?kelas_id={$kelasLain->id}")->assertForbidden();
    }
}
