<?php
// Образец файла настроек подключения к MySQL.
// Скопируйте его в config.php и подставьте свои значения.
// Те же параметры можно задать переменными окружения:
// DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASS.
$dbCandidates = [
    [
        'host' => getenv('DB_HOST') !== false ? getenv('DB_HOST') : 'your_db_host',
        'port' => getenv('DB_PORT') !== false ? (int) getenv('DB_PORT') : 3306,
        'name' => getenv('DB_NAME') !== false ? getenv('DB_NAME') : 'variant_03',
        'user' => getenv('DB_USER') !== false ? getenv('DB_USER') : 'your_db_user',
        'pass' => getenv('DB_PASS') !== false ? getenv('DB_PASS') : 'your_db_password',
    ],
];

$pdo = null;
$dbLastError = '';
foreach ($dbCandidates as $candidate) {
    try {
        $pdo = new PDO(
            'mysql:host=' . $candidate['host'] . ';port=' . $candidate['port'] . ';dbname=' . $candidate['name'] . ';charset=utf8mb4',
            $candidate['user'],
            $candidate['pass'],
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
        break;
    } catch (PDOException $exception) {
        $dbLastError = $exception->getMessage();
        $pdo = null;
    }
}

if ($pdo === null) {
    http_response_code(500);
    exit('Нет подключения к базе данных. Проверьте config.php. ' . $dbLastError);
}
