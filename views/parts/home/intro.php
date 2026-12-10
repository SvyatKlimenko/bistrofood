<section id="home" class="hero">
    <div class="container">
        <div class="swiper-container js-intro-slider hero__slider">
            <div class="swiper-wrapper">
                <?php $slideIndex = 0;
                foreach ($banner['banner_slider'] as $row) :
                    // Only the first slide carries the page's h1.
                    $titleTag = $slideIndex === 0 ? 'h1' : 'p'; ?>
                    <div class="swiper-slide hero__slide">
                        <div class="hero__text">
                            <?php if (!empty($row['subtitle'])): ?>
                                <p class="eyebrow"><?= e($row['subtitle']) ?></p>
                            <?php endif; ?>
                            <?php if (!empty($row['title'])): ?>
                                <<?= $titleTag ?> class="hero__title h1"><?= e($row['title']) ?></<?= $titleTag ?>>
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
                                    <?php // The card is at most ~640px wide, so the 1440px file is plenty for any screen. ?>
                                    <source media="(min-width: 480px)" srcset="<?= e(IMAGES_URI . ($row['image']['source']['laptop'] ?? $row['image']['source']['mobile'])) ?>">
                                    <img src="<?= e(IMAGES_URI . $row['image']['source']['mobile']) ?>"
                                         alt="<?= e($row['image']['alt']) ?>" width="1440" height="810"
                                         <?= $slideIndex === 0 ? 'fetchpriority="high"' : 'loading="lazy"' ?>>
                                </picture>
                            </div>
                        <?php endif; ?>
                    </div>
                    <?php $slideIndex++;
                endforeach; ?>
            </div>
            <div class="hero__controls">
                <div class="swiper-pagination hero__pagination"></div>
            </div>
        </div>
    </div>
</section>
