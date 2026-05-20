<?php
header('Content-Type: application/json; charset=utf-8');

require_once '../includes/database.php';

$pdo->query('SELECT 1');

echo json_encode([
    'status' => 'ok',
    'app' => 'job-tracker',
    'time' => date(DATE_ATOM),
], JSON_UNESCAPED_UNICODE);
