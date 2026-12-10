<?php if (!empty($_SESSION['notify'])): ?>
    <div class="alert notification alert-<?= e($_SESSION['notify']['class']) ?>" role="alert"><?= e($_SESSION['notify']['text'] ?? '') ?></div>
    <?php
    unset($_SESSION['notify']);
endif;
