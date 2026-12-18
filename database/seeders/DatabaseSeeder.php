<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@hadiriin.test'],
            [
                'name' => 'Administrator Hadiriin',
                'password' => 'Admin12345!',
                'role' => 'admin',
            ]
        );

        $dosen = User::firstOrCreate(
            ['email' => 'dosen@hadiriin.test'],
            [
                'name' => 'Dr. Hendra, M.Kom',
                'password' => 'Dosen12345!',
                'role' => 'dosen',
            ]
        );

        $kelasA = Kelas::firstOrCreate(
            ['nama_kelas' => 'TI-3A', 'kode_mata_kuliah' => 'MK-PEMROGRAMAN-01'],
            ['dosen_id' => $dosen->id]
        );
        $kelasB = Kelas::firstOrCreate(
            ['nama_kelas' => 'TI-3B', 'kode_mata_kuliah' => 'MK-BASIS-DATA-01'],
            ['dosen_id' => $dosen->id]
        );

        $mahasiswa = [
            ['nim' => '2301001', 'name' => 'Ahmad Fauzi', 'kelas' => 'TI-3A'],
            ['nim' => '2301002', 'name' => 'Alifia Sandrati', 'kelas' => 'TI-3A'],
            ['nim' => '2301003', 'name' => 'Budi Pratama', 'kelas' => 'TI-3B'],
            ['nim' => '2301004', 'name' => 'Citra Lestari', 'kelas' => 'TI-3A'],
            ['nim' => '2301005', 'name' => 'Dwi Cahyo', 'kelas' => 'TI-3B'],
            ['nim' => '2301006', 'name' => 'Eka Rahmawati', 'kelas' => 'TI-3A'],
            ['nim' => '2301007', 'name' => 'Fajar Nugraha', 'kelas' => 'TI-3B'],
            ['nim' => '2301008', 'name' => 'Gita Gutawa', 'kelas' => 'TI-3A'],
            ['nim' => '2301009', 'name' => 'Hadi Sucipto', 'kelas' => 'TI-3B'],
            ['nim' => '2301010', 'name' => 'Indah Permata', 'kelas' => 'TI-3A'],
        ];

        foreach ($mahasiswa as $data) {
            if (Mahasiswa::where('nim', $data['nim'])->exists()) {
                continue;
            }

            $user = User::firstOrCreate(
                ['email' => Str::slug($data['name']) . '@hadiriin.test'],
                [
                    'name' => $data['name'],
                    'password' => 'Mahasiswa12345!',
                    'role' => 'mahasiswa',
                ]
            );

            Mahasiswa::create([
                'user_id' => $user->id,
                'nim' => $data['nim'],
                'kelas_id' => $data['kelas'] === 'TI-3A' ? $kelasA->id : $kelasB->id,
            ]);
        }

        if (! $kelasA->sesiAbsensi()->where('judul', 'Absensi Pertemuan 1')->exists()) {
            $token = bin2hex(random_bytes(32));
            $kelasA->sesiAbsensi()->create([
                'judul' => 'Absensi Pertemuan 1',
                'mulai_at' => now()->subMinutes(10),
                'berakhir_at' => now()->addHours(2),
                'token_hash' => hash('sha256', $token),
                'status' => 'aktif',
            ]);
            $this->command?->info("Token sesi demo aktif: {$token}");
        }
    }
}
