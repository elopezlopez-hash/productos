<?php

use Illuminate\Http\Request;
use Illuminate\Foundation\Application;
use Illuminate\Contracts\Http\Kernel;

define('LARAVEL_START', microtime(true));

// 🔧 Si la app está en modo mantenimiento, carga ese archivo
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// 📌 Registrar el autoloader de Composer
require __DIR__.'/../vendor/autoload.php';

// 🚀 Inicializar Laravel
$app = require_once __DIR__.'/../bootstrap/app.php';

// ⚡ Usar el Kernel para manejar la request (forma correcta en Laravel 10/11)
$kernel = $app->make(Kernel::class);

$response = $kernel->handle(
    $request = Request::capture()
);

$response->send();

$kernel->terminate($request, $response);
