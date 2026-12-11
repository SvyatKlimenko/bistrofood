<?php
$panelTitle = 'Order #' . (int) $order['id'];
require_once ACCOUNT_PARTS_DIR . '/header.php';
?>
    <div class="panel-head">
        <div>
            <p class="eyebrow"><a href="<?= BASE_PATH ?>/account/orders">My orders</a></p>
            <h1 class="panel-title"><?= e($panelTitle) ?></h1>
            <p class="panel-lead">Placed <?= e(date('l, j F Y \a\t H:i', strtotime($order['created_at']))) ?></p>
        </div>
    </div>

    <section class="panel-card receipt" aria-label="Order items">
        <ul class="order-lines order-lines--large">
            <?php foreach ($products as $item) :
                if (!is_array($item)) continue; ?>
                <li>
                    <span><?= (int) $item['quantity'] ?> × <?= e($item['name'] ?? 'Removed dish') ?></span>
                    <span>$<?= e(number_format((float) $item['single_price'] * (int) $item['quantity'], 2)) ?></span>
                </li>
                <?php foreach (json_decode((string) $item['additions'], true) ?: [] as $addition) : ?>
                    <li class="order-lines__extra">
                        <span>+ <?= (int) $addition['quantity'] ?> × <?= e($addition['name']) ?></span>
                        <span>$<?= e(number_format((float) $addition['total'], 2)) ?></span>
                    </li>
                <?php endforeach;
            endforeach; ?>
        </ul>
        <p class="receipt__total"><span>Total</span><strong>$<?= e(number_format((float) $order['total'], 2)) ?></strong></p>
    </section>
<?php require_once ACCOUNT_PARTS_DIR . '/footer.php';
