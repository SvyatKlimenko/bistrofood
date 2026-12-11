<?php
$fields = json_decode($block['content'], true) ?: [];
$links = $fields['links'] ?? [];
$panelTitle = 'Header menu';
require_once ADMIN_PARTS_DIR . '/header.php';

$row = static function (string $key, string $title = '', string $hash = ''): string {
    ob_start(); ?>
    <div class="link-row js-links-item">
        <div class="field">
            <label for="link_title_<?= e($key) ?>">Label</label>
            <input type="text" name="links[<?= e($key) ?>][title]" class="form-control" id="link_title_<?= e($key) ?>"
                   value="<?= e($title) ?>" required>
        </div>
        <div class="field">
            <label for="link_<?= e($key) ?>">Target</label>
            <input type="text" name="links[<?= e($key) ?>][hash]" class="form-control" id="link_<?= e($key) ?>"
                   value="<?= e($hash) ?>" placeholder="#about or /cart" pattern="(#[\w\-]*|\/[\w\-\/]*)" required>
        </div>
        <button type="button" class="chip-button chip-button--danger js-remove-link">Remove</button>
    </div>
    <?php return ob_get_clean();
};
?>
    <div class="panel-head">
        <div>
            <p class="eyebrow"><a href="<?= BASE_PATH ?>/admin/content">Site texts</a></p>
            <h1 class="panel-title"><?= e($panelTitle) ?></h1>
            <p class="panel-lead">Links in the site header. A target is a section on the home page (#menu) or a page (/cart).</p>
        </div>
    </div>

    <form class="panel-card panel-form" action="<?= url('/') ?>" method="POST">
        <?= csrfField() ?>
        <input type="hidden" name="type" value="edit_content">
        <input type="hidden" name="content_id" value="<?= (int) $block['id'] ?>">
        <input type="hidden" name="content_name" value="<?= e($block['name']) ?>">

        <div class="link-rows js-links-wrapper" data-last-key="<?= $links ? (int) array_key_last($links) : 0 ?>">
            <?php foreach ($links as $order => $link) {
                echo $row((string) $order, (string) ($link['title'] ?? ''), (string) ($link['hash'] ?? ''));
            } ?>
        </div>
        <template id="link-row-template"><?= $row('__KEY__') ?></template>

        <div class="panel-form__actions">
            <button type="button" class="btn btn--outline js-add-link">Add a link</button>
            <button type="submit" class="btn btn--primary">Save menu</button>
        </div>
    </form>
<?php require_once ADMIN_PARTS_DIR . '/footer.php';
