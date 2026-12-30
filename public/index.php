<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Auto-crear directorios críticos de almacenamiento y caché si no existen en el servidor
$requiredDirs = [
    __DIR__.'/../storage/framework/views',
    __DIR__.'/../storage/framework/cache/data',
    __DIR__.'/../storage/framework/sessions',
    __DIR__.'/../storage/logs',
    __DIR__.'/../bootstrap/cache',
];
foreach ($requiredDirs as $dir) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0775, true);
    }
}

// Depurar cachés obsoletos de configuración o paquetes dev previos en el servidor
foreach (['config.php', 'routes-v7.php', 'routes.php'] as $cacheFile) {
    $path = __DIR__.'/../bootstrap/cache/'.$cacheFile;
    if (file_exists($path)) {
        @unlink($path);
    }
}
foreach (['services.php', 'packages.php'] as $manifestFile) {
    $path = __DIR__.'/../bootstrap/cache/'.$manifestFile;
    if (file_exists($path)) {
        $content = (string) @file_get_contents($path);
        if (str_contains($content, 'Laravel\\Pail') || str_contains($content, 'Laravel\\Sail') || str_contains($content, 'laravel/pail')) {
            @unlink($path);
        }
    }
}

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
(require_once __DIR__.'/../bootstrap/app.php')
    ->handleRequest(Request::capture());

