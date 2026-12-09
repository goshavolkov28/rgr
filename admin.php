<?php
require_once __DIR__ . '/access.php';
auth_require_admin();

function findNews(PDO $pdo, int $id)
{
    $stmt = $pdo->prepare('SELECT id, title, content, created_at, club FROM news WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

$errors = [];
$id = 0;
$title = '';
$content = '';
$club = ALLOWED_CLUBS[0];
$editing = false;

$statusMessages = [
    'created' => 'Запись добавлена.',
    'updated' => 'Запись обновлена.',
    'deleted' => 'Запись удалена.',
];
$statusKey = is_string($_GET['status'] ?? null) ? $_GET['status'] : '';
$statusMessage = $statusMessages[$statusKey] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    auth_check_post();

    $action = auth_field($_POST, 'action');
    $id = positiveId($_POST['id'] ?? null);
    $rawTitle = $_POST['title'] ?? null;
    $rawContent = $_POST['content'] ?? null;
    $rawClub = $_POST['club'] ?? null;

    $title = is_string($rawTitle) ? trim($rawTitle) : '';
    $content = is_string($rawContent) ? trim($rawContent) : '';
    $club = is_string($rawClub) ? trim($rawClub) : '';
    $editing = $action === 'update';

    if (!in_array($action, ['create', 'update', 'delete'], true)) {
        http_response_code(400);
        $errors[] = 'Неизвестная операция.';
    } elseif ($action !== 'create' && ($id === 0 || !findNews($pdo, $id))) {
        http_response_code(404);
        $errors[] = 'Запись не найдена.';
    }

    if (in_array($action, ['create', 'update'], true)) {
        if (!is_string($rawTitle) || mb_strlen($title, 'UTF-8') < 3 || mb_strlen($title, 'UTF-8') > 120) {
            $errors[] = 'Название должно содержать от 3 до 120 символов.';
        }
        if (!is_string($rawContent) || mb_strlen($content, 'UTF-8') < 20 || mb_strlen($content, 'UTF-8') > 3000) {
            $errors[] = 'Описание должно содержать от 20 до 3000 символов.';
        }
        if (!is_string($rawClub) || !in_array($club, ALLOWED_CLUBS, true)) {
            $errors[] = 'Выберите допустимый кружок.';
            $club = ALLOWED_CLUBS[0];
        }
        if ($errors && http_response_code() === 200) {
            http_response_code(422);
        }
    }

    if (!$errors) {
        if ($action === 'create') {
            $stmt = $pdo->prepare('INSERT INTO news (title, content, club) VALUES (?, ?, ?)');
            $stmt->execute([$title, $content, $club]);
            $nextStatus = 'created';
        } elseif ($action === 'update') {
            $stmt = $pdo->prepare('UPDATE news SET title = ?, content = ?, club = ? WHERE id = ?');
            $stmt->execute([$title, $content, $club, $id]);
            $nextStatus = 'updated';
        } else {
            $stmt = $pdo->prepare('DELETE FROM news WHERE id = ?');
            $stmt->execute([$id]);
            $nextStatus = 'deleted';
        }
        header('Location: admin.php?status=' . $nextStatus, true, 303);
        exit;
    }
} elseif (isset($_GET['edit'])) {
    $rawEdit = $_GET['edit'];
    $id = is_string($rawEdit) ? positiveId($rawEdit) : 0;
    if ($id === 0) {
        http_response_code(400);
        $errors[] = 'Некорректный идентификатор записи.';
    } else {
        $item = findNews($pdo, $id);
        if (!$item) {
            http_response_code(404);
            $errors[] = 'Запись не найдена.';
        } else {
            $editing = true;
            $title = $item['title'];
            $content = $item['content'];
            $club = $item['club'];
        }
    }
}

$news = $pdo->query('SELECT id, title, created_at, club FROM news ORDER BY id DESC')
    ->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="ru">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Управление записями — <?= auth_e($siteTitle) ?></title>
        <link rel="stylesheet" href="styles.css" />
    </head>
    <body>
        <a class="skip" href="#main">К содержимому</a>
        <?php include __DIR__ . '/includes/header.php'; ?>
        <main class="guide" id="main">
            <h1>Управление записями</h1>

            <?php if ($statusMessage !== ''): ?>
                <p class="notice" role="status"><?= auth_e($statusMessage) ?></p>
            <?php endif; ?>

            <?php foreach ($errors as $error): ?>
                <p class="notice" role="alert"><?= auth_e($error) ?></p>
            <?php endforeach; ?>

            <form class="form" action="admin.php" method="post">
                <input type="hidden" name="csrf" value="<?= auth_e(auth_csrf()) ?>" />
                <input type="hidden" name="action" value="<?= $editing ? 'update' : 'create' ?>" />
                <input type="hidden" name="id" value="<?= (int) $id ?>" />
                <label>
                    Название
                    <input name="title" required minlength="3" maxlength="120" value="<?= auth_e($title) ?>" />
                </label>
                <label>
                    Описание
                    <textarea name="content" required minlength="20" maxlength="3000"><?= auth_e($content) ?></textarea>
                </label>
                <label>
                    Кружок
                    <select name="club">
                        <?php foreach (ALLOWED_CLUBS as $cat): ?>
                            <option value="<?= auth_e($cat) ?>"<?= $club === $cat ? ' selected' : '' ?>><?= auth_e($cat) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <button type="submit">Сохранить запись</button>
                <?php if ($editing): ?>
                    <a href="admin.php">К новой записи</a>
                <?php endif; ?>
            </form>

            <h2>Записи</h2>
            <?php if (!$news): ?>
                <p>Записей пока нет.</p>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Название</th>
                                <th scope="col">Кружок</th>
                                <th scope="col">Дата</th>
                                <th scope="col">Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($news as $item): ?>
                                <tr>
                                    <td><?= (int) $item['id'] ?></td>
                                    <td><?= auth_e($item['title']) ?></td>
                                    <td><?= auth_e($item['club']) ?></td>
                                    <td><?= auth_e(formatDate($item['created_at'])) ?></td>
                                    <td>
                                        <a href="admin.php?edit=<?= (int) $item['id'] ?>">Редактировать</a>
                                        <form action="admin.php" method="post" onsubmit="return confirm('Удалить запись?');">
                                            <input type="hidden" name="csrf" value="<?= auth_e(auth_csrf()) ?>" />
                                            <input type="hidden" name="action" value="delete" />
                                            <input type="hidden" name="id" value="<?= (int) $item['id'] ?>" />
                                            <button type="submit">Удалить</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </main>
        <?php include __DIR__ . '/includes/footer.php'; ?>
    </body>
</html>
