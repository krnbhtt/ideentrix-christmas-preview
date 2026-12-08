<?php
declare(strict_types=1);

/**
 * Shared bootstrap for the Ideentrix holiday campaign PHP site.
 * Set $page before including header.php. Valid: home, services, packages,
 * portfolio, about, contact.
 */

$page = $page ?? 'home';
$pageTitles = [
    'home' => 'This Christmas, Build a Website That Shines | Ideentrix',
    'services' => 'Website Services | Ideentrix',
    'packages' => 'Website Packages | Ideentrix',
    'portfolio' => 'Portfolio | Ideentrix',
    'about' => 'About Us | Ideentrix',
    'contact' => 'Contact Us | Ideentrix',
];
$pageDescriptions = [
    'home' => 'Ideentrix helps US small businesses launch a website that looks sharp and loads fast. Request a free preview of the holiday campaign.',
    'services' => 'End-to-end IT and digital work for US small businesses from Ideentrix — web, commerce, AI, cloud, SEO, and security.',
    'packages' => 'Starter, Business, and Growth website packages from Ideentrix, plus add-ons. No prices on this page.',
    'portfolio' => 'Concept layouts for the kinds of sites Ideentrix designs. These are not client projects.',
    'about' => 'Ideas, innovation, and impact — applied to the websites small businesses use every day.',
    'contact' => 'Tell Ideentrix about the business. We read every note and reply with the next step for a free preview.',
];

$pageTitle = $pageTitles[$page] ?? $pageTitles['home'];
$pageDescription = $pageDescriptions[$page] ?? $pageDescriptions['home'];

function nav_current(string $slug, string $page): string
{
    return $slug === $page ? ' aria-current="page"' : '';
}

function href(string $path): string
{
    return htmlspecialchars($path, ENT_QUOTES, 'UTF-8');
}
