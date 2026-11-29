<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';

$kernel = $app->make(
    Illuminate\Contracts\Console\Kernel::class
);
$kernel->bootstrap();

$options = config('database.connections.mysql.options', []);

$key = PDO::MYSQL_ATTR_SSL_CA;

echo 'CA ENV: ' . env('MYSQL_ATTR_SSL_CA') . '<br>';
echo 'CA IN PDO OPTIONS: ' .
    (isset($options[$key]) ? 'YES' : 'NO') . '<br>';

echo 'PDO CA PATH: ' .
    ($options[$key] ?? 'NOT SET') . '<br>';

echo 'FILE EXISTS: ' .
    (file_exists($options[$key] ?? '') ? 'YES' : 'NO');