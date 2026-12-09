<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/data/info.php';

$allNews = [];
$dbError = '';

try {
    $stmt = $pdo->query('SELECT id, title, content, created_at, club FROM news ORDER BY created_at DESC, id DESC');
    $allNews = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) {
    error_log((string) $e);
    $dbError = 'Не удалось загрузить новости из базы данных.';
}

$latestNews = array_slice($allNews, 0, 3);
$stats = getNewsStats($allNews);
$topClubsStats = getTopClubsStats($allNews);
$topClubsLabel = count($topClubsStats['clubs']) > 1
    ? 'Кружки с наибольшим числом новостей'
    : 'Кружок с наибольшим числом новостей';
?>
<!doctype html>
<html lang="ru">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title><?= auth_e($siteTitle) ?></title>
        <link rel="stylesheet" href="styles.css" />
    </head>
    <body>
        <a class="skip" href="#main">К содержимому</a>
        <?php include __DIR__ . '/includes/header.php'; ?>
        <main class="guide" id="main">
            <section class="hero">
                <h1><?= auth_e($siteTitle) ?></h1>
                <p>Выставки, спектакли и концерты кружков: фото, театр и музыка.</p>
                <a class="button" href="catalog.php">Смотреть все новости</a>
            </section>
            <?php if ($dbError !== ''): ?>
                <p class="notice" role="alert"><?= auth_e($dbError) ?></p>
            <?php else: ?>
                <h2>Последние обновления</h2>
                <?php if (!$latestNews): ?>
                    <p>Новостей пока нет.</p>
                <?php else: ?>
                    <div class="grid">
                        <?php foreach ($latestNews as $item): ?>
                            <article class="card">
                                <span class="tag"><?= auth_e($item['club']) ?></span>
                                <h2><a href="detail.php?id=<?= (int) $item['id'] ?>"><?= auth_e($item['title']) ?></a></h2>
                                <p class="meta"><time datetime="<?= auth_e($item['created_at']) ?>"><?= auth_e(formatDate($item['created_at'])) ?></time></p>
                                <p><?= auth_e($item['content']) ?></p>
                                <a href="detail.php?id=<?= (int) $item['id'] ?>">Читать далее</a>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <p class="notice">
                    Всего новостей: <?= (int) $stats['total'] ?> ·
                    Средняя длина заголовка: <?= auth_e((string) $stats['avg_title_len']) ?> симв. ·
                    <?= auth_e($topClubsLabel) ?>: <?= auth_e(implode(', ', $topClubsStats['clubs'])) ?> (<?= (int) $topClubsStats['count'] ?> новостей)
                </p>
            <?php endif; ?>
            <h2>О проекте</h2>
            <p><?= auth_e($siteTitle) ?> — небольшой сайт о творческих кружках. Все имена и записи вымышлены.</p>
        </main>
        <?php include __DIR__ . '/includes/footer.php'; ?>
    </body>
</html>
