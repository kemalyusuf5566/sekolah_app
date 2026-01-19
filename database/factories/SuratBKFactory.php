<?php

namespace Database\Factories;

use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class SuratBKFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'siswa_id' => Siswa::factory(),
            'tanggal' => fake()->date(),
            'perihal' => fake()->word(),
            'isi' => fake()->text(),
            'bk_id' => User::factory(),
        ];
    }
}
