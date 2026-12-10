<section id="reviews" class="section reviews">
    <div class="container">
        <div class="section-head section-head--center">
            <p class="eyebrow">Reviews</p>
            <h2 class="section-title"><?= e($reviews['subtitle'] ?? 'What guests say') ?></h2>
            <?php if (!empty($reviews['description'])): ?>
                <p class="section-lead"><?= e($reviews['description']) ?></p>
            <?php endif; ?>
        </div>
        <?php if (!empty($reviews['slider'])) : ?>
            <div class="swiper reviews__slider js-testimonials-slider">
                <div class="swiper-wrapper">
                    <?php foreach ($reviews['slider'] as $slide) : ?>
                        <div class="swiper-slide">
                            <figure class="review">
                                <blockquote class="review__text"><?= e(trim($slide['text'] ?? '', '“” ')) ?></blockquote>
                                <figcaption class="review__author">
                                    <img class="review__avatar" src="<?= e(IMAGES_URI . $slide['thumbnails_url']) ?>"
                                         alt="" loading="lazy">
                                    <span>
                                        <span class="review__name"><?= e($slide['name'] ?? '') ?></span>
                                        <span class="review__role"><?= e($slide['position'] ?? '') ?></span>
                                    </span>
                                </figcaption>
                            </figure>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="reviews__nav">
                    <button type="button" class="swiper-button-prev reviews__arrow" aria-label="Previous review">
                        <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path d="M15 5l-7 7 7 7" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                    <div class="swiper-pagination js-testimonials-slider-pagination"></div>
                    <button type="button" class="swiper-button-next reviews__arrow" aria-label="Next review">
                        <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path d="M9 5l7 7-7 7" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
