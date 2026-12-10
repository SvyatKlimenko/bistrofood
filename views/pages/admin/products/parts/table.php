<table class="table table-string-columns admin-table">
    <thead>
    <tr>
        <th>#</th>
        <th>Name</th>
        <th>Price</th>
        <th>Quantity</th>
        <th>Actions</th>
        <th>Image</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($products as $number => $product) : ?>
        <tr>
            <td><?= $number + 1 ?></td>
            <td><?= e($product['name']) ?></td>
            <td><?= e($product['price']) ?></td>
            <td><?= e($product['quantity']) ?></td>
            <td>
                <form action="<?= url('/') ?>" method="POST">
<?= csrfField() ?>
                    <input type="hidden" name="type" value="remove_product">
                    <input type="hidden" name="product_id" value="<?= e($product['id']) ?>">
                    <div class="btn-group">
                        <a class="btn admin-product-btn btn-info" href="<?= BASE_PATH ?>/admin/products/edit?id=<?= e($product['id']) ?>">
                            <?= svgIcon('edit.svg') ?>
                        </a>
                        <button type="submit"
                                class="btn admin-product-btn btn-danger"><?= svgIcon('delete.svg') ?></button>
                    </div>
                </form>
            </td>
            <?php
            if (!empty($product['image_url']) && productImageExists($product['image_url'])):?>
            <td>
                <div class="text-center">
                    <img src="<?= e(productImageUrl($product['image_url'])) ?>" class="rounded img-thumbnail" alt="Image" style="width: 150px;height: 150px">
                </div>
            </td>
            <?php endif; ?>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>