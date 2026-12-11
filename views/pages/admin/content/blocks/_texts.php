<?php
/**
 * Editor for any content block: every text value of the block's JSON gets a
 * field. Image paths and other technical values are left out on purpose.
 *
 * @var array $block
 */
$panelTitle = ucfirst($block['name']);
require_once ADMIN_PARTS_DIR . '/header.php';
$texts = contentTextFields(json_decode($block['content'], true) ?: []);
?>
    <div class="panel-head">
        <div>
            <p class="eyebrow"><a href="<?= BASE_PATH ?>/admin/content">Site texts</a></p>
            <h1 class="panel-title"><?= e($panelTitle) ?></h1>
        </div>
    </div>

    <form class="panel-card panel-form" action="<?= url('/') ?>" method="POST">
        <?= csrfField() ?>
        <input type="hidden" name="type" value="edit_content">
        <input type="hidden" name="content_id" value="<?= (int) $block['id'] ?>">
        <input type="hidden" name="content_name" value="<?= e($block['name']) ?>">

        <?php if (!$texts) : ?>
            <p class="panel-empty">This block has no texts to edit.</p>
        <?php endif;
        foreach ($texts as $path => $value) :
            $id = 'f-' . md5($path);
            $long = mb_strlen($value) > 70; ?>
            <div class="field">
                <label for="<?= $id ?>"><?= e(contentFieldLabel($path)) ?></label>
                <?php if ($long) : ?>
                    <textarea class="form-control" id="<?= $id ?>" name="texts[<?= e($path) ?>]" rows="3"><?= e($value) ?></textarea>
                <?php else : ?>
                    <input class="form-control" id="<?= $id ?>" name="texts[<?= e($path) ?>]" value="<?= e($value) ?>">
                <?php endif; ?>
            </div>
        <?php endforeach; ?>

        <div class="panel-form__actions">
            <button type="submit" class="btn btn--primary">Save</button>
            <a class="btn btn--outline" href="<?= BASE_PATH ?>/admin/content">Back</a>
        </div>
    </form>
<?php require_once ADMIN_PARTS_DIR . '/footer.php';
