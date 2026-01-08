<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'], // jika sudah ada, tidak akan duplicate
            [
                'name' => 'Admin',
                'password' => bcrypt('admin123'), // password default
                'role' => 'admin',
            ]
        );
    }
}
