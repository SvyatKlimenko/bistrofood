<?php
$editMode = getUrl() === 'admin/products/edit';
$panelTitle = $editMode ? 'Edit dish' : 'Add a dish';
if ($editMode) {
    extract(formSessionData('edit_product'));
    $id = (int) filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    $fields = getProductById($id);
    conditionRedirect(!$fields, '/admin/products');
} else {
    extract(formSessionData('create_product'));
}
require_once ADMIN_PARTS_DIR . '/header.php';
$hasImage = $editMode && !empty($fields['image_url']) && productImageExists($fields['image_url']);
?>
    <div class="panel-head">
        <div>
            <p class="eyebrow"><a href="<?= BASE_PATH ?>/admin/products">Menu</a></p>
            <h1 class="panel-title"><?= e($panelTitle) ?></h1>
        </div>
    </div>

    <form class="panel-card panel-form" action="<?= url('/') ?>" method="POST" enctype="multipart/form-data">
        <?= csrfField() ?>
        <input type="hidden" name="type" value="<?= $editMode ? 'edit_product' : 'create_product' ?>">
        <input type="hidden" name="MAX_FILE_SIZE" value="<?= MAX_UPLOAD_BYTES ?>">
        <?php if ($editMode) : ?>
            <input type="hidden" name="id" value="<?= (int) $id ?>">
        <?php endif; ?>

        <div class="panel-form__grid">
            <div class="panel-form__main">
                <div class="field">
                    <label for="name">Name</label>
                    <input type="text" name="name" class="form-control" id="name" required maxlength="100"
                           value="<?= e($fields['name'] ?? '') ?>">
                    <?= formError($errors['name'] ?? null) ?>
                </div>

                <div class="field">
                    <label for="description">Description</label>
                    <textarea name="description" id="description" class="form-control" rows="4"
                              placeholder="One or two lines that make people hungry"><?= e($fields['description'] ?? '') ?></textarea>
                </div>

                <div class="panel-form__row">
                    <div class="field">
                        <label for="price">Price, $</label>
                        <input type="number" min="0.1" step="0.1" name="price" class="form-control" id="price" required
                               value="<?= e($fields['price'] ?? '') ?>">
                        <?= formError($errors['price'] ?? null) ?>
                    </div>
                    <div class="field">
                        <label for="quantity">In stock</label>
                        <input type="number" min="0" step="1" name="quantity" class="form-control" id="quantity" required
                               value="<?= e($fields['quantity'] ?? 10) ?>">
                        <?= formError($errors['quantity'] ?? null) ?>
                    </div>
                </div>

                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_main" value="1" role="switch"
                           id="isMain" <?= ($fields['is_main'] ?? 1) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="isMain">Show as a dish on the menu (off: an extra, like a sauce)</label>
                </div>
            </div>

            <div class="panel-form__side">
                <span class="field__label" id="photo-label">Photo</span>
                <?php if ($hasImage) : ?>
                    <img class="panel-form__current" src="<?= e(productImageUrl($fields['image_url'])) ?>" alt="Current photo">
                <?php endif; ?>
                <label class="upload" for="formFile">
                    <span><?= $hasImage ? 'Replace photo' : 'Choose a photo' ?></span>
                    <small>JPEG or PNG, up to <?= (int) (MAX_UPLOAD_BYTES / 1048576) ?> MB</small>
                </label>
                <input class="visually-hidden" type="file" name="image" id="formFile" aria-labelledby="photo-label"
                       accept="image/jpeg, image/png" <?= $editMode ? '' : 'required' ?>>
                <div class="image-preview js-image-preview" aria-live="polite"></div>
                <?= formError($errors['image'] ?? null) ?>
            </div>
        </div>

        <div class="panel-form__actions">
            <button type="submit" class="btn btn--primary"><?= $editMode ? 'Save changes' : 'Add to menu' ?></button>
            <a class="btn btn--outline" href="<?= BASE_PATH ?>/admin/products">Cancel</a>
        </div>
    </form>
<?php require_once ADMIN_PARTS_DIR . '/footer.php';
