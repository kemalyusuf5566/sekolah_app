<?php

namespace Database\Factories;

use App\Models\Siswa;
use Illuminate\Database\Eloquent\Factories\Factory;

class PelanggaranFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'siswa_id' => Siswa::factory(),
            'tanggal' => fake()->date(),
            'jenis' => fake()->word(),
            'poin' => fake()->numberBetween(-10000, 10000),
            'keterangan' => fake()->text(),
        ];
    }
}
