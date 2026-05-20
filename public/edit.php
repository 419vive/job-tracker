<?php
require_once '../includes/database.php';
require_once '../includes/auth.php';
require_once '../includes/applications.php';
require_once '../includes/layout.php';
requireLogin();

$uid = currentUserId();
$id = $_GET['id'] ?? $_POST['id'] ?? null;
$statuses = applicationStatuses();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireValidCsrf($_POST['_csrf'] ?? null);
    [$data, $errors] = validateApplicationInput($_POST);
    if (!$errors) {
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
        header('Location: index.php');
        exit;
    }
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
                <?php if ($errors): ?><div class="alert alert-danger"><?= e(implode(' / ', $errors)) ?></div><?php endif; ?>
                <form method="POST">
                    <?= csrfField() ?>
                    <input type="hidden" name="id" value="<?= (int) $a['id'] ?>">
                    <div class="mb-3">
                        <label class="form-label">公司</label>
                        <input type="text" name="company" class="form-control" maxlength="100" value="<?= e($_POST['company'] ?? $a['company']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">職位</label>
                        <input type="text" name="position" class="form-control" maxlength="100" value="<?= e($_POST['position'] ?? $a['position']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">申請日期</label>
                        <input type="date" name="applied_date" class="form-control" value="<?= e($_POST['applied_date'] ?? $a['applied_date']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">狀態</label>
                        <select name="status" class="form-select">
                        <?php foreach ($statuses as $s): ?>
                            <option value="<?= $s ?>" <?= ($_POST['status'] ?? $a['status']) === $s ? 'selected' : '' ?>><?= $s ?></option>
                        <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">備註</label>
                        <textarea name="notes" class="form-control" rows="3" maxlength="2000"><?= e($_POST['notes'] ?? $a['notes'] ?? '') ?></textarea>
                    </div>
                    <button class="btn btn-primary">更新</button>
                    <a href="index.php" class="btn btn-secondary">取消</a>
                </form>
            </div>
        </div>
    </div>
</div>
<?php renderFooter(); ?>
