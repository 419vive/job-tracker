<?php
require_once '../includes/database.php';
require_once '../includes/auth.php';
require_once '../includes/layout.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireValidCsrf($_POST['_csrf'] ?? null);
    $login = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ? OR email = ?');
    $stmt->execute([$login, $login]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password_hash'])) {
        loginUser($user);
        header('Location: index.php');
        exit;
    }

    $error = '帳號或密碼錯誤';
}

renderHeader('登入');
?>
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h3 class="mb-4">登入</h3>
                <div class="alert alert-info small">Demo 帳號: <strong>demo</strong> / <strong>demo1234</strong></div>
                <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
                <form method="POST">
                    <?= csrfField() ?>
                    <div class="mb-3">
                        <label class="form-label">使用者名稱 / Email</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">密碼</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button class="btn btn-primary w-100">登入</button>
                </form>
                <p class="mt-3 text-center"><a href="register.php">還沒有帳號? 註冊</a></p>
            </div>
        </div>
    </div>
</div>
<?php renderFooter(); ?>
