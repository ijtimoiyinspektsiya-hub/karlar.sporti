<?php
require __DIR__ . '/includes/init.php';

$page = $_GET['page'] ?? 'home';
$allowedPages = [
    'home',
    'federation',
    'news',
    'competitions',
    'gallery',
    'documents',
    'contacts',
    'athletes',
    'videos'
];

if (!in_array($page, $allowedPages, true)) {
    $page = '404';
}

include __DIR__ . '/templates/header.php';

$pageFile = __DIR__ . '/pages/' . $page . '.php';
if (file_exists($pageFile)) {
    include $pageFile;
} else {
    include __DIR__ . '/pages/404.php';
}

include __DIR__ . '/templates/footer.php';
