<?php

namespace Database\Factories;

use App\Models\Perusahaan;
use Illuminate\Database\Eloquent\Factories\Factory;

class LowonganFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'perusahaan_id' => Perusahaan::factory(),
            'posisi' => fake()->word(),
            'deskripsi' => fake()->text(),
            'kuota' => fake()->numberBetween(-10000, 10000),
            'tgl_tutup' => fake()->date(),
        ];
    }
}
