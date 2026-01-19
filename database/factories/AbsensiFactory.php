<?php

namespace Database\Factories;

use App\Models\Siswa;
use Illuminate\Database\Eloquent\Factories\Factory;

class AbsensiFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'siswa_id' => Siswa::factory(),
            'tanggal' => fake()->date(),
            'status' => fake()->randomElement(["hadir","izin","sakit","alpha"]),
            'keterangan' => fake()->word(),
        ];
    }
}
