<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Data user spesifik sesuai permintaan
        $user = [
            'username' => 'aryandafimaulana',
            'password' => Hash::make('password123'), // Password di-hash
            'role' => 'HSE',
            'nama_depan' => 'Aryan Dafi',
            'nama_belakang' => 'Maulana',
            'email' => 'aryandafimaulana89@gmail.com',
            'created_at' => now(),
            'updated_at' => now(),
        ];

        // Insert data ke dalam tabel users
        DB::table('users')->insert($user);
    }
}