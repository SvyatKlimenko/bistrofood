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

}

const VIEW_DIR = ROOT_DIR . '/views';
const PAGE_DIR = VIEW_DIR . '/pages';
const ACCOUNT_PAGE_DIR = PAGE_DIR . '/account';
const ADMIN_PAGE_DIR = PAGE_DIR . '/admin';
const PARTS_DIR = VIEW_DIR . '/parts';
const ADMIN_PARTS_DIR = ADMIN_PAGE_DIR . '/parts';
const ACCOUNT_PARTS_DIR = ACCOUNT_PAGE_DIR . '/parts';

define("DOMAIN", $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST']);

const ASSETS_URI = DOMAIN . '/assets'; // localhost/assets/...
const ASSETS_DIR = ROOT_DIR . '/assets';  // /user/user/...
const IMAGES_URI = ASSETS_URI . '/img/picture/'; // localhost/assets/...
const IMAGES_DIR = ASSETS_DIR . '/img/picture/';  // /user/user/...
const SVG_URI = ASSETS_URI . '/img/svg/'; // localhost/assets/...

const IMAGE_BREAKPOINTS = [
    "mobile" => "300px",
    "tablet" => "480px",
    "laptop" => "840px",
    "desktop" => "1441px",
    "widescreen" => "1921px",
];

const ADMIN_PRODUCTS_PER_PAGE = 2;