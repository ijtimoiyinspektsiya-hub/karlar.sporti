<section class="container">
    <h2 class="section-title"><?= e($lang['nav']['gallery']) ?></h2>
    <?php $photos = getGalleryItems('photo'); ?>
    <?php if ($photos): ?>
        <div class="gallery-grid">
            <?php foreach ($photos as $photo): ?>
                <a href="uploads/gallery/<?= e($photo['file_path']) ?>" data-lightbox>
                    <img src="uploads/gallery/<?= e($photo['file_path']) ?>" alt="<?= e($photo['title']) ?>">
                </a>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p><?= e($lang['misc']['no_data']) ?></p>
    <?php endif; ?>
</section>

<section class="container">
    <h2 class="section-title"><?= e($lang['sections']['videos']) ?></h2>
    <?php $videos = getGalleryItems('video'); ?>
    <?php if ($videos): ?>
        <div class="grid grid-3">
            <?php foreach ($videos as $video): ?>
                <article class="card">
                    <h3><?= e($video['title']) ?></h3>
                    <div class="video-wrapper">
                        <video controls>
                            <source src="uploads/videos/<?= e($video['file_path']) ?>" type="video/mp4">
                        </video>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p><?= e($lang['misc']['no_data']) ?></p>
    <?php endif; ?>
</section>
