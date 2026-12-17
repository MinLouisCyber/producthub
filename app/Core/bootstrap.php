<?php
declare(strict_types=1);

define('PROJECT_ROOT', dirname(__DIR__, 2));
define('PUBLIC_ROOT', PROJECT_ROOT . '/public');

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $file =
        dirname(__DIR__) .
        DIRECTORY_SEPARATOR .
        str_replace('\\', DIRECTORY_SEPARATOR, substr($class, strlen($prefix))) .
        '.php';
    if (is_file($file)) {
        require_once $file;
    }
});

date_default_timezone_set('Asia/Ho_Chi_Minh');
ini_set('display_errors', '0');
ini_set('session.use_strict_mode', '1');
// Separate cookies protect the new dataset from stale forms/tabs of the previous store.
session_name('producthub_fashion_session');
session_set_cookie_params([
    'httponly' => true,
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax',
    'path' => '/',
]);
session_start();
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: same-origin');
header(
    "Content-Security-Policy: default-src 'self'; img-src 'self' data: blob:; style-src 'self'; script-src 'self'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'",
);
header('Cache-Control: no-store');

require_once PROJECT_ROOT . '/app/Helpers/view.php';
require_once PROJECT_ROOT . '/app/Helpers/catalog.php';
require_once PROJECT_ROOT . '/app/Helpers/images.php';
require_once PROJECT_ROOT . '/app/Helpers/forms.php';
require_once PROJECT_ROOT . '/app/Helpers/http.php';
