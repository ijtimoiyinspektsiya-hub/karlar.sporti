<section class="hero">
    <h1><?= e($lang['hero']['title']) ?></h1>
    <p><?= e($lang['hero']['subtitle']) ?></p>
    <a href="index.php?page=competitions&lang=<?= e($language) ?>" class="btn-primary"><?= e($lang['buttons']['view_calendar']) ?></a>
</section>

<section class="container">
    <h2 class="section-title"><?= e($lang['sections']['latest_news']) ?></h2>
    <div class="grid grid-3">
        <?php $news = getNews(3); ?>
        <?php if ($news): ?>
            <?php foreach ($news as $item): ?>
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
        <?php else: ?>
            <p><?= e($lang['misc']['no_data']) ?></p>
        <?php endif; ?>
    </div>
</section>

<section class="container">
    <div class="grid grid-2">
        <div class="card">
            <h2 class="section-title"><?= e($lang['sections']['events_calendar']) ?></h2>
            <?php $events = getUpcomingEvents(); ?>
            <?php if ($events): ?>
                <ul>
                    <?php foreach ($events as $event): ?>
                        <li>
                            <strong><?= e($event['title']) ?></strong><br>
                            <?= e($lang['misc']['event_date']) ?>: <?= e(date('d.m.Y', strtotime($event['event_date']))) ?><br>
                            <?= e($lang['admin']['location']) ?>: <?= e($event['location']) ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p><?= e($lang['misc']['no_data']) ?></p>
            <?php endif; ?>
            <a href="index.php?page=competitions&lang=<?= e($language) ?>" class="btn-primary"><?= e($lang['buttons']['view_calendar']) ?></a>
        </div>
        <div class="card">
            <h2 class="section-title"><?= e($lang['sections']['featured_video']) ?></h2>
            <?php $videos = getVideos(); ?>
            <?php if ($videos): ?>
                <?php $video = $videos[0]; ?>
                <div class="video-wrapper">
                    <iframe src="https://www.youtube.com/embed/<?= e($video['youtube_id']) ?>" title="<?= e($video['title']) ?>" allowfullscreen></iframe>
                </div>
                <p><?= e($video['description']) ?></p>
            <?php else: ?>
                <p><?= e($lang['misc']['no_data']) ?></p>
            <?php endif; ?>
            <a href="index.php?page=videos&lang=<?= e($language) ?>" class="btn-primary"><?= e($lang['buttons']['watch_video']) ?></a>
        </div>
    </div>
</section>
