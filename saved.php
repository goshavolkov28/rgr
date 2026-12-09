<?php
require_once __DIR__ . '/auth.php';

if (!isset($_SESSION['saved_ids']) || !is_array($_SESSION['saved_ids'])) {
    $_SESSION['saved_ids'] = [];
}

$error = '';
$existingById = [];

try {
    $rows = $pdo->query('SELECT id, title, content, created_at, club FROM news ORDER BY created_at DESC, id DESC')
        ->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $row) {
        $existingById[(int) $row['id']] = $row;
    }
    foreach ($_SESSION['saved_ids'] as $savedId => $selected) {
        if (!isset($existingById[(int) $savedId])) {
            unset($_SESSION['saved_ids'][$savedId]);
        }
    }
} catch (Throwable $e) {
    error_log((string) $e);
    http_response_code(500);
    $error = 'Не удалось загрузить сохранённые записи.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $error === '') {
    $token = $_POST['csrf'] ?? null;
    $action = $_POST['action'] ?? null;
    $id = positiveId($_POST['id'] ?? null);

    if (!auth_valid_csrf($token)) {
        http_response_code(403);
        $error = 'Форма устарела или её код неверен. Обновите страницу и попробуйте снова.';
    } elseif (!is_string($action) || ($action !== 'add' && $action !== 'remove')) {
        http_response_code(422);
        $error = 'Неизвестная операция.';
    } elseif ($id === 0) {
        http_response_code(422);
        $error = 'Номер новости должен быть целым положительным числом.';
    } elseif (!isset($existingById[$id])) {
        http_response_code(404);
        $error = 'Такой новости больше нет. Обновите список.';
    } else {
        if ($action === 'add') {
            $_SESSION['saved_ids'][$id] = true;
            $_SESSION['saved_message'] = 'Запись добавлена в избранное.';
        } else {
            unset($_SESSION['saved_ids'][$id]);
            $_SESSION['saved_message'] = 'Запись убрана из избранного.';
        }
        header('Location: saved.php', true, 303);
        exit;
    }
}

$savedNews = [];
foreach ($_SESSION['saved_ids'] as $savedId => $selected) {
    $key = (int) $savedId;
    if (isset($existingById[$key])) {
        $savedNews[] = $existingById[$key];
    }
}

$count = count($savedNews);
$message = is_string($_SESSION['saved_message'] ?? null) ? $_SESSION['saved_message'] : '';
unset($_SESSION['saved_message']);
?>
<!doctype html>
<html lang="ru">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Избранное — <?= auth_e($siteTitle) ?></title>
        <link rel="stylesheet" href="styles.css" />
    </head>
    <body>
        <a class="skip" href="#main">К содержимому</a>
        <?php include __DIR__ . '/includes/header.php'; ?>
        <main class="guide" id="main">
            <h1>Избранное</h1>
            <p class="meta">Сохранённых записей в сессии: <strong><?= (int) $count ?></strong></p>

            <?php if ($error !== ''): ?>
                <p class="notice" role="alert"><?= auth_e($error) ?></p>
            <?php endif; ?>

            <?php if ($message !== ''): ?>
                <p class="notice" role="status"><?= auth_e($message) ?></p>
            <?php endif; ?>

            <?php if (!$savedNews): ?>
                <p>Пока здесь нет сохранённых записей.</p>
                <a class="button" href="catalog.php">Выбрать записи</a>
            <?php else: ?>
                <div class="grid">
                    <?php foreach ($savedNews as $item): ?>
                        <article class="card">
                            <span class="tag"><?= auth_e($item['club']) ?></span>
                            <h2><a href="detail.php?id=<?= (int) $item['id'] ?>"><?= auth_e($item['title']) ?></a></h2>
                            <p class="meta"><time datetime="<?= auth_e($item['created_at']) ?>"><?= auth_e(formatDate($item['created_at'])) ?></time></p>
                            <p><?= auth_e($item['content']) ?></p>
                            <form action="saved.php" method="post">
                                <input type="hidden" name="csrf" value="<?= auth_e(auth_csrf()) ?>" />
                                <input type="hidden" name="id" value="<?= (int) $item['id'] ?>" />
                                <input type="hidden" name="action" value="remove" />
                                <button type="submit">Убрать</button>
                            </form>
                        </article>
                    <?php endforeach; ?>
                </div>
                <p><a class="button" href="catalog.php">Выбрать записи</a></p>
            <?php endif; ?>
        </main>
        <?php include __DIR__ . '/includes/footer.php'; ?>
    </body>
</html>
