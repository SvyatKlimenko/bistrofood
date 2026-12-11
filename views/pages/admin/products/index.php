<?php
$panelTitle = 'Menu';
require_once ADMIN_PARTS_DIR . '/header.php'; ?>
    <div class="panel-head">
        <div>
            <p class="eyebrow">Kitchen</p>
            <h1 class="panel-title">Menu</h1>
            <p class="panel-lead">Dishes on the home page and the extras guests can add to them.</p>
        </div>
        <a class="btn btn--primary" href="<?= BASE_PATH ?>/admin/products/create">Add a dish</a>
    </div>
    <section class="panel-card" aria-labelledby="mains-title">
        <h2 class="panel-card__title" id="mains-title">Dishes</h2>
        <?php showMainProductsTable(); ?>
    </section>
    <section class="panel-card" aria-labelledby="extras-title">
        <h2 class="panel-card__title" id="extras-title">Extras</h2>
        <?php showAdditionalProductsTable(); ?>
    </section>
<?php require_once ADMIN_PARTS_DIR . '/footer.php';
