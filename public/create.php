<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
require_once '../includes/layout.php';
requireLogin();

$statuses = ['Applied', 'Interview', 'Offer', 'Rejected'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = in_array($_POST['status'] ?? 'Applied', $statuses, true) ? $_POST['status'] : 'Applied';
    $company = trim($_POST['company'] ?? '');
    $position = trim($_POST['position'] ?? '');
    $appliedDate = $_POST['applied_date'] ?? date('Y-m-d');
    $notes = trim($_POST['notes'] ?? '');

    if ($company === '' || $position === '') {
        $error = '公司與職位必填';
    } else {
        $stmt = $pdo->prepare('INSERT INTO applications (user_id, company, position, applied_date, status, notes) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([currentUserId(), $company, $position, $appliedDate, $status, $notes]);
        header('Location: index.php');
        exit;
    }
}

renderHeader('新增申請');
?>
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-body">
                <h3 class="mb-4">新增申請</h3>
                <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">公司</label>
                        <input type="text" name="company" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">職位</label>
                        <input type="text" name="position" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">申請日期</label>
                        <input type="date" name="applied_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">狀態</label>
                        <select name="status" class="form-select">
                            <?php foreach ($statuses as $s): ?>
                                <option value="<?= $s ?>"><?= $s ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">備註</label>
                        <textarea name="notes" class="form-control" rows="3"></textarea>
                    </div>
                    <button class="btn btn-primary">儲存</button>
                    <a href="index.php" class="btn btn-secondary">取消</a>
                </form>
            </div>
        </div>
    </div>
</div>
<?php renderFooter(); ?>
