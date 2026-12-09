<?php
require_once __DIR__ . '/auth.php';

$errors = [];
$news = [];
$total = 0;
$perPage = 5;
$page = 1;
$totalPages = 1;

$q = '';
$club = '';
$sort = 'new';
$orders = [
    'new' => 'created_at DESC, id DESC',
    'old' => 'created_at ASC, id ASC',
    'title' => 'title ASC, id ASC',
];

$rawQ = $_GET['q'] ?? '';
$rawClub = $_GET['club'] ?? '';
$rawSort = $_GET['sort'] ?? 'new';
$rawPage = $_GET['page'] ?? '1';

if (!is_string($rawQ)) {
    $errors[] = 'Поисковый запрос должен быть строкой.';
} elseif (!mb_check_encoding($rawQ, 'UTF-8')) {
    $errors[] = 'Введите поисковый запрос в кодировке UTF-8.';
} else {
    $q = trim($rawQ);
    if (mb_strlen($q, 'UTF-8') > 100) {
        $errors[] = 'Поисковый запрос должен быть не длиннее 100 символов.';
    }
}

if (!is_string($rawClub)) {
    $errors[] = 'Параметр кружка должен быть строкой.';
} elseif ($rawClub !== '' && !in_array($rawClub, ALLOWED_CLUBS, true)) {
    $errors[] = 'Неизвестный кружок.';
} else {
    $club = $rawClub;
}

if (!is_string($rawSort) || !isset($orders[$rawSort])) {
    $errors[] = 'Неизвестный порядок сортировки.';
} else {
    $sort = $rawSort;
}

$requestedPage = is_string($rawPage)
    ? filter_var($rawPage, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])
    : false;
if ($requestedPage === false) {
    $errors[] = 'Номер страницы должен быть положительным целым числом.';
}

if ($errors) {
    http_response_code(400);
} else {
    try {
        $conditions = [];
        $params = [];

        if ($q !== '') {
            $conditions[] = 'title LIKE :query';
            $params[':query'] = '%' . $q . '%';
        }
        if ($club !== '') {
            $conditions[] = 'club = :club';
            $params[':club'] = $club;
        }

        $where = $conditions ? ' WHERE ' . implode(' AND ', $conditions) : '';

        $countStmt = $pdo->prepare('SELECT COUNT(*) FROM news' . $where);
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $totalPages = max(1, (int) ceil($total / $perPage));
        $page = min($requestedPage, $totalPages);
        $offset = ($page - 1) * $perPage;

        $sql = 'SELECT id, title, content, created_at, club FROM news'
            . $where
            . ' ORDER BY ' . $orders[$sort]
            . ' LIMIT :limit OFFSET :offset';
        $stmt = $pdo->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val, PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $news = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $e) {
        error_log((string) $e);
        http_response_code(500);
        $errors[] = 'Не удалось загрузить новости из базы данных.';
    }
}

function catalogUrl(int $number, string $q, string $club, string $sort): string
{
    $params = [];
    if ($q !== '') {
        $params['q'] = $q;
    }
    if ($club !== '') {
        $params['club'] = $club;
    }
    if ($sort !== 'new') {
        $params['sort'] = $sort;
    }
    $params['page'] = $number;
    return 'catalog.php?' . http_build_query($params);
}
?>
<!doctype html>
<html lang="ru">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Новости — <?= auth_e($siteTitle) ?></title>
        <link rel="stylesheet" href="styles.css" />
        <script src="catalog.js" defer></script>
    </head>
    <body>
        <a class="skip" href="#main">К содержимому</a>
        <?php include __DIR__ . '/includes/header.php'; ?>
        <main class="guide" id="main">
            <h1>Новости</h1>
            <form class="filters" action="catalog.php" method="get">
                <label>
                    Поиск
                    <input type="search" name="q" maxlength="100" value="<?= auth_e($q) ?>" placeholder="Название записи" />
                </label>
                <label>
                    Кружок
                    <select name="club">
                        <option value=""<?= $club === '' ? ' selected' : '' ?>>Все кружки</option>
                        <?php foreach (ALLOWED_CLUBS as $cat): ?>
                            <option value="<?= auth_e($cat) ?>"<?= $club === $cat ? ' selected' : '' ?>><?= auth_e($cat) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>
                    Порядок
                    <select name="sort">
                        <option value="new"<?= $sort === 'new' ? ' selected' : '' ?>>Сначала новые</option>
                        <option value="old"<?= $sort === 'old' ? ' selected' : '' ?>>Сначала старые</option>
                        <option value="title"<?= $sort === 'title' ? ' selected' : '' ?>>По названию</option>
                    </select>
                </label>
                <button type="submit">Найти</button>
                <a href="catalog.php">Сбросить</a>
            </form>

            <?php foreach ($errors as $error): ?>
                <p class="notice" role="alert"><?= auth_e($error) ?></p>
            <?php endforeach; ?>

            <?php if (!$errors): ?>
                <p class="meta">Найдено новостей: <?= (int) $total ?>. <span id="visible-count"></span></p>
                <?php if ($news): ?>
                    <p><button type="button" id="toggle-descriptions">Скрыть описания</button></p>
                <?php endif; ?>

                <?php if ($total === 0): ?>
                    <p>Ничего не найдено.</p>
                <?php else: ?>
                    <div class="grid">
                        <?php foreach ($news as $item): ?>
                            <article class="card">
                                <span class="tag"><?= auth_e($item['club']) ?></span>
                                <h2><a href="detail.php?id=<?= (int) $item['id'] ?>"><?= auth_e($item['title']) ?></a></h2>
                                <p class="meta"><time datetime="<?= auth_e($item['created_at']) ?>"><?= auth_e(formatDate($item['created_at'])) ?></time></p>
                                <p class="card-summary"><?= auth_e($item['content']) ?></p>
                                <a href="detail.php?id=<?= (int) $item['id'] ?>">Читать далее</a>
                            </article>
                        <?php endforeach; ?>
                    </div>

                    <?php if ($totalPages > 1): ?>
                        <nav class="actions" aria-label="Пагинация">
                            <?php if ($page > 1): ?>
                                <a href="<?= auth_e(catalogUrl($page - 1, $q, $club, $sort)) ?>">← Назад</a>
                            <?php endif; ?>
                            <span aria-current="page">Страница <?= (int) $page ?> из <?= (int) $totalPages ?></span>
                            <?php if ($page < $totalPages): ?>
                                <a href="<?= auth_e(catalogUrl($page + 1, $q, $club, $sort)) ?>">Вперёд →</a>
                            <?php endif; ?>
                        </nav>
                    <?php endif; ?>
                <?php endif; ?>
            <?php endif; ?>
        </main>
        <?php include __DIR__ . '/includes/footer.php'; ?>
    </body>
</html>
