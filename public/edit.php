<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
require_once '../includes/layout.php';
requireLogin();

$uid = currentUserId();
$id = $_GET['id'] ?? $_POST['id'] ?? null;
$statuses = ['Applied', 'Interview', 'Offer', 'Rejected'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = in_array($_POST['status'] ?? 'Applied', $statuses, true) ? $_POST['status'] : 'Applied';
    $stmt = $pdo->prepare('UPDATE applications SET company = ?, position = ?, applied_date = ?, status = ?, notes = ? WHERE id = ? AND user_id = ?');
    $stmt->execute([
        trim($_POST['company'] ?? ''),
        trim($_POST['position'] ?? ''),
        $_POST['applied_date'] ?? date('Y-m-d'),
        $status,
        trim($_POST['notes'] ?? ''),
        $id,
        $uid,
    ]);
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM applications WHERE id = ? AND user_id = ?');
$stmt->execute([$id, $uid]);
$a = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$a) {
    header('Location: index.php');
    exit;
}

renderHeader('編輯');
?>
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-body">
                <h3 class="mb-4">編輯申請</h3>
                <form method="POST">
                    <input type="hidden" name="id" value="<?= (int) $a['id'] ?>">
                    <div class="mb-3">
                        <label class="form-label">公司</label>
                        <input type="text" name="company" class="form-control" value="<?= htmlspecialchars($a['company']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">職位</label>
                        <input type="text" name="position" class="form-control" value="<?= htmlspecialchars($a['position']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">申請日期</label>
                        <input type="date" name="applied_date" class="form-control" value="<?= htmlspecialchars($a['applied_date']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">狀態</label>
                        <select name="status" class="form-select">
                        <?php foreach ($statuses as $s): ?>
                            <option value="<?= $s ?>" <?= $a['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
                        <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">備註</label>
                        <textarea name="notes" class="form-control" rows="3"><?= htmlspecialchars($a['notes'] ?? '') ?></textarea>
                    </div>
                    <button class="btn btn-primary">更新</button>
                    <a href="index.php" class="btn btn-secondary">取消</a>
                </form>
            </div>
        </div>
    </div>
</div>
<?php renderFooter(); ?>
