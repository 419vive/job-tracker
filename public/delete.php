<?php
require_once '../includes/database.php';
require_once '../includes/auth.php';
requireLogin();

$id = $_POST['id'] ?? null;
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}

requireValidCsrf($_POST['_csrf'] ?? null);

if ($id) {
    $stmt = $pdo->prepare('DELETE FROM applications WHERE id = ? AND user_id = ?');
    $stmt->execute([$id, currentUserId()]);
}

header('Location: index.php');
exit;
