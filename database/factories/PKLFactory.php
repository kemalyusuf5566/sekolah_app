<?php

namespace Database\Factories;

use App\Models\Perusahaan;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PKLFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'siswa_id' => Siswa::factory(),
            'perusahaan_id' => Perusahaan::factory(),
            'tgl_mulai' => fake()->date(),
            'tgl_selesai' => fake()->date(),
            'pembimbing_id' => User::factory(),
        ];
    }
}
