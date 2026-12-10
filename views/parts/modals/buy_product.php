<?php
$additions = dbSelect(Tables::Products, columns: 'id, name, quantity, price', condition: 'is_main = FALSE AND quantity > 0', order: 'price');
?>


<div class="modal fade" id="buyProduct" tabindex="-1" aria-labelledby="buyProductTitle" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= url('/') ?>" method="POST" id="buyForm">
<?= csrfField() ?>
                <input type="hidden" name="type" value="add_to_cart">
                <input type="hidden" name="product_id" id="productIdField">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="buyProductTitle">Add to order</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="container">
                        <div class="row product-row__header">
                            <div class="col-6 col-md-4 d-flex align-items-center"><b>Product name</b></div>
                            <div class="col-6 col-md-3 d-flex align-items-center"><b>Single price</b></div>
                            <div class="col-6 col-md-3 d-flex align-items-center"><b>Quantity</b></div>
                            <div class="col-6 col-md-2 d-flex align-items-center"><b>Total</b></div>
                        </div>
                        <hr>
                        <div class="row product-row__body">
                            <div class="col-6 col-md-4 d-flex align-items-center js-product-name"></div>
                            <div class="col-6 col-md-3 d-flex align-items-center js-product-price"></div>
                            <div class="col-6 col-md-3 d-flex align-items-center ">
                                <input type="number" name="quantity"
                                       class="js-product-quantity quantity-field form-control" min="1" max="99" value="1" aria-label="Quantity">
                            </div>
                            <div class="col-6 col-md-2 d-flex align-items-center js-product-total"></div>
                        </div>
                        <div class="row pt-3 flex-column flex-md-row">
                            <h3 class="h6 mb-3">Extras</h3>
                            <?php foreach ($additions as $product) : ?>
                                <div class="additional-item col-md-4">
                                    <div class="form-check form-switch">
                                        <label class="form-check-label h6"
                                               for="additional-<?= e($product['id']) ?>">
                                            <?= e($product['name']) ?>
                                        </label>
                                        <input type="checkbox"
                                               class="form-check-input additional-toggle"
                                               role="switch"
                                               name="additions[]"
                                               value="<?= e($product['id']) ?>"
                                               id="additional-<?= e($product['id']) ?>"
                                               >
                                    </div>
                                    <div class="input-group mb-3">

                                        <div class="input-group-text">
                                            $<span class="additional-price"><?= e(number_format((float) $product['price'], 2)) ?></span>
                                        </div>
                                        <input type="number" disabled class="form-control additional-qty additional-qty-id-<?= e($product['id']) ?>"
                                               aria-label="Quantity of <?= e($product['name']) ?>" name="additions_qty[]" min="1"
                                               value=""
                                               max="<?= e($product['quantity']) ?>">
                                        <span class="input-group-text additional-total"></span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <div class="modal-footer d-flex flex-column align-items-end">
                    <p class="h5 mb-2" aria-live="polite">Total: $<span class="final-price">0.00</span></p>
                    <button type="submit" class="btn btn--primary">Add to cart</button>
                </div>
            </form>
        </div>
    </div>
</div>