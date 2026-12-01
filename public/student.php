<?php
// public/student.php
// Student dashboard. Only logged-in users with the 'student' role may see it.

declare(strict_types=1);

require __DIR__ . '/../src/require_login.php'; // 1. must be logged in
require_role($unifitUser, 'student');            // 2. must be a student (else 403)
send_security_headers();

$flash = take_flash();
?>
<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Unifit – Student dashboard</title>
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico">
    </head>

    <body>
        <main id="dashboard">
            <h1>Student dashboard</h1>
            <?php if ($flash): ?>
            <p class="<?= e($flash['type']) ?>"><?= e($flash['message']) ?></p>
            <?php endif; ?>
            <p>Signed in as <strong><?= e((string) ($unifitUser['email'] ?? '')) ?></strong></p>

            <?= unifit_logout_form('Log out') ?>
        </main>
    </body>

</html>
