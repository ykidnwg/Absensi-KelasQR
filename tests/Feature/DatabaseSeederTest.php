<?php

namespace Tests\Feature;

use App\Models\Kelas;
use App\Models\Mahasiswa;
use App\Models\SesiAbsensi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_new_backend_data_idempotently(): void
    {
        $this->seed();
        $this->seed();

        $this->assertDatabaseHas('users', ['email' => 'admin@hadiriin.test', 'role' => 'admin']);
        $this->assertDatabaseHas('users', ['email' => 'dosen@hadiriin.test', 'role' => 'dosen']);
        $this->assertSame(2, Kelas::count());
        $this->assertSame(10, Mahasiswa::count());
        $this->assertSame(1, SesiAbsensi::count());
        $this->assertSame(1, User::where('role', 'admin')->count());
    }
}
