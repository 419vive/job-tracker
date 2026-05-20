<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Headers: Content-Type, X-CSRF-Token');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');

require_once '../../includes/database.php';
require_once '../../includes/auth.php';
require_once '../../includes/applications.php';

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

if (!currentUserId()) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized. Login first.'], JSON_UNESCAPED_UNICODE);
    exit;
}

$uid = currentUserId();
$method = $_SERVER['REQUEST_METHOD'];

if (in_array($method, ['POST', 'PUT', 'DELETE'], true)) {
    requireValidCsrf($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null);
}

function jsonInput(): array
{
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

function jsonError(string $message, int $status): void
{
    http_response_code($status);
    echo json_encode(['error' => $message], JSON_UNESCAPED_UNICODE);
    exit;
}

switch ($method) {
    case 'GET':
        $stmt = $pdo->prepare('SELECT * FROM applications WHERE user_id = ? ORDER BY applied_date DESC, id DESC');
        $stmt->execute([$uid]);
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC), JSON_UNESCAPED_UNICODE);
        break;

    case 'POST':
        $data = jsonInput();
        [$data, $errors] = validateApplicationInput($data);
        if ($errors) {
            jsonError(implode(' / ', $errors), 422);
        }
        $stmt = $pdo->prepare('INSERT INTO applications (user_id, company, position, applied_date, status, notes) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $uid,
            $data['company'],
            $data['position'],
            $data['applied_date'],
            $data['status'],
            $data['notes'],
        ]);
        http_response_code(201);
        echo json_encode(['id' => $pdo->lastInsertId(), 'message' => 'Created'], JSON_UNESCAPED_UNICODE);
        break;

    case 'PUT':
        $data = jsonInput();
        $id = $_GET['id'] ?? $data['id'] ?? null;
        [$data, $errors] = validateApplicationInput($data);
        if ($errors) {
            jsonError(implode(' / ', $errors), 422);
        }
        $stmt = $pdo->prepare('UPDATE applications SET company = ?, position = ?, applied_date = ?, status = ?, notes = ? WHERE id = ? AND user_id = ?');
        $stmt->execute([
            $data['company'],
            $data['position'],
            $data['applied_date'],
            $data['status'],
            $data['notes'],
            $id,
            $uid,
        ]);
        echo json_encode(['message' => 'Updated'], JSON_UNESCAPED_UNICODE);
        break;

    case 'DELETE':
        $id = $_GET['id'] ?? null;
        $stmt = $pdo->prepare('DELETE FROM applications WHERE id = ? AND user_id = ?');
        $stmt->execute([$id, $uid]);
        echo json_encode(['message' => 'Deleted'], JSON_UNESCAPED_UNICODE);
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed'], JSON_UNESCAPED_UNICODE);
}
