<?php
$newsId = isset($_GET['id']) ? (int)$_GET['id'] : null;
?>
<section class="container">
    <h2 class="section-title"><?= e($lang['nav']['news']) ?></h2>
    <?php if ($newsId): ?>
        <?php $item = getNewsItem($newsId); ?>
        <?php if ($item): ?>
            <article class="card">
                <h1><?= e($item['title']) ?></h1>
                <div class="news-meta">
                    <?= e($lang['misc']['published_on']) ?>: <?= e(date('d.m.Y', strtotime($item['published_at']))) ?>
                </div>
                <?php if (!empty($item['cover_image'])): ?>
                    <img src="uploads/gallery/<?= e($item['cover_image']) ?>" alt="<?= e($item['title']) ?>">
                <?php endif; ?>
                <div><?= nl2br(e($item['content'])) ?></div>
            </article>
        <?php else: ?>
            <p><?= e($lang['misc']['no_data']) ?></p>
        <?php endif; ?>
    <?php else: ?>
        <?php $newsList = getNews(20); ?>
        <?php if ($newsList): ?>
            <div class="grid grid-3">
                <?php foreach ($newsList as $item): ?>
                    <article class="card news-item">
                        <?php if (!empty($item['cover_image'])): ?>
                            <img src="uploads/gallery/<?= e($item['cover_image']) ?>" alt="<?= e($item['title']) ?>">
                        <?php endif; ?>
                        <h3><?= e($item['title']) ?></h3>
                        <div class="news-meta">
                            <?= e($lang['misc']['published_on']) ?>: <?= e(date('d.m.Y', strtotime($item['published_at']))) ?>
                        </div>
                        <p><?= e($item['summary']) ?></p>
                        <a href="index.php?page=news&lang=<?= e($language) ?>&id=<?= (int)$item['id'] ?>" class="btn-primary"><?= e($lang['buttons']['read_more']) ?></a>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p><?= e($lang['misc']['no_data']) ?></p>
        <?php endif; ?>
    <?php endif; ?>
</section>
