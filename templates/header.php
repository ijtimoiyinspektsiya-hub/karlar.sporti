<?php
/** @var array $config */
/** @var array $lang */
/** @var string $language */
$availableLanguages = $config['available_languages'];
$currentPage = $_GET['page'] ?? 'home';
?>
<!DOCTYPE html>
<html lang="<?= e($language) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($config['site_name']) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header>
    <div class="topbar">
        <div class="logo">
            <button class="mobile-toggle" aria-label="Toggle navigation">☰</button>
            <img src="assets/img/logo.svg" alt="<?= e($config['site_name']) ?>" width="60" height="60">
            <div>
                <strong><?= e($config['site_name']) ?></strong><br>
                <small>Uzbekistan Deaf Sports Federation</small>
            </div>
        </div>
        <nav>
            <a href="index.php?page=home&lang=<?= e($language) ?>" class="<?= $currentPage === 'home' ? 'active' : '' ?>"><?= e($lang['nav']['home']) ?></a>
            <a href="index.php?page=federation&lang=<?= e($language) ?>" class="<?= $currentPage === 'federation' ? 'active' : '' ?>"><?= e($lang['nav']['federation']) ?></a>
            <a href="index.php?page=news&lang=<?= e($language) ?>" class="<?= $currentPage === 'news' ? 'active' : '' ?>"><?= e($lang['nav']['news']) ?></a>
            <a href="index.php?page=competitions&lang=<?= e($language) ?>" class="<?= $currentPage === 'competitions' ? 'active' : '' ?>"><?= e($lang['nav']['competitions']) ?></a>
            <a href="index.php?page=gallery&lang=<?= e($language) ?>" class="<?= $currentPage === 'gallery' ? 'active' : '' ?>"><?= e($lang['nav']['gallery']) ?></a>
            <a href="index.php?page=documents&lang=<?= e($language) ?>" class="<?= $currentPage === 'documents' ? 'active' : '' ?>"><?= e($lang['nav']['documents']) ?></a>
            <a href="index.php?page=athletes&lang=<?= e($language) ?>" class="<?= $currentPage === 'athletes' ? 'active' : '' ?>"><?= e($lang['nav']['athletes']) ?></a>
            <a href="index.php?page=videos&lang=<?= e($language) ?>" class="<?= $currentPage === 'videos' ? 'active' : '' ?>"><?= e($lang['nav']['videos']) ?></a>
            <a href="index.php?page=contacts&lang=<?= e($language) ?>" class="<?= $currentPage === 'contacts' ? 'active' : '' ?>"><?= e($lang['nav']['contacts']) ?></a>
        </nav>
        <div class="lang-switcher">
            <?php foreach ($availableLanguages as $code): ?>
                <?php
                $params = $_GET;
                $params['lang'] = $code;
                if (empty($params['page'])) {
                    $params['page'] = 'home';
                }
                $queryString = http_build_query($params);
                ?>
                <a href="index.php?<?= e($queryString) ?>" class="<?= $language === $code ? 'active' : '' ?>"><?= strtoupper($code) ?></a>
            <?php endforeach; ?>
            <a href="admin/login.php" class="btn-primary" style="font-size:0.85rem; padding:0.35rem 0.75rem; margin-left:0.5rem; background:var(--accent); color:#fff; border-radius:999px;">
                <?= e($lang['nav']['admin']) ?>
            </a>
        </div>
    </div>
</header>
<main class="main-content">
