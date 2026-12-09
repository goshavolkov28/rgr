<?php
// Настройки подключения к MySQL.
// Значения можно переопределить переменными окружения:
// DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASS.
// Если переменные не заданы, сначала пробуются параметры OpenServer
// (root/root, порт 3306), затем параметры учебной песочницы
// (variant/variant_pass, порт 3307).
$dbCandidates = [
    [
        'host' => getenv('DB_HOST') !== false ? getenv('DB_HOST') : '127.0.0.1',
        'port' => getenv('DB_PORT') !== false ? (int) getenv('DB_PORT') : 3306,
        'name' => getenv('DB_NAME') !== false ? getenv('DB_NAME') : 'variant_03',
        'user' => getenv('DB_USER') !== false ? getenv('DB_USER') : 'root',
        'pass' => getenv('DB_PASS') !== false ? getenv('DB_PASS') : 'root',
    ],
];

if (getenv('DB_HOST') === false) {
    $dbCandidates[] = [
        'host' => '127.0.0.1',
        'port' => 3307,
        'name' => 'variant_03',
        'user' => 'variant',
        'pass' => 'variant_pass',
    ];
}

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
