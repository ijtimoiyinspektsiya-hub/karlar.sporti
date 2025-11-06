<section class="container">
    <h2 class="section-title"><?= e($lang['nav']['athletes']) ?></h2>
    <?php $athletes = getAthletes(); ?>
    <?php if ($athletes): ?>
        <div class="grid grid-3">
            <?php foreach ($athletes as $athlete): ?>
                <article class="card">
                    <?php if (!empty($athlete['photo'])): ?>
                        <img src="uploads/gallery/<?= e($athlete['photo']) ?>" alt="<?= e($athlete['full_name']) ?>">
                    <?php endif; ?>
                    <h3><?= e($athlete['full_name']) ?></h3>
                    <p><strong><?= e($athlete['sport']) ?></strong></p>
                    <p><?= nl2br(e($athlete['achievements'])) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p><?= e($lang['misc']['no_data']) ?></p>
    <?php endif; ?>
</section>
