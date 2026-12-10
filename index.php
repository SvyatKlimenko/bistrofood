<?php
$debug = getenv('APP_DEBUG') === '1';
ini_set('display_errors', $debug ? '1' : '0');
ini_set('display_startup_errors', $debug ? '1' : '0');
error_reporting($debug ? E_ALL : E_ALL & ~E_DEPRECATED & ~E_NOTICE);

require_once __DIR__ . '/vendor/autoload.php';

const ROOT_DIR = __DIR__;

if (!session_id()) {
    session_start();
}

require_once ROOT_DIR . '/configs/constants.php';
require_once APP_DIR . '/helpers.php';


try {
    require_once ROOT_DIR . '/configs/DB.php';
    require_once ROOT_DIR . '/app/db.php';
    require_once APP_DIR . '/index.php';

    if (!empty($_POST)) {
        require_once APP_DIR . '/forms/controller.php';
    } else {
        $mainFields = getContent('name IN ("navigation", "footer", "social")');
        require_once ROOT_DIR . '/configs/router.php';
    }

} catch (PDOException $exception) {
    showException($exception, 'Database');
} catch (Exception $exception) {
    showException($exception, 'Common');
}