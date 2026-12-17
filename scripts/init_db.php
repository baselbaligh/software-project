<?php
declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;

$isTest = in_array('--test', $argv, true);
$envFile = $isTest ? '.env.test' : '.env';
$root = dirname(__DIR__);

if (file_exists($root . '/' . $envFile)) {
    Dotenv::createImmutable($root, $envFile)->load();
} elseif (file_exists($root . '/.env.example')) {
    Dotenv::createImmutable($root, '.env.example')->load();
}

$host = $_ENV['DB_HOST'] ?? '127.0.0.1';
$port = $_ENV['DB_PORT'] ?? '3306';
$user = $_ENV['DB_USER'] ?? 'root';
$pass = $_ENV['DB_PASSWORD'] ?? '';
$dbName = $_ENV['DB_NAME'] ?? ($isTest ? 'courtly_test' : 'courtly');

try {
    $pdo = new PDO(
        "mysql:host={$host};port={$port};charset=utf8mb4",
        $user,
        $pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `{$dbName}`");

    $schema = file_get_contents($root . '/database/schema.sql');
    $seed = file_get_contents($root . '/database/seed.sql');

    $pdo->exec($schema);
    $pdo->exec($seed);

    echo "Database '{$dbName}' initialized successfully.\n";
} catch (Throwable $e) {
    fwrite(STDERR, "Failed to initialize database: " . $e->getMessage() . "\n");
    exit(1);
}
