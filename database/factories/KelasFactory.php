<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class KelasFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'nama' => fake()->word(),
            'jurusan' => fake()->word(),
            'tingkat' => fake()->word(),
            'walikelas_id' => User::factory(),
        ];
    }
}
