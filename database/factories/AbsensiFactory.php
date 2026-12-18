<?php

namespace Database\Factories;

use App\Models\Absensi;
use App\Models\Mahasiswa;
use App\Models\SesiAbsensi;
use Illuminate\Database\Eloquent\Factories\Factory;

class AbsensiFactory extends Factory
{
    protected $model = Absensi::class;

    public function definition(): array
    {
        return [
            'sesi_absensi_id' => SesiAbsensi::factory(),
            'mahasiswa_id' => Mahasiswa::factory(),
            'waktu_absen' => now(),
            'status' => 'hadir',
        ];
    }
}
