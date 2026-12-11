<?php

/*
|--------------------------------------------------------------------------
| index.php for hosting that cannot point the domain at laravel/public
|--------------------------------------------------------------------------
|
| The application lives OUTSIDE the web root (e.g. /home/you/laravel) and
| only the contents of its public/ folder are copied into the web root
| (e.g. /home/you/public_html). This file replaces public/index.php there.
|
| The deploy scripts write the real path in place of __APP_PATH__.
|
*/

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

$appPath = '__APP_PATH__';

if (file_exists($maintenance = $appPath.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

require $appPath.'/vendor/autoload.php';

/** @var Application $app */
$app = require_once $appPath.'/bootstrap/app.php';

// This folder is the public folder now: Vite's manifest and uploads are found here.
$app->usePublicPath(__DIR__);

$app->handleRequest(Request::capture());
