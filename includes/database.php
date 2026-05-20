<?php
$cfg = loadDatabaseConfig();

$driver = $cfg['driver'] ?? getenv('DB_DRIVER') ?: 'sqlite';

try {
    if ($driver === 'sqlite') {
        $path = $cfg['path'] ?? getenv('SQLITE_PATH') ?: __DIR__ . '/../data/job_tracker.sqlite';
        $dir = dirname($path);
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $pdo = new PDO('sqlite:' . $path);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $pdo->exec('PRAGMA foreign_keys = ON');
        bootstrapSqlite($pdo);
    } else {
        $pdo = new PDO(
            "mysql:host={$cfg['host']};port={$cfg['port']};dbname={$cfg['dbname']};charset=utf8mb4",
            $cfg['user'],
            $cfg['pass'],
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
    }
} catch (PDOException $e) {
    error_log('Database connection failed: ' . $e->getMessage());
    http_response_code(500);
    die('Database is unavailable. Please check the server configuration.');
}

function bootstrapSqlite(PDO $pdo): void
{
    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username TEXT UNIQUE NOT NULL,
            email TEXT UNIQUE NOT NULL,
            password_hash TEXT NOT NULL,
            created_at TEXT DEFAULT CURRENT_TIMESTAMP
        )"
    );

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS applications (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL,
            company TEXT NOT NULL,
            position TEXT NOT NULL,
            applied_date TEXT NOT NULL,
            status TEXT DEFAULT 'Applied' CHECK (status IN ('Applied','Interview','Offer','Rejected')),
            notes TEXT,
            created_at TEXT DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )"
    );

    $demoHash = '$2y$10$Ot1V6EnVCrbSo3TtbCpT2.N0Xon6RWs/mwoaXefWHGISTrXV5n8cC';
    $stmt = $pdo->prepare('INSERT OR IGNORE INTO users (id, username, email, password_hash) VALUES (1, ?, ?, ?)');
    $stmt->execute(['demo', 'demo@example.com', $demoHash]);

    $count = (int) $pdo->query('SELECT COUNT(*) FROM applications WHERE user_id = 1')->fetchColumn();
    if ($count === 0) {
        $stmt = $pdo->prepare('INSERT INTO applications (user_id, company, position, applied_date, status, notes) VALUES (?, ?, ?, ?, ?, ?)');
        foreach ([
            [1, 'Google', 'Data Analyst', '2026-05-01', 'Interview', 'First round done'],
            [1, 'Meta', 'PM', '2026-05-05', 'Applied', 'Referral'],
            [1, 'Apple', 'iOS Engineer', '2026-04-20', 'Rejected', ''],
        ] as $row) {
            $stmt->execute($row);
        }
    }
}

function loadDatabaseConfig(): array
{
    $localConfig = __DIR__ . '/../config/database.php';
    $exampleConfig = __DIR__ . '/../config/database.example.php';

    if (file_exists($localConfig)) {
        $source = file_get_contents($localConfig);
        $looksLikeConfigArray = is_string($source)
            && (str_contains($source, 'return [') || str_contains($source, 'return require') || str_contains($source, 'return $'));

        if ($looksLikeConfigArray) {
            $cfg = require $localConfig;
            if (is_array($cfg)) {
                return $cfg;
            }
        }
    }

    return require $exampleConfig;
}
