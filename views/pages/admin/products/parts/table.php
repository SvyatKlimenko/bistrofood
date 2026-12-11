<div class="table-wrap">
    <table class="panel-table panel-table--products">
        <thead>
        <tr>
            <th scope="col"><span class="visually-hidden">Photo</span></th>
            <th scope="col">Name</th>
            <th scope="col" class="num">Price</th>
            <th scope="col" class="num">In stock</th>
            <th scope="col"><span class="visually-hidden">Actions</span></th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($products as $product) :
            $hasImage = !empty($product['image_url']) && productImageExists($product['image_url']); ?>
            <tr>
                <td class="thumb-cell">
                    <?php if ($hasImage) : ?>
                        <img src="<?= e(productImageUrl($product['image_url'])) ?>" alt="" width="56" height="56" loading="lazy">
                    <?php else : ?>
                        <span class="thumb-placeholder" aria-hidden="true"></span>
                    <?php endif; ?>
                </td>
                <td>
                    <strong><?= e($product['name']) ?></strong>
                    <?php if (!empty($product['description'])) : ?>
                        <span class="muted d-block small hide-sm"><?= e(mb_strimwidth($product['description'], 0, 80, '…')) ?></span>
                    <?php endif; ?>
                </td>
                <td class="num">$<?= e(number_format((float) $product['price'], 2)) ?></td>
                <td class="num"><?= (int) $product['quantity'] ?></td>
                <td class="num">
                    <form class="inline-actions" action="<?= url('/') ?>" method="POST"
                          data-confirm="Delete “<?= e($product['name']) ?>” from the menu?">
                        <?= csrfField() ?>
                        <input type="hidden" name="type" value="remove_product">
                        <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                        <a class="chip-button" href="<?= BASE_PATH ?>/admin/products/edit?id=<?= (int) $product['id'] ?>">Edit</a>
                        <button type="submit" class="chip-button chip-button--danger">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
