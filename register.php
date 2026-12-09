<?php
require_once __DIR__ . '/auth.php';

$errors = [];
$name = '';
$email = '';
$registered = isset($_GET['done']) && $_GET['done'] === '1';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    auth_check_post();
    $name = trim(auth_field($_POST, 'name'));
    $email = strtolower(trim(auth_field($_POST, 'email')));
    $password = auth_field($_POST, 'password');
    $confirmation = auth_field($_POST, 'confirmation');

    $nameLen = mb_strlen($name, 'UTF-8');
    if ($nameLen < 1 || $nameLen > 80) {
        $errors[] = 'Имя должно содержать от 1 до 80 символов (сейчас: ' . $nameLen . ').';
    }
    if (strlen($email) > 191 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Введите корректный email длиной не более 191 байта.';
    }
    if (strlen($password) < 12 || strlen($password) > 72 || strpos($password, "\0") !== false) {
        $errors[] = 'Пароль должен содержать от 12 до 72 байт без нулевого байта.';
    }
    if ($password !== $confirmation) {
        $errors[] = 'Пароли не совпадают.';
    }

    if ($errors) {
        http_response_code(422);
    } else {
        try {
            $stmt = $pdo->prepare(
                "INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, 'user')"
            );
            $stmt->execute([$name, $email, password_hash($password, PASSWORD_BCRYPT)]);
            header('Location: register.php?done=1', true, 303);
            exit;
        } catch (PDOException $exception) {
            if ((int) ($exception->errorInfo[1] ?? 0) === 1062) {
                http_response_code(422);
                $errors[] = 'Этот email уже зарегистрирован.';
            } else {
                error_log((string) $exception);
                http_response_code(500);
                $errors[] = 'Не удалось создать пользователя. Проверьте журнал сервера.';
            }
        }
    }
}
?>
<!doctype html>
<html lang="ru">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Регистрация — <?= auth_e($siteTitle) ?></title>
        <link rel="stylesheet" href="styles.css" />
    </head>
    <body>
        <a class="skip" href="#main">К содержимому</a>
        <?php include __DIR__ . '/includes/header.php'; ?>
        <main class="guide" id="main">
            <h1>Регистрация</h1>
            <?php if ($registered): ?>
                <p class="notice" role="status">Регистрация завершена. Теперь можно <a href="login.php">войти</a> в свою учётную запись.</p>
            <?php endif; ?>

            <?php foreach ($errors as $error): ?>
                <p class="notice" role="alert"><?= auth_e($error) ?></p>
            <?php endforeach; ?>

            <form class="form" action="register.php" method="post">
                <input type="hidden" name="csrf" value="<?= auth_e(auth_csrf()) ?>" />
                <label>
                    Имя
                    <input name="name" required minlength="1" maxlength="80" autocomplete="name" value="<?= auth_e($name) ?>" />
                </label>
                <label>
                    Email
                    <input name="email" type="email" required maxlength="191" autocomplete="email" value="<?= auth_e($email) ?>" />
                    <small>Email используется для входа.</small>
                </label>
                <label>
                    Пароль
                    <input name="password" type="password" required autocomplete="new-password" aria-describedby="password-hint" />
                </label>
                <p id="password-hint">
                    12–72 байта. Для первой проверки используйте латинские буквы и цифры.
                </p>
                <label>
                    Повтор пароля
                    <input name="confirmation" type="password" required autocomplete="new-password" />
                </label>
                <button type="submit">Зарегистрироваться</button>
            </form>
            <p><a href="login.php">Уже есть учётная запись</a></p>
        </main>
        <?php include __DIR__ . '/includes/footer.php'; ?>
    </body>
</html>
