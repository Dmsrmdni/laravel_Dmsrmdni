<?php

return [
    'menu' => [
        [
            'menuHeader' => ['name' => 'Dashboard'],
            'menu' => [
                ['name' => 'Home', 'url' => 'dashboard', 'icon' => 'home.svg'],
                ['name' => 'Contact', 'url' => 'dashboard/contact', 'icon' => 'contact.svg'],
            ],
        ],
        [
            'menuHeader' => ['name' => 'Management'],
            'menu' => [
                ['name' => 'Users', 'url' => 'dashboard/users', 'icon' => 'users.svg'],
                ['name' => 'Projects', 'url' => 'dashboard/projects', 'icon' => 'projects.svg'],
            ],
        ],
    ],
];
