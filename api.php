<?php
ini_set('display_errors', '0');
header('Content-Type: application/json; charset=utf-8');

require __DIR__ . '/data/info.php';

try {
    echo json_encode([
        'status' => 'ok',
        'count' => count($newsItems),
        'items' => $newsItems,
    ], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'error' => 'Не удалось сформировать JSON.',
    ], JSON_UNESCAPED_UNICODE);
}
