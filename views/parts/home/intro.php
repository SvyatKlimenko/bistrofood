<section id="home" class="hero">
    <div class="container">
        <div class="swiper-container js-intro-slider hero__slider">
            <div class="swiper-wrapper">
                <?php foreach ($banner['banner_slider'] as $row) : ?>
                    <div class="swiper-slide hero__slide">
                        <div class="hero__text">
                            <?php if (!empty($row['subtitle'])): ?>
                                <p class="eyebrow"><?= e($row['subtitle']) ?></p>
                            <?php endif; ?>
                            <?php if (!empty($row['title'])): ?>
                                <h1 class="hero__title"><?= e($row['title']) ?></h1>
                            <?php endif; ?>
                            <?php if (!empty($row['description'])): ?>
                                <p class="hero__lead"><?= e($row['description']) ?></p>
                            <?php endif; ?>
                            <div class="hero__actions">
                                <a href="#catalog" class="btn btn--primary">Order online</a>
                                <a href="#contact-us" class="btn btn--outline">Book a table</a>
                            </div>
                        </div>
                        <?php if (!empty($row['image']['source'])): ?>
                            <div class="hero__media">
                                <picture>
                                    <?php showImageSrc($row['image']['image_type'], $row['image']['source']); ?>
                                    <img src="<?= e(IMAGES_URI . $row['image']['source']['mobile']) ?>"
                                         alt="<?= e($row['image']['alt']) ?>">
                                </picture>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="swiper-pagination hero__pagination"></div>
        </div>
    </div>
</section>
