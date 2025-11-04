<?php
spl_autoload_register(function ($class) {
    $prefix = '';
    $baseDir = __DIR__ . DIRECTORY_SEPARATOR;
    $file = $baseDir . str_replace(['\\', '/'], DIRECTORY_SEPARATOR, $class) . '.php';
    if (file_exists($file)) require $file;
});
