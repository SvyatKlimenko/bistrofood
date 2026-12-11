<?php

// Database settings come from the environment (see .env.example).
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DATABASE', getenv('DB_NAME') ?: 'bistro_food');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASSWORD', getenv('DB_PASSWORD') ?: '');
define('DSN', 'mysql:host=' . DB_HOST . ';dbname=' . DATABASE . ';charset=utf8mb4');

const APP_DIR = ROOT_DIR . '/app';

enum Tables: string
{
    case Content = 'content';
    case Users = 'users';
    case Products = 'products';
    case Orders = 'orders';
    case OrderProducts = 'order_products';
    case Reservations = 'reservations';
    case Subscribers = 'subscribers';

}

const VIEW_DIR = ROOT_DIR . '/views';
const PAGE_DIR = VIEW_DIR . '/pages';
const ACCOUNT_PAGE_DIR = PAGE_DIR . '/account';
const ADMIN_PAGE_DIR = PAGE_DIR . '/admin';
const PARTS_DIR = VIEW_DIR . '/parts';
const ADMIN_PARTS_DIR = ADMIN_PAGE_DIR . '/parts';
const ACCOUNT_PARTS_DIR = ACCOUNT_PAGE_DIR . '/parts';

// Public address of the app, e.g. https://demo.sviatdev.com/bistrofood (no trailing slash).
// The path part becomes BASE_PATH, so the app can run in a sub-folder behind a reverse proxy.
$appUrl = rtrim((string) getenv('APP_URL'), '/');
if ($appUrl === '') {
    $isHttps = ($_SERVER['HTTPS'] ?? '') === 'on' || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
    $appUrl = ($isHttps ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
}
define('DOMAIN', $appUrl);
define('BASE_PATH', rtrim((string) parse_url($appUrl, PHP_URL_PATH), '/'));
define('APP_DEBUG', getenv('APP_DEBUG') === '1');

const ASSETS_URI = DOMAIN . '/assets';
const ASSETS_DIR = ROOT_DIR . '/assets';
const IMAGES_URI = ASSETS_URI . '/img/picture/';
const IMAGES_DIR = ASSETS_DIR . '/img/picture/';
const SVG_URI = ASSETS_URI . '/img/svg/';
const SVG_DIR = ASSETS_DIR . '/img/svg/';
const UPLOADS_DIR = IMAGES_DIR . 'uploads/';
const UPLOADS_URI = IMAGES_URI . 'uploads/';
const MAX_UPLOAD_BYTES = 2 * 1024 * 1024;
const DEMO_START_BALANCE = 500;

const IMAGE_BREAKPOINTS = [
    'mobile' => '300px',
    'tablet' => '480px',
    'laptop' => '840px',
    'desktop' => '1441px',
    'widescreen' => '1921px',
];

const ADMIN_PRODUCTS_PER_PAGE = 2;
