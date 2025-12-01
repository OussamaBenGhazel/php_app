<?php

session_start();

$script = $_SERVER['SCRIPT_NAME'] ?? '/index.php';

if (!defined('BASE_URL')) {
    define('BASE_URL', $script);
}

if (!defined('BASE_PATH')) {
    $dir = str_replace('\\', '/', dirname($script));
    define('BASE_PATH', $dir === '/' ? '' : rtrim($dir, '/'));
}

require_once __DIR__ . '/../app/core/Router.php';

Router::route($_GET);
