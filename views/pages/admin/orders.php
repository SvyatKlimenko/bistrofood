<?php
$panelTitle = 'Orders';
require_once ADMIN_PARTS_DIR . '/header.php';
$filter = filter_input(INPUT_GET, 'status');
$filter = is_string($filter) && array_key_exists($filter, ORDER_STATUSES) ? $filter : null;
$counts = orderStatusCounts();
$orders = ordersList($filter, 100);
$next = ['new' => 'preparing', 'preparing' => 'ready', 'ready' => 'completed'];
$nextLabel = ['new' => 'Start preparing', 'preparing' => 'Mark ready', 'ready' => 'Complete'];
?>
    <div class="panel-head">
        <div>
            <p class="eyebrow">Kitchen</p>
            <h1 class="panel-title">Orders</h1>
            <p class="panel-lead">Move an order along as the kitchen works on it. Guests see the status in their account.</p>
        </div>
    </div>

    <nav class="status-tabs" aria-label="Filter orders by status">
        <a href="<?= BASE_PATH ?>/admin/orders" <?= $filter === null ? 'aria-current="page"' : '' ?>>All <span><?= array_sum($counts) ?></span></a>
        <?php foreach (ORDER_STATUSES as $key => $label) : ?>
            <a href="<?= BASE_PATH ?>/admin/orders?status=<?= e($key) ?>" <?= $filter === $key ? 'aria-current="page"' : '' ?>>
                <i class="dot dot--<?= e($key) ?>" aria-hidden="true"></i><?= e($label) ?> <span><?= $counts[$key] ?></span>
            </a>
        <?php endforeach; ?>
    </nav>

    <section class="panel-card" aria-label="Orders">
        <?php if (!$orders) : ?>
            <p class="panel-empty">No orders here.</p>
        <?php else : ?>
            <div class="table-wrap">
                <table class="panel-table panel-table--stack">
                    <thead>
                    <tr>
                        <th scope="col">Order</th>
                        <th scope="col">Customer</th>
                        <th scope="col">Placed</th>
                        <th scope="col" class="num">Items</th>
                        <th scope="col" class="num">Total</th>
                        <th scope="col">Status</th>
                        <th scope="col"><span class="visually-hidden">Next step</span></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($orders as $order) :
                        $id = (int) $order['id'];
                        $status = $order['status']; ?>
                        <tr>
                            <td data-label="Order"><strong>#<?= $id ?></strong></td>
                            <td data-label="Customer">
                                <span class="cell-stack">
                                    <?= e(trim(($order['name'] ?? '') . ' ' . ($order['surname'] ?? '')) ?: 'Deleted user') ?>
                                    <small class="muted"><?= e($order['email'] ?? '') ?></small>
                                </span>
                            </td>
                            <td data-label="Placed"><?= e(relativeTime($order['created_at'])) ?></td>
                            <td data-label="Items" class="num"><?= (int) $order['items'] ?></td>
                            <td data-label="Total" class="num">$<?= e(number_format((float) $order['total'], 2)) ?></td>
                            <td data-label="Status"><span class="badge-status badge-status--<?= e($status) ?>"><?= e(ORDER_STATUSES[$status] ?? $status) ?></span></td>
                            <td class="num">
                                <?php if (isset($next[$status])) : ?>
                                    <form action="<?= url('/') ?>" method="POST" class="inline-form">
                                        <?= csrfField() ?>
                                        <input type="hidden" name="type" value="order_status">
                                        <input type="hidden" name="id" value="<?= $id ?>">
                                        <input type="hidden" name="status" value="<?= e($next[$status]) ?>">
                                        <button class="chip-button" type="submit"><?= e($nextLabel[$status]) ?></button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
<?php require_once ADMIN_PARTS_DIR . '/footer.php';
