<?php

namespace Database\Factories;

use App\Models\Siswa;
use Illuminate\Database\Eloquent\Factories\Factory;

class AlumniFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'siswa_id' => Siswa::factory(),
            'tahun_lulus' => fake()->year(),
            'status' => fake()->randomElement(["bekerja","kuliah","wirausaha","belum_bekerja"]),
            'perusahaan' => fake()->word(),
            'jabatan' => fake()->word(),
        ];
    }
}
