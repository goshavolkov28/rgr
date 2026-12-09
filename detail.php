<?php
require_once __DIR__ . '/auth.php';

$rawId = $_GET['id'] ?? '';
$id = is_string($rawId) ? positiveId($rawId) : 0;
$item = null;
$error = '';

if ($id === 0) {
    http_response_code(400);
    $error = 'Некорректный идентификатор записи.';
} else {
    try {
        $stmt = $pdo->prepare('SELECT id, title, content, created_at, club FROM news WHERE id = ?');
        $stmt->execute([$id]);
        $item = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$item) {
            http_response_code(404);
            $error = 'Запись не найдена.';
        }
    } catch (Throwable $e) {
        error_log((string) $e);
        http_response_code(500);
        $error = 'Не удалось загрузить запись из базы данных.';
    }
}

$savedIds = isset($_SESSION['saved_ids']) && is_array($_SESSION['saved_ids']) ? $_SESSION['saved_ids'] : [];
$isSaved = $item && isset($savedIds[(int) $item['id']]);
?>
<!doctype html>
<html lang="ru">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title><?= auth_e($item ? $item['title'] : 'Запись') ?> — <?= auth_e($siteTitle) ?></title>
        <link rel="stylesheet" href="styles.css" />
    </head>
    <body>
        <a class="skip" href="#main">К содержимому</a>
        <?php include __DIR__ . '/includes/header.php'; ?>
        <main class="guide" id="main">
            <p><a href="catalog.php">Вернуться в каталог</a></p>
            <?php if ($error !== ''): ?>
                <h1>Ошибка</h1>
                <p class="notice" role="alert"><?= auth_e($error) ?></p>
            <?php else: ?>
                <article class="prose">
                    <h1><?= auth_e($item['title']) ?></h1>
                    <p class="meta"><time datetime="<?= auth_e($item['created_at']) ?>"><?= auth_e(formatDate($item['created_at'])) ?></time></p>
                    <p><?= nl2br(auth_e($item['content'])) ?></p>
                    <p><strong>Кружок:</strong> <?= auth_e($item['club']) ?></p>
                </article>
                <form action="saved.php" method="post">
                    <input type="hidden" name="csrf" value="<?= auth_e(auth_csrf()) ?>" />
                    <input type="hidden" name="id" value="<?= (int) $item['id'] ?>" />
                    <input type="hidden" name="action" value="<?= $isSaved ? 'remove' : 'add' ?>" />
                    <button type="submit"><?= $isSaved ? 'Убрать из избранного' : 'Добавить в избранное' ?></button>
                </form>
            <?php endif; ?>
        </main>
        <?php include __DIR__ . '/includes/footer.php'; ?>
    </body>
</html>
