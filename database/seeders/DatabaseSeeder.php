<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Format;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin',
                'email' => 'admin@holomoc.com',
                'password' => bcrypt('admiN123*'),
                'role' => 0,
            ],
            [
                'name' => 'Angga',
                'email' => 'angga@ferdani.com',
                'password' => bcrypt('anggA123*'),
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

        $formats = [
            ['extension' => '.obj'],
            ['extension' => '.skp'],
            ['extension' => '.fbx'],
            ['extension' => '.max'],
        ];

        Format::insert($formats);
    }
}
