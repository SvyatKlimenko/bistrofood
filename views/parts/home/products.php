<?php
$productsDB = dbSelect(Tables::Products, condition: "is_main = TRUE AND quantity > 0");
$categories = array_values(array_unique(array_filter(array_column($productsDB ?: [], 'category'))));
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

        <?php if (!empty($productsDB)): ?>
            <?php if (count($categories) > 1): ?>
                <div class="menu__tabs js-menu-tabs" role="toolbar" aria-label="Filter the menu" hidden>
                    <button type="button" class="menu__tab is-active" data-filter="" aria-pressed="true">All dishes</button>
                    <?php foreach ($categories as $category): ?>
                        <button type="button" class="menu__tab" data-filter="<?= e($category) ?>" aria-pressed="false"><?= e($category) ?></button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <div class="menu__grid js-menu-grid" aria-live="polite">
                <?php foreach ($productsDB as $product) : ?>
                    <article class="dish" data-category="<?= e($product['category'] ?? '') ?>">
                        <div class="dish__media">
                            <?php if (!empty($product['category'])): ?>
                                <span class="dish__tag"><?= e($product['category']) ?></span>
                            <?php endif; ?>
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
