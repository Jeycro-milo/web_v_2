<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Allow this entry point to run from public_html beside the web_v_2 project.
$projectPath = dirname(__DIR__);
$hostingerProjectPath = dirname(__DIR__).'/web_v_2';

if (is_file($hostingerProjectPath.'/vendor/autoload.php') && is_file($hostingerProjectPath.'/bootstrap/app.php')) {
    $projectPath = $hostingerProjectPath;
}

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = $projectPath.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require $projectPath.'/vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once $projectPath.'/bootstrap/app.php';

$app->handleRequest(Request::capture());
