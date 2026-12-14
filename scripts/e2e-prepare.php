<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$e2eDirs = [
    $root.'/storage/e2e/app/private',
    $root.'/storage/e2e/app/public',
    $root.'/storage/e2e/cache',
    $root.'/storage/e2e/sessions',
];

foreach ($e2eDirs as $dir) {
    if (! is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
}

$sqliteFile = $root.'/database/e2e.sqlite';
if (! file_exists($sqliteFile)) {
    touch($sqliteFile);
}

require $root.'/vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createMutable($root, '.env.e2e');
$dotenv->load();

$appEnv = $_ENV['APP_ENV'] ?? getenv('APP_ENV') ?: '';
$dbConnection = $_ENV['DB_CONNECTION'] ?? getenv('DB_CONNECTION') ?: '';
$dbDatabase = $_ENV['DB_DATABASE'] ?? getenv('DB_DATABASE') ?: '';

if ($appEnv !== 'e2e' || $dbConnection !== 'sqlite') {
    fwrite(STDERR, "ABORT: Konfigurasi .env.e2e tidak valid untuk isolasi E2E.\n");
    exit(1);
}

echo "E2E isolation verified: APP_ENV={$appEnv}, DB_CONNECTION={$dbConnection}, DB_DATABASE={$dbDatabase}\n";
