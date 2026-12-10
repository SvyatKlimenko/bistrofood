<?php
$productsDB = dbSelect(Tables::Products, condition: "is_main = TRUE");
?>
<section id="catalog" class="section menu">
    <div class="container">
        <div class="section-head">
            <div>
                <h2 class="section-title"><?= e($products['title'] ?? 'Explore our menu') ?></h2>
                <?php if (!empty($products['description'])): ?>
                    <p class="section-lead"><?= e($products['description']) ?></p>
                <?php endif; ?>
            </div>
        </div>
        <div class="menu__tabs" aria-hidden="true">
            <span class="menu__tab is-active">Mains</span>
            <span class="menu__tab">Salads</span>
            <span class="menu__tab">Desserts</span>
            <span class="menu__tab">Drinks</span>
        </div>

        <?php if (!empty($productsDB)): ?>
            <div class="menu__grid">
                <?php foreach ($productsDB as $product) : ?>
                    <article class="dish">
                        <div class="dish__media">
                            <img src="<?= e(productImageUrl($product['image_url'])) ?>"
                                 alt="<?= e($product['name'] ?? '') ?>" loading="lazy">
                        </div>
                        <div class="dish__body">
                            <h3 class="dish__title"><?= e($product['name'] ?? '') ?></h3>
                            <?php if (!empty($product['description'])): ?>
                                <p class="dish__text"><?= e($product['description']) ?></p>
                            <?php endif; ?>
                            <div class="dish__footer">
                                <span class="dish__price">$<?= e($product['price'] ?? '') ?></span>
                                <button type="button" class="btn btn--accent btn--sm product js-modal-btn"
                                        data-bs-toggle="modal"
                                        data-bs-target="#buyProduct"
                                        data-id="<?= e($product['id']) ?>"
                                        data-qty="<?= e($product['quantity']) ?>"
                                        data-name="<?= e($product['name']) ?>"
                                        data-price="<?= e($product['price']) ?>">
                                    <span aria-hidden="true">+</span> Add to order
                                </button>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="section-lead">There are no dishes yet.</p>
        <?php endif; ?>
    </div>
</section>
