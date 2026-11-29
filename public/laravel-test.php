<?php

try {
    require __DIR__ . '/../vendor/autoload.php';
    $app = require __DIR__ . '/../bootstrap/app.php';

    $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
    $kernel->bootstrap();

    $connection = config('database.default');

    echo 'DB_CONNECTION=[' . $connection . ']';
    echo '<br>LENGTH=' . strlen($connection);
} catch (Throwable $e) {
    http_response_code(500);
    echo get_class($e) . ': ' . $e->getMessage();
}