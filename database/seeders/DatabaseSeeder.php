<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin',
                'email' => 'admin@holomoc.com',
                'password' => bcrypt('Admin123*'),
                'role' => 0,
            ],
        ];

        User::insert($users);

        $settings = [
            [
                'email' => 'admin@holomoc.com',
                'phone' => '62816712339',
                'address' => 'Jl. DurenSawit Indah Blok K1/10 Jakarta Timur 13440 Jakarta, Indonesia.',
            ],
        ];

        Setting::insert($settings);
    }
}
