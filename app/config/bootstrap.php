<?php

declare(strict_types=1);

use App\Helpers\Env;

define('BASE_PATH', dirname(__DIR__, 2));
define('APP_PATH', BASE_PATH . '/app');
define('PUBLIC_PATH', BASE_PATH);

require_once APP_PATH . '/helpers/functions.php';

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $segments = explode('\\', $relativeClass);

    if ($segments === []) {
        return;
    }

    $directory = strtolower((string) array_shift($segments));
    $classPath = implode('/', $segments);
    $file = APP_PATH . '/' . $directory . ($classPath !== '' ? '/' . $classPath : '') . '.php';

    if (is_file($file)) {
        require_once $file;
    }
});

Env::load(BASE_PATH . '/.env');

if (session_status() === PHP_SESSION_NONE) {
    session_name('escola_session');
    session_start();
}

date_default_timezone_set('America/Fortaleza');
