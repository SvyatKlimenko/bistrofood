<?php
$nav = $mainFields['navigation'];
$socials = $mainFields['social'];
$cartIcon = svgIcon('cart.svg');
$isHomePage = getUrl() === '';
$cartCount = 0;
try {
    foreach (getCartItems() as $cartItem) {
        if (is_array($cartItem)) {
            $cartCount++;
        }
    }
} catch (Throwable) {
    // The cart badge is optional; never break the page header over it.
}
// Short, readable nav: the home page sections people actually look for.
$navLinks = array_values(array_filter(
    $nav['links'] ?? [],
    static fn($link) => ($link['hash'] ?? '') !== '#home'
));
$navHref = static fn(string $hash): string => getUrl() === '' ? $hash : BASE_PATH . '/' . $hash;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?= e(isset($pageTitle) ? $pageTitle . ' · Bistro Food' : 'Bistro Food · Seasonal plates, made to order') ?></title>
    <meta name="description" content="<?= e($pageDescription ?? 'Bistro Food is a demo restaurant site in plain PHP: a seasonal menu, a cart with extras, orders and an admin panel.') ?>">
    <link rel="canonical" href="<?= e(DOMAIN . '/' . getUrl()) ?>">
    <?php if (!empty($noIndex)) : ?>
        <meta name="robots" content="noindex">
    <?php endif; ?>
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= e($pageTitle ?? 'Bistro Food') ?>">
    <meta property="og:description" content="<?= e($pageDescription ?? 'Seasonal plates, made to order. A demo restaurant site in plain PHP.') ?>">
    <meta property="og:image" content="<?= e(IMAGES_URI . 'og-image.jpg') ?>">
    <meta name="theme-color" content="#3d4a2a">
    <link rel="icon" href="<?= e(ASSETS_URI . '/img/favicon.svg') ?>" type="image/svg+xml">
    <link rel="stylesheet" href="<?= ASSETS_URI ?>/vendor/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="<?= ASSETS_URI ?>/css/styles.min.css">
</head>
<body class="<?= $isHomePage ? 'home' : 'inner' ?>">
<a class="skip-link" href="#main">Skip to content</a>
<?php include PARTS_DIR . '/notification.php' ?>
<header class="site-header">
    <div class="container site-header__inner">
        <a class="brand" href="<?= BASE_PATH ?>/" aria-label="Bistro Food, home">
            <svg class="brand__mark" viewBox="0 0 32 32" aria-hidden="true">
                <path d="M16 9c0-4 2-6 5-7" fill="none" stroke="#5f6b3a" stroke-width="2" stroke-linecap="round"/>
                <path d="M17 6c3-2 7-1 8 2-3 1-6 0-8-2z" fill="#5f6b3a"/>
                <circle cx="11" cy="20" r="7" fill="#c8412b"/>
                <circle cx="21" cy="22" r="6" fill="#a8321f"/>
            </svg>
            <span class="brand__name">Bistro Food</span>
        </a>

        <?php if (!empty($navLinks)): ?>
            <nav class="site-nav d-none d-lg-block" aria-label="Main">
                <ul class="site-nav__list">
                    <?php foreach ($navLinks as $link): ?>
                        <li><a class="site-nav__link" href="<?= e($navHref($link['hash'])) ?>"><?= e($link['title']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </nav>
        <?php endif; ?>

        <div class="site-header__actions">
            <?php if (isAdmin()) : ?>
                <a class="pill pill--ghost d-none d-lg-inline-flex" href="<?= BASE_PATH ?>/admin/dashboard">Dashboard</a>
            <?php endif;
            if (!isAuth()): ?>
                <a class="pill pill--ghost d-none d-md-inline-flex" href="<?= BASE_PATH ?>/login">Sign in</a>
            <?php else: ?>
                <a class="pill pill--ghost d-none d-lg-inline-flex" href="<?= BASE_PATH ?>/account/orders">My orders</a>
                <span class="d-none d-md-inline-flex"><?= logoutForm('pill pill--ghost') ?></span>
            <?php endif; ?>
            <a href="<?= url('/cart') ?>" class="pill pill--cart js-cart-icon">
                <span class="pill__icon"><?= $cartIcon ?></span>
                <span>Cart<?= $cartCount ? ' (' . e($cartCount) . ')' : '' ?></span>
            </a>
            <button class="menu-toggle d-lg-none" type="button" data-bs-toggle="offcanvas"
                    data-bs-target="#siteMenu" aria-controls="siteMenu" aria-label="Open menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>

<div class="offcanvas offcanvas-end site-menu" tabindex="-1" id="siteMenu" aria-labelledby="siteMenuLabel">
    <div class="offcanvas-header">
        <span class="brand__name" id="siteMenuLabel">Menu</span>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <ul class="site-menu__list">
            <?php foreach ($navLinks as $link): ?>
                <li><a class="site-menu__link" href="<?= e($navHref($link['hash'])) ?>" data-bs-dismiss="offcanvas"><?= e($link['title']) ?></a></li>
            <?php endforeach; ?>
        </ul>
        <div class="site-menu__account">
            <a class="site-menu__link" href="<?= url('/cart') ?>">Cart</a>
            <?php if (isAdmin()) : ?>
                <a class="site-menu__link" href="<?= BASE_PATH ?>/admin/dashboard">Dashboard</a>
            <?php endif;
            if (!isAuth()): ?>
                <a class="site-menu__link" href="<?= BASE_PATH ?>/login">Sign in</a>
                <a class="site-menu__link" href="<?= BASE_PATH ?>/registration">Create account</a>
            <?php else: ?>
                <a class="site-menu__link" href="<?= BASE_PATH ?>/account/orders">My orders</a>
                <?= logoutForm('site-menu__link') ?>
            <?php endif; ?>
        </div>
    </div>
</div>
<main id="main">
