<?php
$panelTitle = 'Overview';
require_once ADMIN_PARTS_DIR . '/header.php';
$stats = adminStats();
$orders = latestOrders(8);
$upcoming = reservationsList(true, 5);
?>
    <div class="panel-head">
        <div>
            <p class="eyebrow">Staff</p>
            <h1 class="panel-title">Good to see you, <?= e(getUserById(userId())['name'] ?? 'chef') ?></h1>
        </div>
        <a class="btn btn--primary" href="<?= BASE_PATH ?>/admin/products/create">Add a dish</a>
    </div>

    <ul class="stats" aria-label="Key numbers">
        <li class="stat">
            <span class="stat__label">Orders</span>
            <strong class="stat__value"><?= $stats['orders'] ?></strong>
        </li>
        <li class="stat">
            <span class="stat__label">Revenue</span>
            <strong class="stat__value">$<?= e(number_format($stats['revenue'], 2)) ?></strong>
        </li>
        <li class="stat">
            <span class="stat__label">Upcoming bookings</span>
            <strong class="stat__value"><?= $stats['upcoming'] ?></strong>
        </li>
        <li class="stat">
            <span class="stat__label">Newsletter</span>
            <strong class="stat__value"><?= $stats['subscribers'] ?></strong>
        </li>
    </ul>

    <div class="panel-grid">
        <section class="panel-card" aria-labelledby="orders-title">
            <div class="panel-card__head">
                <h2 class="panel-card__title" id="orders-title">Latest orders</h2>
            </div>
            <?php if (!$orders) : ?>
                <p class="panel-empty">No orders yet.</p>
            <?php else : ?>
                <div class="table-wrap">
                    <table class="panel-table">
                        <thead>
                        <tr>
                            <th scope="col">Order</th>
                            <th scope="col">Customer</th>
                            <th scope="col" class="hide-sm">Placed</th>
                            <th scope="col" class="num">Total</th>
                            <th scope="col"><span class="visually-hidden">Details</span></th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($orders as $item) :
                            $id = (int) $item['id'];
                            $lines = productsByOrder($id); ?>
                            <tr>
                                <td>#<?= $id ?></td>
                                <td><?= e(trim(($item['name'] ?? '') . ' ' . ($item['surname'] ?? '')) ?: 'Deleted user') ?></td>
                                <td class="hide-sm"><?= e(date('j M Y, H:i', strtotime($item['created_at']))) ?></td>
                                <td class="num">$<?= e(number_format((float) $item['total'], 2)) ?></td>
                                <td class="num">
                                    <button class="link-button" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#order-<?= $id ?>" aria-expanded="false" aria-controls="order-<?= $id ?>">
                                        Items
                                    </button>
                                </td>
                            </tr>
                            <tr class="collapse panel-table__detail" id="order-<?= $id ?>">
                                <td colspan="5">
                                    <ul class="order-lines">
                                        <?php foreach ($lines as $line) : ?>
                                            <li>
                                                <span><?= (int) $line['quantity'] ?> × <?= e($line['name'] ?? 'Removed dish') ?></span>
                                                <span>$<?= e(number_format((float) $line['single_price'] * (int) $line['quantity'], 2)) ?></span>
                                            </li>
                                            <?php foreach (json_decode((string) $line['additions'], true) ?: [] as $addition) : ?>
                                                <li class="order-lines__extra">
                                                    <span>+ <?= (int) $addition['quantity'] ?> × <?= e($addition['name']) ?></span>
                                                    <span>$<?= e(number_format((float) $addition['total'], 2)) ?></span>
                                                </li>
                                            <?php endforeach;
                                        endforeach; ?>
                                    </ul>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>

        <section class="panel-card" aria-labelledby="bookings-title">
            <div class="panel-card__head">
                <h2 class="panel-card__title" id="bookings-title">Next bookings</h2>
                <a href="<?= BASE_PATH ?>/admin/reservations">All</a>
            </div>
            <?php if (!$upcoming) : ?>
                <p class="panel-empty">No upcoming bookings. Requests from the “Book a table” form appear here.</p>
            <?php else : ?>
                <ul class="booking-list">
                    <?php foreach ($upcoming as $r) : ?>
                        <li>
                            <span class="booking-list__when"><?= e(date('D j M', strtotime($r['reserved_for']))) ?>
                                <strong><?= e(date('H:i', strtotime($r['reserved_for']))) ?></strong></span>
                            <span><?= e($r['name']) ?> · <?= (int) $r['guests'] ?> guests</span>
                            <span class="badge-status badge-status--<?= e($r['status']) ?>"><?= e(ucfirst($r['status'])) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>
    </div>
<?php require_once ADMIN_PARTS_DIR . '/footer.php';
