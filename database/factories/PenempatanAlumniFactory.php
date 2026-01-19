<?php

namespace Database\Factories;

use App\Models\Alumnus;
use App\Models\Perusahaan;
use Illuminate\Database\Eloquent\Factories\Factory;

class PenempatanAlumniFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'alumni_id' => Alumnus::factory(),
            'perusahaan_id' => Perusahaan::factory(),
            'posisi' => fake()->word(),
            'tanggal_mulai' => fake()->date(),
        ];
    }
}
