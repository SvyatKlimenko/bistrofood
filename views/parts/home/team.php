<section id="team" class="section team">
    <div class="container">
        <div class="split split--reverse">
            <?php if (!empty($team['chef_image'])): ?>
                <div class="split__media team__media">
                    <img src="<?= e(IMAGES_URI . $team['chef_image']['url']) ?>"
                         alt="<?= e($team['chef_image']['alt'] ?? '') ?>" loading="lazy">
                </div>
            <?php endif; ?>
            <div class="split__text">
                <p class="eyebrow"><?= e($team['subtitle'] ?? '') ?></p>
                <h2 class="section-title"><?= e($team['title'] ?? '') ?></h2>
                <p class="section-lead team__text"><?= e(str_replace(['\\r\\n', '\r\n'], ' ', $team['description'] ?? '')) ?></p>
                <div class="team__chef">
                    <div>
                        <p class="team__name"><?= e($team['chief_name'] ?? '') ?></p>
                        <p class="team__role"><?= e($team['position'] ?? '') ?></p>
                    </div>
                    <?php if (!empty($team['signature'])): ?>
                        <img class="team__signature" src="<?= e(IMAGES_URI . $team['signature']['url']) ?>"
                             alt="<?= e($team['signature']['alt'] ?? '') ?>" loading="lazy">
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
