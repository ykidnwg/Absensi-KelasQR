<?php

namespace Database\Factories;

use App\Models\Kelas;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class KelasFactory extends Factory
{
    protected $model = Kelas::class;

    public function definition(): array
    {
        return [
            'nama_kelas' => 'TI-' . fake()->unique()->numerify('##'),
            'kode_mata_kuliah' => fake()->bothify('MK-###'),
            'dosen_id' => User::factory()->state(['role' => 'dosen']),
        ];
    }
}
