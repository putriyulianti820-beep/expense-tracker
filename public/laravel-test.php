<?php

try {
    require __DIR__ . '/../vendor/autoload.php';
    $app = require __DIR__ . '/../bootstrap/app.php';

    $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
    $kernel->bootstrap();

    echo 'ENV=[' . env('DB_CONNECTION') . ']';
    echo '<br>';
    echo 'CONFIG=[' . config('database.default') . ']';
} catch (Throwable $e) {
    echo get_class($e) . ': ' . $e->getMessage();
}