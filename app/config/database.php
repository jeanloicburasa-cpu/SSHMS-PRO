<?php
$host = getenv('DB_HOST') ?: ($_ENV['DB_HOST'] ?? 'localhost');
$dbname = getenv('DB_NAME') ?: ($_ENV['DB_NAME'] ?? 'sshms');
$user = getenv('DB_USER') ?: ($_ENV['DB_USER'] ?? 'root');
$pass = getenv('DB_PASS');

if ($pass === false) {
    $pass = $_ENV['DB_PASS'] ?? '';
}

$localConfig = __DIR__ . DIRECTORY_SEPARATOR . 'database.local.php';
if (is_file($localConfig)) {
    require $localConfig;
}

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    error_log('SSHMS PRO database connection failed: ' . $e->getMessage());
    http_response_code(503);
    exit('Database connection is currently unavailable.');
}
