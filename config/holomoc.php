<?php

return [
    'tagline' => 'Immersive AI Integrator',
    'lede' => 'Holomoc integrates immersive media, artificial intelligence, software and hardware to create intelligent experiences, environments and systems.',
    'about' => 'Holomoc is a creative technology company specializing in immersive media, interactive experiences, and digital visualization. Holomoc Indonesia integrates design, technology, and storytelling to create impactful and engaging spatial experiences for museums, exhibitions, brand activations, education, and entertainment. Leveraging technologies such as projection mapping, interactive displays, AR/VR, real-time engines, and integrated multimedia systems, Holomoc delivers end-to-end solutions, from concept development and content creation to technical implementation and on-site execution.',
    'founded' => 2007,

    // The cards under the hero: one per catalog section shown in the sidebar.
    'pillars' => [
        ['key' => 'ai', 'title' => 'AI Solutions', 'text' => 'AI agents and AI built into the systems and spaces you already run.', 'icon' => 'chat', 'href' => 'ai-solutions'],
        ['key' => 'projection', 'title' => 'Projection Mapping', 'text' => 'Facades, domes, floors and sets turned into living canvases.', 'icon' => 'projector', 'href' => 'projection-mapping'],
        ['key' => 'display', 'title' => 'Display & Content', 'text' => 'Interactive kiosks, command centres and 3D visuals that people actually use.', 'icon' => 'monitor', 'href' => 'display-content'],
    ],

    'stats' => [
        ['value' => '19', 'suffix' => ' yrs', 'label' => 'Building immersive media since 2007'],
        ['value' => '29', 'suffix' => '+', 'label' => 'Brands & institutions served'],
        ['value' => '9', 'suffix' => '', 'label' => 'Capabilities, one integrator'],
        ['value' => '1', 'suffix' => ' team', 'label' => 'Concept to execution on site'],
    ],

    // What Holomoc offers: one entry per line of the catalog menu.
    'services' => [
        ['icon' => 'chat', 'title' => 'AI Agents', 'text' => 'AI assistants for admin, finance, legal, digital marketing and customer service work.'],
        ['icon' => 'cpu', 'title' => 'AI Integration', 'text' => 'AI built into the places you already run, such as health assistants and smart home systems.'],
        ['icon' => 'projector', 'title' => 'Projection Mapping (Object & Stage)', 'text' => 'Projection mapped onto objects and stages, turning them into moving visual surfaces.'],
        ['icon' => 'layers', 'title' => 'Immersive Projection Mapping', 'text' => 'Domes and rooms wrapped in synchronized visuals that surround the audience.'],
        ['icon' => 'touch', 'title' => 'Interactive Projection Mapping', 'text' => 'Floor and wall projections that respond to the movement of visitors.'],
        ['icon' => 'rocket', 'title' => 'DJ Performance Visuals', 'text' => 'Live visuals that move with the music during DJ performances and stage shows.'],
        ['icon' => 'touch', 'title' => 'Interactive Kiosk', 'text' => 'Kiosks, touch displays, LED displays and digital signage for information and directories.'],
        ['icon' => 'monitor', 'title' => 'Command Centre', 'text' => 'Display and system integration for command centers and control rooms.'],
        ['icon' => 'cube', 'title' => '3D Viz', 'text' => '3D configurators, 3D models and 3D animation that show a product from every angle.'],
    ],

    'process' => [
        ['title' => 'Discover', 'text' => 'Brief, goals, users and data. We map what the experience or system must do.', 'image' => '/revamp/portfolio/exhibition.jpg'],
        ['title' => 'Design', 'text' => 'Concept, storyboard, interface and technical blueprint.', 'image' => '/revamp/portfolio/stage-mapping.jpg'],
        ['title' => 'Develop', 'text' => 'Content, software and AI models built and tested step by step.', 'image' => '/revamp/portfolio/driving-simulator.jpg'],
        ['title' => 'Integrate', 'text' => 'Software, AI, hardware and existing systems joined into one working whole.', 'image' => '/revamp/portfolio/interactive-room.jpg'],
        ['title' => 'Deploy', 'text' => 'Installation, calibration and testing on site, then go live.', 'image' => '/revamp/portfolio/planetarium-dome.jpg'],
        ['title' => 'Support', 'text' => 'Monitoring, training, updates and ongoing help after launch.', 'image' => '/revamp/portfolio/wayfinding.jpg'],
    ],

    'clients' => [
        ['logo-01', 'Toyota'], ['logo-02', 'Daihatsu'], ['logo-03', 'Telkomsel'], ['logo-04', 'ASUS'], ['logo-05', 'BNI'],
        ['logo-06', 'Ancol'], ['logo-07', 'Dunhill'], ['logo-08', 'Museum Geologi'], ['logo-09', 'Revlon Professional'], ['logo-10', 'ANRI'],
        ['logo-11', 'Motorola'], ['logo-12', 'Tata'], ['logo-13', 'Mitratel'], ['logo-14', 'Samsung'], ['logo-15', 'BTN'],
        ['logo-16', 'Sky World'], ['logo-17', 'BPMIGAS'], ['logo-18', 'Museum Sejarah Jakarta'], ['logo-19', 'BPJS Ketenagakerjaan'], ['logo-20', 'Daikin'],
        ['logo-21', 'Bridgestone'], ['logo-22', 'Garuda Indonesia'], ['logo-23', 'XL'], ['logo-24', 'Hypermart'], ['logo-25', 'BRI'],
        ['logo-26', 'Jakarta Aquarium Safari'], ['logo-27', 'Peruri'], ['logo-28', 'LMAN'], ['logo-29', 'The Glassavvy'],
    ],

    // Journey: "find your solution" on the home page
    'goals' => [
        'attract' => 'Attract a crowd',
        'inform' => 'Inform & guide visitors',
        'sell' => 'Sell & convert',
        'operate' => 'Run smarter operations',
    ],
    'venues' => [
        'mall' => 'Mall / Retail',
        'event' => 'Event / Exhibition',
        'museum' => 'Museum / Public space',
        'office' => 'Office / Corporate',
    ],

    // One short hook line under each section banner, picked by the kind of section (see Scene3d::sectionKind).
    'hooks' => [
        'ai' => 'Intelligent agents that work alongside your team.',
        'projection' => 'Turn any surface into a canvas.',
        'display' => 'Screens that people stop for.',
        'interactive' => 'Experiences that respond to every move.',
        'holo' => 'Light that appears to float in the room.',
        'vr' => 'Step inside and stay a while.',
        'games' => 'Play that brings the crowd to your booth.',
        'other' => 'Made around your space and your story.',
    ],

    // One English source. Every other language is translated automatically in the visitor's browser,
    // so the admin only ever edits English. Set HOLOMOC_AUTO_TRANSLATE=false to bring back the old per language editing.
    'auto_translate' => env('HOLOMOC_AUTO_TRANSLATE', true),
    'languages' => [
        ['code' => 'en', 'short' => 'EN', 'name' => 'English', 'flag' => 'gb.svg'],
        ['code' => 'id', 'short' => 'ID', 'name' => 'Bahasa Indonesia', 'flag' => 'id.svg'],
        ['code' => 'zh-CN', 'short' => 'ZH', 'name' => '中文', 'flag' => 'cn.svg'],
        ['code' => 'ja', 'short' => 'JA', 'name' => '日本語', 'flag' => 'jp.svg'],
        ['code' => 'ko', 'short' => 'KO', 'name' => '한국어', 'flag' => 'kr.svg'],
        ['code' => 'ar', 'short' => 'AR', 'name' => 'العربية', 'flag' => 'sa.png'],
        ['code' => 'fr', 'short' => 'FR', 'name' => 'Français', 'flag' => 'fr.svg'],
        ['code' => 'de', 'short' => 'DE', 'name' => 'Deutsch', 'flag' => 'de.svg'],
        ['code' => 'es', 'short' => 'ES', 'name' => 'Español', 'flag' => 'es.svg'],
        ['code' => 'ru', 'short' => 'RU', 'name' => 'Русский', 'flag' => 'ru.svg'],
    ],
];
