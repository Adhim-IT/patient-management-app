<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Default admin user for testing/demo
        if (!User::where('email', 'admin123@pkuwsb.id')->exists()) {
            User::create([
                'email' => 'admin123@pkuwsb.id',
                'password' => 'Admin123',
                'nama_lengkap' => 'Administrator',
                'avatar' => null,
            ]);
        }
    }
}
