<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$db = config('database.connections.mysql');

try {
    $dsn = "mysql:host={$db['host']};port={$db['port']};dbname={$db['database']};charset={$db['charset']}";

    $pdo = new PDO(
        $dsn,
        $db['username'],
        $db['password'],
        $db['options'] + [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]
    );

    echo 'DIRECT PDO CONNECTION: SUCCESS';
} catch (PDOException $e) {
    echo 'DIRECT PDO ERROR: ' . htmlspecialchars($e->getMessage());
}