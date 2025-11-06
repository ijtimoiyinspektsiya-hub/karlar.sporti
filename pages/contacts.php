<?php
$successMessage = null;
$errorMessage = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim(filter_input(INPUT_POST, 'name', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
    $email = trim(filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL));
    $message = trim(filter_input(INPUT_POST, 'message', FILTER_SANITIZE_FULL_SPECIAL_CHARS));

    if ($name && $email && $message && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $subject = 'Contact form message from ' . $name;
        $body = "Name: {$name}\nEmail: {$email}\n\n{$message}";
        $headers = 'From: ' . $email;

        if (function_exists('mail')) {
            $sent = @mail($config['contact_email'], $subject, $body, $headers);
        } else {
            $sent = false;
        }

        if ($sent) {
            $successMessage = $lang['forms']['success'];
        } else {
            $errorMessage = $lang['forms']['error'];
        }
    } else {
        $errorMessage = $lang['forms']['error'];
    }
}
?>
<section class="container">
    <h2 class="section-title"><?= e($lang['nav']['contacts']) ?></h2>
    <div class="grid grid-2">
        <div>
            <?php if ($successMessage): ?>
                <div class="alert alert-success"><?= e($successMessage) ?></div>
            <?php endif; ?>
            <?php if ($errorMessage): ?>
                <div class="alert alert-error"><?= e($errorMessage) ?></div>
            <?php endif; ?>
            <form method="post">
                <div class="form-group">
                    <label for="name"><?= e($lang['forms']['name']) ?></label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="email"><?= e($lang['forms']['email']) ?></label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="message"><?= e($lang['forms']['message']) ?></label>
                    <textarea id="message" name="message" required></textarea>
                </div>
                <button type="submit" class="btn-submit"><?= e($lang['forms']['send']) ?></button>
            </form>
        </div>
        <div>
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2995.920960843726!2d69.2401!3d41.2995!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNDFCNSDFgNC40L3RgdC60LjQuSDQvtCx0YDRg9C60L7QuQ!5e0!3m2!1sen!2suz!4v1610000000000!5m2!1sen!2suz" width="100%" height="320" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>
    </div>
</section>
