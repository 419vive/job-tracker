<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
requireLogin();

$id = $_GET['id'] ?? null;
if ($id) {
    $stmt = $pdo->prepare('DELETE FROM applications WHERE id = ? AND user_id = ?');
    $stmt->execute([$id, currentUserId()]);
}

header('Location: index.php');
exit;
