<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
         User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'), // เข้ารหัสรหัสผ่าน
        ]);

        // ผู้ใช้ทั่วไป
        User::create([
            'name' => 'Test User',
            'email' => 'user@example.com',
            'password' => Hash::make('123456'),
        ]);

    }
}
