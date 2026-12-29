<?php

$profile = $profile ?? [];

$isAdmin = $isAdmin ?? false;

require __DIR__ . '/../components/editor.php';

$escape = static function ($value): string {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};

$name = $profile['full_name'] ?? 'Muhammad Nur Alam';
$brand = $profile['brand_name'] ?? 'NOOR';
$headline = $profile['headline'] ?? 'Aspiring Software & AI Engineer';
$shortBio = $profile['short_bio'] ?? 'Software Development & Digital Solutions.';
$about = $profile['about'] ?? '';
$location = $profile['location'] ?? 'Yogyakarta';
$photo = $profile['photo_path'] ?? 'assets/img/profile.jpeg';
$availability = $profile['availability'] ?? 'Open to opportunities';
$photoUrl = '/' . ltrim($photo, '/');
$skillGroups = [
    'backend' => [
        'title' => 'Backend Development',
        'description' => 'Application logic, server-side development, and database operations.',
        'icon' => '⌘',
    ],
    'frontend' => [
        'title' => 'Frontend Development',
        'description' => 'Responsive interfaces and modern web presentation.',
        'icon' => '◇',
    ],
    'tools' => [
        'title' => 'Tools & Environment',
        'description' => 'Development environment, version control, and operating systems.',
        'icon' => '⚙',
    ],
];

$groupedSkills = [];

foreach ($skills as $skill) {
    $groupedSkills[$skill['category']][] = $skill;
}

$socialByPlatform = [];

foreach (($socialLinks ?? []) as $social) {
    $socialByPlatform[strtolower($social['platform'])] = $social;
}

$formatDate = static function ($date): string {
    if (empty($date)) {
        return 'Date not specified';
    }

    return date('M Y', strtotime($date));
};



$sections = [
    'navbar',
    'header',
    'hero',
    'about',
    'skills',
    'projects',
    'experience',
    'achievements',
    'contact',
    'footer',
];

foreach ($sections as $section) {
    $sectionPath = __DIR__ . '/sections/' . $section . '.php';

    if (is_file($sectionPath)) {
        require $sectionPath;
    }
}
?>

<?php
require __DIR__ . '/../components/editor-modal.php';
require __DIR__ . '/../components/hero-stat-modal.php'; 
require __DIR__ . '/../components/hero-headline-modal.php'; 
require __DIR__ . '/../components/current-focus-modal.php';
?>

<?php if (!empty($isAdmin)): ?>
    <script src="/assets/js/visual-editor.js" defer></script>
    <script src="/assets/js/hero-stat-editor.js" defer></script>
    <script src="/assets/js/hero-headline-editor.js" defer></script>
    <script src="/assets/js/current-focus-editor.js" defer></script>
<?php endif; ?>
