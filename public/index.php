<?php
require_once '../includes/database.php';
require_once '../includes/auth.php';
require_once '../includes/layout.php';
requireLogin();

$uid = currentUserId();
$stmt = $pdo->prepare('SELECT * FROM applications WHERE user_id = ? ORDER BY applied_date DESC, id DESC');
$stmt->execute([$uid]);
$apps = $stmt->fetchAll(PDO::FETCH_ASSOC);

$statsStmt = $pdo->prepare('SELECT status, COUNT(*) c FROM applications WHERE user_id = ? GROUP BY status');
$statsStmt->execute([$uid]);
$stats = $statsStmt->fetchAll(PDO::FETCH_KEY_PAIR);

$statusColors = ['Applied' => 'secondary', 'Interview' => 'warning', 'Offer' => 'success', 'Rejected' => 'danger'];
renderHeader('Dashboard');
?>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <h2 class="mb-0">我的求職追蹤</h2>
    <a href="create.php" class="btn btn-success"><i class="bi bi-plus-circle"></i> 新增申請</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg">
        <div class="card status-card text-center shadow-sm">
            <div class="card-body">
                <h6 class="text-muted">總申請</h6>
                <h2><?= count($apps) ?></h2>
            </div>
        </div>
    </div>
    <?php foreach (['Applied', 'Interview', 'Offer', 'Rejected'] as $s): ?>
    <div class="col-6 col-lg">
        <div class="card status-card text-center shadow-sm border-<?= $statusColors[$s] ?>">
            <div class="card-body">
                <h6 class="text-muted"><?= $s ?></h6>
                <h2><?= $stats[$s] ?? 0 ?></h2>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>公司</th>
                    <th>職位</th>
                    <th>申請日期</th>
                    <th>狀態</th>
                    <th>備註</th>
                    <th class="text-end">操作</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($apps)): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">還沒有任何申請, 點右上角新增吧!</td></tr>
            <?php else: foreach ($apps as $a): ?>
                <tr>
                    <td><strong><?= e($a['company']) ?></strong></td>
                    <td><?= e($a['position']) ?></td>
                    <td><?= e($a['applied_date']) ?></td>
                    <td><span class="badge bg-<?= $statusColors[$a['status']] ?>"><?= htmlspecialchars($a['status']) ?></span></td>
                    <td class="text-muted small notes-cell" title="<?= e($a['notes'] ?? '') ?>"><?= e($a['notes'] ?? '') ?></td>
                    <td class="text-end">
                        <a href="edit.php?id=<?= (int) $a['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> 編輯</a>
                        <form method="POST" action="delete.php" class="d-inline" onsubmit="return confirm('確定刪除?')">
                            <?= csrfField() ?>
                            <input type="hidden" name="id" value="<?= (int) $a['id'] ?>">
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> 刪除</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php renderFooter(); ?>
