<?php
require_once __DIR__ . '/auth.php';
?>
<!doctype html>
<html lang="ru">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Новости без перезагрузки — <?= auth_e($siteTitle) ?></title>
        <link rel="stylesheet" href="styles.css" />
        <script src="api-app.js" defer></script>
    </head>
    <body>
        <a class="skip" href="#main">К содержимому</a>
        <?php include __DIR__ . '/includes/header.php'; ?>
        <main class="guide" id="main">
            <h1>Новости без перезагрузки</h1>
            <p id="api-status" role="status" aria-live="polite">Загрузка…</p>
            <button type="button" id="reload-api">Загрузить записи</button>
            <div id="api-list"></div>
            <h2>Добавить запись</h2>
            <form class="form" id="api-form" action="api-app.php" method="post">
                <label>
                    Название
                    <input name="title" required minlength="3" maxlength="120" />
                </label>
                <label>
                    Описание
                    <textarea name="content" required minlength="20" maxlength="3000"></textarea>
                </label>
                <label>
                    Кружок
                    <select name="club">
                        <?php foreach (ALLOWED_CLUBS as $cat): ?>
                            <option value="<?= auth_e($cat) ?>"><?= auth_e($cat) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <button type="submit">Добавить</button>
            </form>
        </main>
        <?php include __DIR__ . '/includes/footer.php'; ?>
    </body>
</html>
