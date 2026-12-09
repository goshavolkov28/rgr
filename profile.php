<?php
require_once __DIR__ . '/auth.php';
$user = auth_require_user();
header('Cache-Control: no-store');
?>
<!doctype html>
<html lang="ru">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Личный профиль — <?= auth_e($siteTitle) ?></title>
        <link rel="stylesheet" href="styles.css" />
    </head>
    <body>
        <a class="skip" href="#main">К содержимому</a>
        <?php include __DIR__ . '/includes/header.php'; ?>
        <main class="guide" id="main">
            <h1>Личный профиль</h1>
            <dl>
                <dt>Имя</dt>
                <dd><?= auth_e($user['name']) ?></dd>
                <dt>Email</dt>
                <dd><?= auth_e($user['email']) ?></dd>
                <dt>Роль</dt>
                <dd><?= auth_e($user['role']) ?></dd>
            </dl>
            <p>
                <a href="saved.php">Избранное</a>
                <?php if ($user['role'] === 'admin'): ?>
                    · <a href="admin.php">Управление</a>
                <?php endif; ?>
            </p>
            <form action="logout.php" method="post">
                <input type="hidden" name="csrf" value="<?= auth_e(auth_csrf()) ?>" />
                <button type="submit">Выйти</button>
            </form>
        </main>
        <?php include __DIR__ . '/includes/footer.php'; ?>
    </body>
</html>
