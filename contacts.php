<?php
require_once __DIR__ . '/auth.php';

$contacts = [];
$dbError = '';

try {
    $stmt = $pdo->query('SELECT id, name, email, address, working_hours FROM contacts ORDER BY id ASC');
    $contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) {
    error_log((string) $e);
    $dbError = 'Не удалось загрузить контакты из базы данных.';
}
?>
<!doctype html>
<html lang="ru">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Контакты — <?= auth_e($siteTitle) ?></title>
        <link rel="stylesheet" href="styles.css" />
    </head>
    <body>
        <a class="skip" href="#main">К содержимому</a>
        <?php include __DIR__ . '/includes/header.php'; ?>
        <main class="guide" id="main">
            <h1>Контакты</h1>
            <?php if ($dbError !== ''): ?>
                <p class="notice" role="alert"><?= auth_e($dbError) ?></p>
            <?php elseif (!$contacts): ?>
                <p>Контакты пока не добавлены.</p>
            <?php else: ?>
                <div class="grid">
                    <?php foreach ($contacts as $contact): ?>
                        <section>
                            <h2><?= auth_e($contact['name']) ?></h2>
                            <p><a href="mailto:<?= auth_e($contact['email']) ?>"><?= auth_e($contact['email']) ?></a></p>
                            <p><?= auth_e($contact['address']) ?></p>
                            <p><?= auth_e($contact['working_hours']) ?></p>
                        </section>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </main>
        <?php include __DIR__ . '/includes/footer.php'; ?>
    </body>
</html>
