<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Format;
use App\Models\Widget;
use App\Models\Section;
use App\Models\Setting;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin',
                'email' => 'admin@holomoc.com',
                'email_verified_at' => '2026-01-31 00:00:00',
                'password' => Hash::make('Admin123*'),
                'phone_number' => '',
                'role' => 0,
            ],
            [
                'name' => 'Angga Ferdani',
                'email' => 'angga@ferdani.com',
                'email_verified_at' => '2026-01-31 00:00:00',
                'password' => Hash::make('Angga123*'),
                'phone_number' => '081290573256',
                'role' => 0,
            ],
        ];

        User::insert($users);

        $settings = [
            [
                'email' => 'admin@holomoc.com',
                'phone' => '62816712339',
                'address' => 'Jl. DurenSawit Indah Blok K1/10 Jakarta Timur 13440 Jakarta, Indonesia.',
                'title' => 'Immersive Media Intergrator',
                'subtitle' => 'Integrated immersive experiences by combining visual, audio, interactive technology, and spatial design to transform spaces into engaging and meaningful environments.',
                'description' => 'Holomoc is a creative technology company specializing in immersive media, interactive experiences, and digital visualization. Holomoc Indonesia integrates design, technology, and storytelling to create impactful and engaging spatial experiences for museums, exhibitions, brand activations, education, and entertainment. Leveraging technologies such as projection mapping, interactive displays, AR/VR, real-time engines, and integrated multimedia systems, Holomoc delivers end-to-end solutions—from concept development and content creation to technical implementation and on-site execution.',
                'description_summary' => 'Holomoc is a startup firm established in 2007 in the creative games and technology industry. The company positions itself as an immersive media integrator, delivering integrated system solutions that combine creative content, interactive games & technology, and digital experiences. Holomoc is a startup firm established in 2007 in the creative games and technology industry. The company positions itself as an immersive media integrator, delivering integrated system solutions that combine creative content, interactive games & technology, and digital experiences. Holomoc is a startup firm established in 2007 in the creative games and technology industry. The company positions itself as an immersive media integrator, delivering integrated system solutions that combine creative content, interactive games & technology, and digital experiences.',
                'bank' => 'BCA',
                'account_name' => 'Holomoc',
                'account_number' => '123456789',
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

        $sections = [
            [
                'id' => 1,
                'name' => 'Games & Activation',
                'slug' => Str::slug('Games & Activation'),
            ],
            [
                'id' => 2,
                'name' => 'Interactive Display',
                'slug' => Str::slug('Interactive Display'),
            ],
            [
                'id' => 3,
                'name' => 'Projection',
                'slug' => Str::slug('Projection'),
            ],
            [
                'id' => 4,
                'name' => 'Holographic Display',
                'slug' => Str::slug('Holographic Display'),
            ],
            [
                'id' => 5,
                'name' => 'VR / AR / XR / MR',
                'slug' => Str::slug('VR / AR / XR / MR'),
            ],
        ];

        Section::insert($sections);

        $categories = [
            ['section_id' => 1, 'name' => 'Immersive Games', 'slug' => Str::slug('Immersive Games')],
            ['section_id' => 1, 'name' => 'Brand Activation Games', 'slug' => Str::slug('Brand Activation Games')],
            ['section_id' => 1, 'name' => 'Rented Games', 'slug' => Str::slug('Rented Games')],
            ['section_id' => 1, 'name' => 'Custom Games', 'slug' => Str::slug('Custom Games')],

            ['section_id' => 2, 'name' => '3D Interactive AI Virtual Assistant', 'slug' => Str::slug('3D Interactive AI Virtual Assistant')],
            ['section_id' => 2, 'name' => 'Smart Mirror & Switch Glass', 'slug' => Str::slug('Smart Mirror & Switch Glass')],
            ['section_id' => 2, 'name' => 'Interactive Display Technology', 'slug' => Str::slug('Interactive Display Technology')],
            ['section_id' => 2, 'name' => 'Wayfinding', 'slug' => Str::slug('Wayfinding')],
            ['section_id' => 2, 'name' => 'Digital Signage', 'slug' => Str::slug('Digital Signage')],
            ['section_id' => 2, 'name' => 'Information Display', 'slug' => Str::slug('Information Display')],

            ['section_id' => 3, 'name' => 'Interactive Projection Mapping (Non-Floor)', 'slug' => Str::slug('Interactive Projection Mapping (Non-Floor)')],
            ['section_id' => 3, 'name' => 'Interactive Floor Mapping', 'slug' => Str::slug('Interactive Floor Mapping')],
            ['section_id' => 3, 'name' => 'Dome Projection Mapping', 'slug' => Str::slug('Dome Projection Mapping')],
            ['section_id' => 3, 'name' => 'Immersive Projection Mapping', 'slug' => Str::slug('Immersive Projection Mapping')],

            ['section_id' => 4, 'name' => 'Holographic Communications', 'slug' => Str::slug('Holographic Communications')],
            ['section_id' => 4, 'name' => '3D Holographic Creations', 'slug' => Str::slug('3D Holographic Creations')],
            ['section_id' => 4, 'name' => 'Holobox Showcase', 'slug' => Str::slug('Holobox Showcase')],

            ['section_id' => 5, 'name' => 'For Entertainment Systems', 'slug' => Str::slug('For Entertainment Systems')],
            ['section_id' => 5, 'name' => 'For Event Activations', 'slug' => Str::slug('For Event Activations')],
            ['section_id' => 5, 'name' => 'Interactive 3D Simulation Showcase', 'slug' => Str::slug('Interactive 3D Simulation Showcase')],
            ['section_id' => 5, 'name' => 'VR Experiences (Games & Activation)', 'slug' => Str::slug('VR Experiences (Games & Activation)')],
        ];

        Category::insert($categories);

        $widgets = [
            [
                'name' => 'Widget 1',
            ],
            [
                'name' => 'Widget 2',
            ],
            [
                'name' => 'Widget 3',
            ],
            [
                'name' => 'Widget 4',
            ],
        ];

        Widget::insert($widgets);
    }
}
