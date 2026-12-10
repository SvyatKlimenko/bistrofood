<?php

$debug = getenv('APP_DEBUG') === '1';
ini_set('display_errors', $debug ? '1' : '0');
ini_set('display_startup_errors', $debug ? '1' : '0');
error_reporting($debug ? E_ALL : E_ALL & ~E_DEPRECATED & ~E_NOTICE);

const ROOT_DIR = __DIR__;

require_once ROOT_DIR . '/configs/constants.php';

if (!session_id()) {
    // Own cookie name and path, so the session is not shared with other apps on the same host.
    session_name('bistro_sid');
    session_start([
        'cookie_path' => (BASE_PATH ?: '') . '/',
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'cookie_secure' => ($_SERVER['HTTPS'] ?? '') === 'on' || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https',
        'use_strict_mode' => true,
    ]);
}

require_once APP_DIR . '/helpers.php';

try {
    require_once ROOT_DIR . '/configs/DB.php';
    require_once ROOT_DIR . '/app/db.php';
    require_once APP_DIR . '/index.php';

    if (!empty($_POST)) {
        require_once APP_DIR . '/forms/controller.php';
    } else {
        $mainFields = getContentBlocks(['navigation', 'footer', 'social']);
        require_once ROOT_DIR . '/configs/router.php';
    }

} catch (PDOException $exception) {
    showException($exception, 'Database');
} catch (Throwable $exception) {
    showException($exception, 'Common');
}
