<?php
$panelTitle = 'My orders';
require_once ACCOUNT_PARTS_DIR . '/header.php';
?>
    <div class="panel-head">
        <div>
            <p class="eyebrow">Your account</p>
            <h1 class="panel-title">Hello, <?= e($userInfo['name'] ?? '') ?></h1>
        </div>
        <a class="btn btn--primary" href="<?= BASE_PATH ?>/#catalog">Order more</a>
    </div>

    <ul class="stats" aria-label="Account">
        <li class="stat">
            <span class="stat__label">Demo balance</span>
            <strong class="stat__value">$<?= e(number_format((float) $userInfo['balance'], 2)) ?></strong>
        </li>
        <li class="stat">
            <span class="stat__label">Orders</span>
            <strong class="stat__value"><?= count($orders) ?></strong>
        </li>
    </ul>

    <section class="panel-card" aria-labelledby="orders-title">
        <h2 class="panel-card__title" id="orders-title">Order history</h2>
        <?php if (!$orders) : ?>
            <p class="panel-empty">No orders yet. Pick something from the <a href="<?= BASE_PATH ?>/#catalog">menu</a>.</p>
        <?php else : ?>
            <div class="table-wrap">
                <table class="panel-table">
                    <thead>
                    <tr>
                        <th scope="col">Order</th>
                        <th scope="col">Placed</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="num">Total</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($orders as $order) : ?>
                        <tr>
                            <td class="nowrap"><a href="<?= BASE_PATH ?>/account/orders/<?= (int) $order['id'] ?>">Order #<?= (int) $order['id'] ?></a></td>
                            <td class="nowrap"><?= e(date('j M Y, H:i', strtotime($order['created_at']))) ?></td>
                            <td><span class="badge-status badge-status--<?= e($order['status'] ?? 'new') ?>"><?= e(ORDER_STATUSES[$order['status'] ?? 'new'] ?? '') ?></span></td>
                            <td class="num">$<?= e(number_format((float) $order['total'], 2)) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
<?php require_once ACCOUNT_PARTS_DIR . '/footer.php';
