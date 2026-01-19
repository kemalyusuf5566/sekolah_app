<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PerusahaanFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'nama' => fake()->word(),
            'alamat' => fake()->text(),
            'kontak' => fake()->word(),
            'bidang' => fake()->word(),
        ];
    }
}
