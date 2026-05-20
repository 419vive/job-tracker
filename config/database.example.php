<?php
return [
    'driver' => getenv('DB_DRIVER') ?: 'sqlite',
    'path' => getenv('SQLITE_PATH') ?: __DIR__ . '/../data/job_tracker.sqlite',
    'host' => getenv('DB_HOST') ?: 'localhost',
    'dbname' => getenv('DB_NAME') ?: 'job_tracker',
    'user' => getenv('DB_USER') ?: 'root',
    'pass' => getenv('DB_PASS') ?: 'root',
    'port' => getenv('DB_PORT') ?: 8889, // MAMP 預設; XAMPP 用 3306
];
