<?php
function renderHeader(string $title = 'Job Tracker'): void
{
    $user = currentUsername();
    $loggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> | Job Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { min-height: 100vh; }
        .navbar-brand { font-weight: 700; letter-spacing: .01em; }
        .status-card { border-radius: 8px; }
        .table td, .table th { vertical-align: middle; }
        .notes-cell { max-width: 320px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .demo-chip { background: rgba(255,255,255,.16); border: 1px solid rgba(255,255,255,.35); border-radius: 999px; }
    </style>
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="index.php"><i class="bi bi-briefcase-fill"></i> Job Tracker</a>
        <div class="ms-auto d-flex align-items-center gap-2">
        <?php if ($loggedIn): ?>
            <span class="text-white small">Hi, <?= e($user) ?></span>
            <a href="logout.php" class="btn btn-outline-light btn-sm">登出</a>
        <?php else: ?>
            <a href="login.php" class="btn btn-outline-light btn-sm">登入</a>
            <a href="register.php" class="btn btn-light btn-sm">註冊</a>
        <?php endif; ?>
        </div>
    </div>
</nav>
<main class="container py-4">
<?php
}

function renderFooter(): void
{
?>
</main>
<footer class="text-center text-muted py-3">
    <small>Built with PHP by Jerry Lai · <a href="https://github.com/419vive" class="link-secondary">GitHub 419vive</a> · <?= date('Y') ?></small>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
}
