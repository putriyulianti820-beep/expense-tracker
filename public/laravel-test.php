<?php

try {
    require __DIR__ . '/../vendor/autoload.php';

    $app = require __DIR__ . '/../bootstrap/app.php';

    $kernel = $app->make(
        Illuminate\Contracts\Http\Kernel::class
    );

    $request = Illuminate\Http\Request::capture();

    $response = $kernel->handle($request);

    echo "LARAVEL HTTP KERNEL OK";
} catch (Throwable $e) {
    http_response_code(500);

    echo get_class($e) . ": " . $e->getMessage();
}