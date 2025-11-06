<section class="container">
    <h2 class="section-title"><?= e($lang['nav']['competitions']) ?></h2>
    <?php $events = getEvents(50); ?>
    <?php if ($events): ?>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th><?= e($lang['admin']['title']) ?></th>
                        <th><?= e($lang['misc']['event_date']) ?></th>
                        <th><?= e($lang['admin']['location']) ?></th>
                        <th><?= e($lang['admin']['description']) ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($events as $event): ?>
                        <tr>
                            <td><?= e($event['title']) ?></td>
                            <td><?= e(date('d.m.Y', strtotime($event['event_date']))) ?></td>
                            <td><?= e($event['location']) ?></td>
                            <td><?= e($event['description']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p><?= e($lang['misc']['no_data']) ?></p>
    <?php endif; ?>
</section>
