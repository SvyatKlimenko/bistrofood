<?php
/**
 * Shared shell for the staff dashboard and the customer account.
 *
 * @var string $panelTitle  Page title, shown in <title> and as the page heading.
 * @var string $panelArea   'Staff' or 'Account'.
 * @var array<string,string> $panelNav  path => label
 */
$current = '/' . getUrl();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($panelTitle) ?> · Bistro Food <?= e($panelArea) ?></title>
    <meta name="robots" content="noindex">
    <link rel="icon" href="<?= ASSETS_URI ?>/img/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="<?= ASSETS_URI ?>/vendor/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="<?= ASSETS_URI ?>/css/styles.min.css">
</head>
<body class="panel-page">
<a class="skip-link" href="#panel-main">Skip to content</a>
<?php include PARTS_DIR . '/notification.php' ?>
<div class="panel-shell">
    <header class="panel-bar">
        <a class="panel-bar__brand" href="<?= BASE_PATH ?>/">
            <svg class="brand__mark" viewBox="0 0 32 32" aria-hidden="true" width="28" height="28">
                <path d="M16 9c0-4 2-6 5-7" fill="none" stroke="#c9d3a7" stroke-width="2" stroke-linecap="round"/>
                <path d="M17 6c3-2 7-1 8 2-3 1-6 0-8-2z" fill="#c9d3a7"/>
                <circle cx="11" cy="20" r="7" fill="#c8412b"/>
                <circle cx="21" cy="22" r="6" fill="#e07a5f"/>
            </svg>
            <span>Bistro Food <small><?= e($panelArea) ?></small></span>
        </a>
        <nav class="panel-nav" aria-label="<?= e($panelArea) ?>">
            <?php foreach ($panelNav as $path => $label) :
                $active = $current === $path || ($path !== '/admin/dashboard' && str_starts_with($current, $path . '/')); ?>
                <a href="<?= BASE_PATH . e($path) ?>" class="panel-nav__link<?= $active ? ' is-active' : '' ?>"
                   <?= $active ? 'aria-current="page"' : '' ?>><?= e($label) ?></a>
            <?php endforeach; ?>
        </nav>
        <div class="panel-bar__end">
            <a class="panel-nav__link" href="<?= BASE_PATH ?>/">View site</a>
            <?= logoutForm('panel-nav__link panel-nav__button', 'Sign out') ?>
        </div>
    </header>
    <main class="panel-main" id="panel-main" tabindex="-1">
        <div class="panel-container">
