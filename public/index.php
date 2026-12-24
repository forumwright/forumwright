<?php

use Forumwright\Install\Folders;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

// Too old for Forumwright? Say so, before anything newer is read. This file has to stay readable for old PHP.
if (PHP_VERSION_ID < 80300) {
    header('Content-Type: text/html; charset=utf-8', true, 503);
    header('Cache-Control: no-store');
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex"><title>This site needs a newer PHP</title><style>body{margin:0;min-height:100vh;display:grid;place-items:center;font:16px/1.6 system-ui,sans-serif;background:#f4f4f7;color:#1d1d29}main{box-sizing:border-box;max-width:34rem;padding:2rem}h1{font-size:1.5rem;line-height:1.25;margin:0 0 .75rem}p{margin:0 0 .75rem}@media(prefers-color-scheme:dark){body{background:#14141c;color:#ececf3}}</style></head><body><main><h1>This site needs PHP 8.3 or newer</h1><p>Forumwright can’t start: this server’s PHP is older than that.</p><p>If this is your site: choose PHP 8.3 or newer in your hosting panel (often called “PHP version” or “Select PHP version”), or ask your host to switch it. Then reload this page.</p></main></body></html>';
    exit;
}

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Laravel writes its first file here, in a new copy and after an update. Can't it? Then say so, instead of an empty page.
if (! file_exists(__DIR__.'/../bootstrap/cache/packages.php') && ($page = Folders::beforeLaravel(dirname(__DIR__))) !== null) {
    header('Content-Type: text/html; charset=utf-8', true, 503);
    header('Cache-Control: no-store');
    exit($page);
}

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
