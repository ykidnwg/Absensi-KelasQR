<?php

namespace Tests\Feature;

use App\Models\Kelas;
use App\Models\Mahasiswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    public function test_mahasiswa_can_register_and_role_is_forced_to_mahasiswa(): void
    {
        $kelas = Kelas::factory()->create();

        $response = $this->postJson('/register', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'nim' => '2301999',
            'kelas_id' => $kelas->id,
            'password' => 'Secret123!',
            'password_confirmation' => 'Secret123!',
            'role' => 'admin',
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.role', 'mahasiswa')
            ->assertJsonPath('data.nim', '2301999')
            ->assertJsonMissingPath('password');

        $this->assertDatabaseHas('users', ['email' => 'budi@example.com', 'role' => 'mahasiswa']);
        $this->assertDatabaseHas('mahasiswa', ['nim' => '2301999', 'kelas_id' => $kelas->id]);
        $this->assertGuest();
    }

    public function test_register_validation_rejects_duplicates_invalid_kelas_and_mismatched_password(): void
    {
        $kelas = Kelas::factory()->create();
        $existing = Mahasiswa::factory()->create(['nim' => '2301999']);
        $usersBefore = \App\Models\User::count();

        $this->postJson('/register', [
            'name' => 'Duplikat',
            'email' => $existing->user->email,
            'nim' => '2301999',
            'kelas_id' => 99999,
            'password' => 'Secret123!',
            'password_confirmation' => 'Different123!',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['email', 'nim', 'kelas_id', 'password']);

        $this->assertSame($usersBefore, \App\Models\User::count());
        $this->assertDatabaseCount('mahasiswa', 1);
    }
}
