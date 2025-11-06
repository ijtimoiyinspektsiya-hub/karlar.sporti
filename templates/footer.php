</main>
<footer>
    <div class="container footer-grid">
        <div>
            <strong><?= e($config['site_name']) ?></strong>
            <p><?= e($lang['hero']['subtitle']) ?></p>
        </div>
        <div>
            <h4><?= e($lang['sections']['contact_us']) ?></h4>
            <p><?= e($lang['contacts']['address']) ?>: Tashkent, Uzbekistan</p>
            <p><?= e($lang['contacts']['phone']) ?>: +998 71 000 00 00</p>
            <p><?= e($lang['contacts']['email']) ?>: <?= e($config['contact_email']) ?></p>
        </div>
        <div>
            <h4><?= e($lang['sections']['latest_news']) ?></h4>
            <p><a href="index.php?page=news&lang=<?= e($language) ?>"><?= e($lang['buttons']['view_all_news']) ?></a></p>
            <p><a href="index.php?page=competitions&lang=<?= e($language) ?>"><?= e($lang['buttons']['view_calendar']) ?></a></p>
        </div>
    </div>
    <div class="container" style="padding-top:1rem; border-top:1px solid rgba(255,255,255,0.1); text-align:center;">
        &copy; <?= date('Y') ?> <?= e($config['site_name']) ?>. <?= e($lang['footer']['copyright']) ?>.
    </div>
</footer>
<script src="assets/js/main.js"></script>
</body>
</html>
