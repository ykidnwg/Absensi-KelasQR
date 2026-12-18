<?php

namespace Tests\Feature;

use App\Models\Absensi;
use App\Models\Mahasiswa;
use App\Models\SesiAbsensi;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DeletionProtectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_mahasiswa_with_absensi_cannot_be_deleted(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $absensi = Absensi::factory()->create();
        $mahasiswa = $absensi->mahasiswa;
        $userId = $mahasiswa->user_id;

        $this->actingAs($admin)
            ->from(route('admin.mahasiswa.index'))
            ->delete(route('admin.mahasiswa.destroy', $mahasiswa))
            ->assertRedirect(route('admin.mahasiswa.index'))
            ->assertSessionHasErrors('mahasiswa');

        $this->assertDatabaseHas('mahasiswa', ['id' => $mahasiswa->id]);
        $this->assertDatabaseHas('users', ['id' => $userId]);
        $this->assertDatabaseHas('absensi', ['id' => $absensi->id]);
    }

    public function test_mahasiswa_without_absensi_can_be_deleted_with_user(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $mahasiswa = Mahasiswa::factory()->create();
        $userId = $mahasiswa->user_id;

        $this->actingAs($admin)
            ->delete(route('admin.mahasiswa.destroy', $mahasiswa))
            ->assertRedirect(route('admin.mahasiswa.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('mahasiswa', ['id' => $mahasiswa->id]);
        $this->assertDatabaseMissing('users', ['id' => $userId]);
    }

    public function test_sesi_with_absensi_cannot_be_deleted(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $absensi = Absensi::factory()->create();
        $sesi = $absensi->sesiAbsensi;

        $this->actingAs($admin)
            ->deleteJson(route('admin.sesi-absensi.destroy', $sesi))
            ->assertStatus(409)
            ->assertJsonPath('message', 'Sesi absensi tidak dapat dihapus karena memiliki riwayat absensi.');

        $this->assertDatabaseHas('sesi_absensi', ['id' => $sesi->id]);
        $this->assertDatabaseHas('absensi', ['id' => $absensi->id]);
    }

    public function test_sesi_without_absensi_can_be_deleted(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $sesi = SesiAbsensi::factory()->create();

        $this->actingAs($admin)
            ->deleteJson(route('admin.sesi-absensi.destroy', $sesi))
            ->assertOk();

        $this->assertDatabaseMissing('sesi_absensi', ['id' => $sesi->id]);
    }

    public function test_absensi_foreign_keys_restrict_deletion(): void
    {
        $absensi = Absensi::factory()->create();

        $foreignKeys = collect(DB::select("PRAGMA foreign_key_list('absensi')"))
            ->keyBy('from');

        foreach (['sesi_absensi_id', 'mahasiswa_id'] as $column) {
            $this->assertArrayHasKey($column, $foreignKeys->all());
            $this->assertContains(strtoupper($foreignKeys[$column]->on_delete), ['RESTRICT', 'NO ACTION']);
        }
    }

    public function test_database_blocks_direct_delete_of_mahasiswa_with_absensi(): void
    {
        $absensi = Absensi::factory()->create();

        try {
            DB::table('mahasiswa')->where('id', $absensi->mahasiswa_id)->delete();
            $this->fail('Foreign key should prevent deleting mahasiswa with absensi.');
        } catch (QueryException) {
            $this->assertDatabaseHas('mahasiswa', ['id' => $absensi->mahasiswa_id]);
            $this->assertDatabaseHas('absensi', ['id' => $absensi->id]);
        }
    }

    public function test_migration_keeps_absensi_data_and_restores_restrict_constraints(): void
    {
        $absensi = Absensi::factory()->create();
        $migration = require database_path('migrations/2026_10_29_000000_restrict_delete_absensi_foreign_keys.php');

        $migration->down();
        $migration->up();

        $this->assertDatabaseHas('absensi', [
            'id' => $absensi->id,
            'sesi_absensi_id' => $absensi->sesi_absensi_id,
            'mahasiswa_id' => $absensi->mahasiswa_id,
        ]);

        $foreignKeys = collect(DB::select("PRAGMA foreign_key_list('absensi')"))->keyBy('from');
        foreach (['sesi_absensi_id', 'mahasiswa_id'] as $column) {
            $this->assertContains(strtoupper($foreignKeys[$column]->on_delete), ['RESTRICT', 'NO ACTION']);
        }
    }
}
