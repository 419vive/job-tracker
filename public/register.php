<?php
require_once '../includes/database.php';
require_once '../includes/auth.php';
require_once '../includes/layout.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireValidCsrf($_POST['_csrf'] ?? null);
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $email === '') {
        $error = '使用者名稱與 Email 必填';
    } elseif (strlen($password) < 6) {
        $error = '密碼至少 6 個字元';
    } else {
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)');
            $stmt->execute([$username, $email, $hash]);
            loginUser(['id' => $pdo->lastInsertId(), 'username' => $username]);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            $error = '使用者名稱或 Email 已被使用';
        }
    }
}

renderHeader('註冊');
?>
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h3 class="mb-4">建立帳號</h3>
                <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
                <form method="POST">
                    <?= csrfField() ?>
                    <div class="mb-3">
                        <label class="form-label">使用者名稱</label>
                        <input type="text" name="username" class="form-control" maxlength="50" value="<?= e($_POST['username'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" maxlength="100" value="<?= e($_POST['email'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">密碼</label>
                        <input type="password" name="password" class="form-control" minlength="6" required>
                    </div>
                    <button class="btn btn-primary w-100">註冊</button>
                </form>
                <p class="mt-3 text-center"><a href="login.php">已有帳號? 登入</a></p>
            </div>
        </div>
    </div>
</div>
<?php renderFooter(); ?>
