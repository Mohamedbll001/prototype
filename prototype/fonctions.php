<?php

// profil
$profile = [
    'name'     => 'Mohamed Boualoul',
    'username' => '@mohamed',
    'role'     => 'Designer & developer',
    'avatar'   => 'assest/img/IMG_1467.jpeg',
    'badge'    => 'hada PORTFOLIO DYALI :)',
];

//liens sociaux
$socials = [
    ['label' => 'Instagram', 'icon' => 'assest/icons/instagram.png', 'url' => '#'],
    ['label' => 'YouTube',   'icon' => 'assest/icons/youtube.png',   'url' => '#'],
    ['label' => 'Portfolio', 'icon' => 'assest/icons/portfolio.png', 'url' => '#'],
];

//projets
$projects = [
    [
        'title'       => 'Portfolio Website',
        'description' => 'A personal portfolio to showcase my skills and projects.',
        'icon'        => 'assest/icons/portfolio (1).png',
        'link'        => 'landing/landing.html',
    ],
    [
        'title'       => 'Landing Page',
        'description' => 'A responsive landing page built with HTML and CSS.',
        'icon'        => 'assest/icons/architecture-and-city.png',
        'link'        => '',
    ],
    [
        'title'       => 'Login Page',
        'description' => 'A modern login interface with responsive design.',
        'icon'        => 'assest/icons/user.png',
        'link'        => '', // vide = pas encore disponible
    ],
];

// Variables simples
$siteName = 'GOSLINE';
$year     = date('Y');
$nbProjects = count($projects);

// Petite fonction pour sécuriser l'affichage
function e(string $text): string
{
    return htmlspecialchars($text);
}


