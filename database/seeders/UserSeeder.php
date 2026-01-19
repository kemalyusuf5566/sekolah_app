<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@sekolah.id',
            'password' => Hash::make('admin123'),
            'role' => 'admin'
        ]);

        User::create([
            'name' => 'Guru',
            'email' => 'guru@sekolah.id',
            'password' => Hash::make('guru123'),
            'role' => 'guru'
        ]);

        User::create([
            'name' => 'BK',
            'email' => 'bk@sekolah.id',
            'password' => Hash::make('bk123'),
            'role' => 'bk'
        ]);

        User::create([
            'name' => 'Hubin',
            'email' => 'hubin@sekolah.id',
            'password' => Hash::make('hubin123'),
            'role' => 'hubin'
        ]);

        User::create([
            'name' => 'BKK',
            'email' => 'bkk@sekolah.id',
            'password' => Hash::make('bkk123'),
            'role' => 'bkk'
        ]);
    }
        
}
