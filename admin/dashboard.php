<?php
require __DIR__ . '/../includes/init.php';
requireLogin();

$message = null;
$messageType = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$pdo) {
        $message = 'Database connection is not configured.';
        $messageType = 'error';
    } else {
        $action = $_POST['form_action'] ?? '';
        try {
            switch ($action) {
                case 'news':
                    $title = trim($_POST['title'] ?? '');
                    $summary = trim($_POST['summary'] ?? '');
                    $content = trim($_POST['content'] ?? '');
                    $publishedAt = $_POST['published_at'] ?? date('Y-m-d');
                    $coverImage = handleFileUpload($_FILES['cover_image'] ?? [], ['image/jpeg', 'image/png', 'image/webp'], __DIR__ . '/../uploads/gallery');

                    $stmt = $pdo->prepare('INSERT INTO news (title, summary, content, published_at, cover_image) VALUES (:title, :summary, :content, :published_at, :cover_image)');
                    $stmt->execute([
                        ':title' => $title,
                        ':summary' => $summary,
                        ':content' => $content,
                        ':published_at' => $publishedAt,
                        ':cover_image' => $coverImage
                    ]);
                    break;
                case 'event':
                    $title = trim($_POST['title'] ?? '');
                    $eventDate = $_POST['event_date'] ?? date('Y-m-d');
                    $location = trim($_POST['location'] ?? '');
                    $description = trim($_POST['description'] ?? '');
                    $stmt = $pdo->prepare('INSERT INTO events (title, event_date, location, description) VALUES (:title, :event_date, :location, :description)');
                    $stmt->execute([
                        ':title' => $title,
                        ':event_date' => $eventDate,
                        ':location' => $location,
                        ':description' => $description
                    ]);
                    break;
                case 'document':
                    $title = trim($_POST['title'] ?? '');
                    $description = trim($_POST['description'] ?? '');
                    $file = handleFileUpload($_FILES['file'] ?? [], ['application/pdf'], __DIR__ . '/../uploads/documents');
                    if (!$file) {
                        throw new RuntimeException('Invalid document file.');
                    }
                    $stmt = $pdo->prepare('INSERT INTO documents (title, description, file_path) VALUES (:title, :description, :file_path)');
                    $stmt->execute([
                        ':title' => $title,
                        ':description' => $description,
                        ':file_path' => $file
                    ]);
                    break;
                case 'gallery':
                    $title = trim($_POST['title'] ?? '');
                    $category = trim($_POST['category'] ?? 'General');
                    $type = $_POST['type'] ?? 'photo';
                    $allowedMime = $type === 'photo'
                        ? ['image/jpeg', 'image/png', 'image/webp']
                        : ['video/mp4'];
                    $targetDir = $type === 'photo'
                        ? __DIR__ . '/../uploads/gallery'
                        : __DIR__ . '/../uploads/videos';
                    $file = handleFileUpload($_FILES['file'] ?? [], $allowedMime, $targetDir);
                    if (!$file) {
                        throw new RuntimeException('Invalid media file.');
                    }
                    $stmt = $pdo->prepare('INSERT INTO gallery (title, category, type, file_path) VALUES (:title, :category, :type, :file_path)');
                    $stmt->execute([
                        ':title' => $title,
                        ':category' => $category,
                        ':type' => $type,
                        ':file_path' => $file
                    ]);
                    break;
                case 'video':
                    $title = trim($_POST['title'] ?? '');
                    $youtubeId = trim($_POST['youtube_id'] ?? '');
                    $description = trim($_POST['description'] ?? '');
                    $stmt = $pdo->prepare('INSERT INTO videos (title, youtube_id, description) VALUES (:title, :youtube_id, :description)');
                    $stmt->execute([
                        ':title' => $title,
                        ':youtube_id' => $youtubeId,
                        ':description' => $description
                    ]);
                    break;
                default:
                    throw new RuntimeException('Unknown action.');
            }
            $message = $lang['admin']['success'];
        } catch (Throwable $exception) {
            $message = $lang['admin']['error'] . ': ' . $exception->getMessage();
            $messageType = 'error';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="<?= e($language) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($lang['admin']['dashboard']) ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="container">
    <header style="display:flex; justify-content:space-between; align-items:center; margin-top:2rem;">
        <h1><?= e($lang['admin']['dashboard']) ?></h1>
        <a href="logout.php" class="btn-primary" style="background:var(--accent); color:#fff; padding:0.5rem 1rem; border-radius:999px;">
            <?= e($lang['admin']['logout']) ?>
        </a>
    </header>

    <?php if ($message): ?>
        <div class="alert alert-<?= $messageType === 'success' ? 'success' : 'error' ?>"><?= e($message) ?></div>
    <?php endif; ?>

    <section class="grid grid-2">
        <article class="card">
            <h2><?= e($lang['admin']['add_news']) ?></h2>
            <form method="post" enctype="multipart/form-data">
                <input type="hidden" name="form_action" value="news">
                <div class="form-group">
                    <label><?= e($lang['admin']['title']) ?></label>
                    <input type="text" name="title" required>
                </div>
                <div class="form-group">
                    <label><?= e($lang['admin']['summary']) ?></label>
                    <textarea name="summary" required></textarea>
                </div>
                <div class="form-group">
                    <label><?= e($lang['admin']['content']) ?></label>
                    <textarea name="content" required></textarea>
                </div>
                <div class="form-group">
                    <label><?= e($lang['misc']['published_on']) ?></label>
                    <input type="date" name="published_at" value="<?= date('Y-m-d') ?>">
                </div>
                <div class="form-group">
                    <label>Cover</label>
                    <input type="file" name="cover_image" accept="image/*">
                </div>
                <button class="btn-submit" type="submit"><?= e($lang['admin']['save']) ?></button>
            </form>
        </article>

        <article class="card">
            <h2><?= e($lang['admin']['add_event']) ?></h2>
            <form method="post">
                <input type="hidden" name="form_action" value="event">
                <div class="form-group">
                    <label><?= e($lang['admin']['title']) ?></label>
                    <input type="text" name="title" required>
                </div>
                <div class="form-group">
                    <label><?= e($lang['misc']['event_date']) ?></label>
                    <input type="date" name="event_date" value="<?= date('Y-m-d') ?>">
                </div>
                <div class="form-group">
                    <label><?= e($lang['admin']['location']) ?></label>
                    <input type="text" name="location" required>
                </div>
                <div class="form-group">
                    <label><?= e($lang['admin']['description']) ?></label>
                    <textarea name="description" required></textarea>
                </div>
                <button class="btn-submit" type="submit"><?= e($lang['admin']['save']) ?></button>
            </form>
        </article>
    </section>

    <section class="grid grid-2">
        <article class="card">
            <h2><?= e($lang['admin']['add_document']) ?></h2>
            <form method="post" enctype="multipart/form-data">
                <input type="hidden" name="form_action" value="document">
                <div class="form-group">
                    <label><?= e($lang['admin']['title']) ?></label>
                    <input type="text" name="title" required>
                </div>
                <div class="form-group">
                    <label><?= e($lang['admin']['description']) ?></label>
                    <textarea name="description" required></textarea>
                </div>
                <div class="form-group">
                    <label><?= e($lang['admin']['file']) ?> (PDF)</label>
                    <input type="file" name="file" accept="application/pdf" required>
                </div>
                <button class="btn-submit" type="submit"><?= e($lang['admin']['save']) ?></button>
            </form>
        </article>

        <article class="card">
            <h2><?= e($lang['admin']['add_gallery']) ?></h2>
            <form method="post" enctype="multipart/form-data">
                <input type="hidden" name="form_action" value="gallery">
                <div class="form-group">
                    <label><?= e($lang['admin']['title']) ?></label>
                    <input type="text" name="title" required>
                </div>
                <div class="form-group">
                    <label><?= e($lang['admin']['category']) ?></label>
                    <input type="text" name="category" required>
                </div>
                <div class="form-group">
                    <label><?= e($lang['admin']['type']) ?></label>
                    <select name="type">
                        <option value="photo">Photo</option>
                        <option value="video">Video</option>
                    </select>
                </div>
                <div class="form-group">
                    <label><?= e($lang['admin']['file']) ?></label>
                    <input type="file" name="file" accept="image/*,video/mp4" required>
                </div>
                <button class="btn-submit" type="submit"><?= e($lang['admin']['save']) ?></button>
            </form>
        </article>
    </section>

    <section>
        <article class="card">
            <h2><?= e($lang['admin']['add_video']) ?></h2>
            <form method="post">
                <input type="hidden" name="form_action" value="video">
                <div class="form-group">
                    <label><?= e($lang['admin']['title']) ?></label>
                    <input type="text" name="title" required>
                </div>
                <div class="form-group">
                    <label><?= e($lang['admin']['youtube_id']) ?></label>
                    <input type="text" name="youtube_id" required>
                </div>
                <div class="form-group">
                    <label><?= e($lang['admin']['description']) ?></label>
                    <textarea name="description" required></textarea>
                </div>
                <button class="btn-submit" type="submit"><?= e($lang['admin']['save']) ?></button>
            </form>
        </article>
    </section>
</div>
</body>
</html>
