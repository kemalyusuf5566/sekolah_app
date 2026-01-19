<?php

namespace Database\Factories;

use App\Models\Kela;
use Illuminate\Database\Eloquent\Factories\Factory;

class SiswaFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'nis' => fake()->word(),
            'nama' => fake()->word(),
            'jk' => fake()->randomElement(["L","P"]),
            'kelas_id' => Kela::factory(),
            'alamat' => fake()->text(),
            'no_hp' => fake()->word(),
        ];
    }
}
