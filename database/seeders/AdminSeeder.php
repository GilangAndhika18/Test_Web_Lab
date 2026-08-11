<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'], // Mencegah duplikasi data jika seeder dijalankan berulang
            [
                'name'     => 'Administrator Lab',
                'password' => Hash::make('password123'), // Ubah password sesuai kebutuhan
                'role'     => 'admin',
                'email_verified_at' => now(),
            ]
        );
    }
}