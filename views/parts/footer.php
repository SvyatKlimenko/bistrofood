<?php
$footer = $mainFields['footer']['info'] ?? [];
$newsletter = $mainFields['footer']['newsletter'] ?? [];
?>
</main>

<?php if (!empty($footer)): ?>
    <footer class="site-footer">
        <div class="container">
            <?php if (!empty($newsletter)) : ?>
                <section class="newsletter" id="newsletter" aria-labelledby="newsletterTitle">
                    <div>
                        <h2 class="newsletter__title" id="newsletterTitle"><?= e($newsletter['title']) ?></h2>
                        <p class="newsletter__text"><?= e($newsletter['subtitle']) ?></p>
                    </div>
                    <form class="newsletter__form" action="<?= url('/') ?>" method="POST">
                        <?= csrfField() ?>
                        <input type="hidden" name="type" value="subscribe">
                        <label class="visually-hidden" for="email-field">Email</label>
                        <input type="email" id="email-field" name="email" required autocomplete="email"
                               placeholder="<?= e($newsletter['field_placeholder']) ?>"
                               class="form-control">
                        <button type="submit" class="btn btn--accent"><?= e($newsletter['button_text']) ?></button>
                    </form>
                </section>
            <?php endif; ?>

            <div class="site-footer__grid">
                <div>
                    <p class="site-footer__brand">Bistro Food</p>
                    <p class="site-footer__muted">Seasonal plates, made to order.</p>
                </div>
                <?php if (!empty($footer['contacts'])) : ?>
                    <div>
                        <h3 class="site-footer__heading"><?= e($footer['contacts']['title']) ?></h3>
                        <p><?= e($footer['contacts']['address']) ?></p>
                        <p><?= e($footer['contacts']['phone']) ?></p>
                    </div>
                <?php endif;
                if (!empty($footer['working_hours'])) : ?>
                    <div>
                        <h3 class="site-footer__heading"><?= e($footer['working_hours']['title']) ?></h3>
                        <dl class="hours">
                            <?php foreach ($footer['working_hours'] as $row) :
                                if (!is_array($row)) continue; ?>
                                <div class="hours__row">
                                    <dt><?= e($row['name']) ?></dt>
                                    <dd><?= e($row['hours']) ?></dd>
                                </div>
                            <?php endforeach; ?>
                        </dl>
                    </div>
                <?php endif;
                if (!empty($socials['links'])) : ?>
                    <div>
                        <h3 class="site-footer__heading"><?= e($socials['title']) ?></h3>
                        <ul class="footer-links">
                            <?php foreach ($socials['links'] as $link) : ?>
                                <li>
                                    <a href="<?= e($link['url']) ?>" rel="noopener" target="_blank"><?= e($link['label']) ?></a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
            </div>
            <?php if (!empty($footer['copyright'])) : ?>
                <p class="site-footer__copy"><?= e($footer['copyright']) ?></p>
            <?php endif ?>
        </div>
    </footer>
<?php endif ?>

<?php include_once PARTS_DIR . "/modals/buy_product.php"; ?>

<script src="<?= ASSETS_URI ?>/vendor/bootstrap/bootstrap.bundle.min.js"></script>
<script src="<?= ASSETS_URI ?>/js/scripts.min.js"></script>
</body>
</html>
