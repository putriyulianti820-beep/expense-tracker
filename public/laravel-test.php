<?php
try {
    require __DIR__ . "/../vendor/autoload.php";
    $app = require __DIR__ . "/../bootstrap/app.php";
    echo "LARAVEL BOOTSTRAP OK";
} catch (Throwable $e) {
    http_response_code(500);
    echo get_class($e) . ": " . $e->getMessage();
}