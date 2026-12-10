<section id="about-us" class="section about">
    <div class="container">
        <div class="split">
            <?php if (!empty($about['image'])) : ?>
                <div class="split__media about__media">
                    <img src="<?= e(IMAGES_URI . $about['image']['url']) ?>"
                         alt="<?= e($about['image']['alt']) ?>" loading="lazy">
                </div>
            <?php endif; ?>
            <div class="split__text">
                <p class="eyebrow"><?= e($about['subtitle'] ?? '') ?></p>
                <h2 class="section-title"><?= e($about['title'] ?? '') ?></h2>
                <p class="section-lead"><?= e($about['description'] ?? '') ?></p>
                <?php if (!empty($about['button'])): ?>
                    <a href="<?= e($about['button']['url']) ?>" class="link-arrow"><?= e($about['button']['text']) ?></a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
