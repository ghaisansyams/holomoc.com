<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin',
                'email' => 'admin@holomoc.com',
                'password' => bcrypt('Admin123*'),
                'role' => 0,
                'status' => 1,
            ],
        ];

        User::insert($users);
    }
}
