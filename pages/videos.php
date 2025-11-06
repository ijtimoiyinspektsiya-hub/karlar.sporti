<section class="container">
    <h2 class="section-title"><?= e($lang['nav']['videos']) ?></h2>
    <?php $videos = getVideos(); ?>
    <?php if ($videos): ?>
        <div class="grid grid-3">
            <?php foreach ($videos as $video): ?>
                <article class="card">
                    <h3><?= e($video['title']) ?></h3>
                    <div class="video-wrapper">
                        <iframe src="https://www.youtube.com/embed/<?= e($video['youtube_id']) ?>" title="<?= e($video['title']) ?>" allowfullscreen></iframe>
                    </div>
                    <p><?= e($video['description']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p><?= e($lang['misc']['no_data']) ?></p>
    <?php endif; ?>
</section>
