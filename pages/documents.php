<section class="container">
    <h2 class="section-title"><?= e($lang['nav']['documents']) ?></h2>
    <?php $documents = getDocuments(); ?>
    <?php if ($documents): ?>
        <div class="grid grid-2">
            <?php foreach ($documents as $doc): ?>
                <article class="card">
                    <h3><?= e($doc['title']) ?></h3>
                    <p><?= e($doc['description']) ?></p>
                    <a href="uploads/documents/<?= e($doc['file_path']) ?>" target="_blank" class="btn-primary">PDF</a>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p><?= e($lang['misc']['no_data']) ?></p>
    <?php endif; ?>
</section>
