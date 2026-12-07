
<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Ruta de la carpeta principal de Laravel.
// Se asume que "web 2.2.2" y "public_html"
// están al mismo nivel en tu hosting.
$laravelPath = __DIR__ . '/../web_v_2';

// Comprobar si Laravel está en modo mantenimiento.
if (file_exists($maintenance = $laravelPath . '/storage/framework/maintenance.php')) {
    require $maintenance;
}

// Cargar el autoloader de Composer.
require $laravelPath . '/vendor/autoload.php';

// Iniciar la aplicación Laravel.
/** @var Application $app */
$app = require_once $laravelPath . '/bootstrap/app.php';

// Procesar la solicitud HTTP.
$app->handleRequest(Request::capture());
