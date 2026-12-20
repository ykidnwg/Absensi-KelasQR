<?php

namespace Database\Factories;

use App\Models\Kelas;
use App\Models\SesiAbsensi;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class SesiAbsensiFactory extends Factory
{
    protected $model = SesiAbsensi::class;

    public function definition(): array
    {
        return [
            'kelas_id' => Kelas::factory(),
            'judul' => fake()->sentence(3),
            'mulai_at' => now()->subHour(),
            'berakhir_at' => now()->addHour(),
            'token_hash' => hash('sha256', Str::random(64)),
            'status' => 'aktif',
        ];
    }
}
