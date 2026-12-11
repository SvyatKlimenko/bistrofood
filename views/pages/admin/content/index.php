<?php
$panelTitle = 'Site texts';
require_once ADMIN_PARTS_DIR . '/header.php';

$blocks = dbSelect(Tables::Content, order: 'id');
$about = [
    'navigation' => 'Menu links in the site header',
    'social' => 'Links in the footer',
    'banner' => 'Hero slides at the top of the home page',
    'about' => '“Who we are” section',
    'products' => 'Title and intro of the menu section',
    'team' => 'Chef section',
    'reviews' => 'Guest reviews',
    'booking' => '“Book a table” section',
    'footer' => 'Address, opening hours, newsletter and copyright',
    'gallery' => 'Kitchen photo gallery',
];
?>
    <div class="panel-head">
        <div>
            <p class="eyebrow">Website</p>
            <h1 class="panel-title">Site texts</h1>
            <p class="panel-lead">Every text on the home page lives in one of these blocks. Changes are live right after saving.</p>
        </div>
    </div>

    <section class="panel-card" aria-label="Content blocks">
        <ul class="block-list">
            <?php foreach ($blocks as $block) : ?>
                <li>
                    <a href="<?= BASE_PATH ?>/admin/content/edit/<?= (int) $block['id'] ?>">
                        <strong><?= e(ucfirst($block['name'])) ?></strong>
                        <span class="muted"><?= e($about[$block['name']] ?? '') ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>
<?php require_once ADMIN_PARTS_DIR . '/footer.php';
