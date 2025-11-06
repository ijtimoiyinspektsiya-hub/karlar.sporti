<?php
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function getLanguage(array $config): string
{
    $lang = $config['default_language'];
    if (!empty($_GET['lang']) && in_array($_GET['lang'], $config['available_languages'], true)) {
        $lang = $_GET['lang'];
        $_SESSION['lang'] = $lang;
    } elseif (!empty($_SESSION['lang']) && in_array($_SESSION['lang'], $config['available_languages'], true)) {
        $lang = $_SESSION['lang'];
    }

    return $lang;
}

function loadTranslations(string $language): array
{
    $file = __DIR__ . '/../lang/' . $language . '.php';
    if (file_exists($file)) {
        return require $file;
    }

    return require __DIR__ . '/../lang/uz.php';
}

function getNews(int $limit = 6): array
{
    global $pdo;

    if (!$pdo) {
        return [];
    }

    $stmt = $pdo->prepare('SELECT id, title, summary, published_at, cover_image FROM news ORDER BY published_at DESC LIMIT :limit');
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function getNewsItem(int $id)
{
    global $pdo;

    if (!$pdo) {
        return null;
    }

    $stmt = $pdo->prepare('SELECT * FROM news WHERE id = :id');
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch();
}

function getEvents(int $limit = 6): array
{
    global $pdo;

    if (!$pdo) {
        return [];
    }

    $stmt = $pdo->prepare('SELECT id, title, event_date, location, description FROM events ORDER BY event_date DESC LIMIT :limit');
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function getUpcomingEvents(): array
{
    global $pdo;

    if (!$pdo) {
        return [];
    }

    $stmt = $pdo->query('SELECT id, title, event_date, location FROM events WHERE event_date >= CURDATE() ORDER BY event_date ASC LIMIT 5');
    return $stmt->fetchAll();
}

function getGalleryItems(string $type = 'photo'): array
{
    global $pdo;

    if (!$pdo) {
        return [];
    }

    $stmt = $pdo->prepare('SELECT id, title, file_path, category FROM gallery WHERE type = :type ORDER BY created_at DESC');
    $stmt->bindValue(':type', $type, PDO::PARAM_STR);
    $stmt->execute();
    return $stmt->fetchAll();
}

function getDocuments(): array
{
    global $pdo;

    if (!$pdo) {
        return [];
    }

    $stmt = $pdo->query('SELECT id, title, description, file_path FROM documents ORDER BY created_at DESC');
    return $stmt->fetchAll();
}

function getAthletes(): array
{
    global $pdo;

    if (!$pdo) {
        return [];
    }

    $stmt = $pdo->query('SELECT id, full_name, sport, achievements, photo FROM athletes ORDER BY full_name');
    return $stmt->fetchAll();
}

function getVideos(): array
{
    global $pdo;

    if (!$pdo) {
        return [];
    }

    $stmt = $pdo->query('SELECT id, title, youtube_id, description FROM videos ORDER BY created_at DESC');
    return $stmt->fetchAll();
}

function isLoggedIn(): bool
{
    return !empty($_SESSION['admin_logged_in']);
}

function requireLogin(): void
{
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

function handleFileUpload(array $file, array $allowedMime, string $targetDir): ?string
{
    if (empty($file['name']) || $file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    if (!class_exists('finfo')) {
        return null;
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($file['tmp_name']);

    if (!in_array($mimeType, $allowedMime, true)) {
        return null;
    }

    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0775, true);
    }

    $filename = uniqid('', true) . '-' . preg_replace('/[^a-zA-Z0-9\.\-_]/', '_', basename($file['name']));
    $destination = rtrim($targetDir, '/') . '/' . $filename;

    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return $filename;
    }

    return null;
}
