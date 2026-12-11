<?php
$panelTitle = 'Overview';
require_once ADMIN_PARTS_DIR . '/header.php';
$stats = adminStats();
$orders = latestOrders(8);
$upcoming = reservationsList(true, 5);
$series = revenueByDay(14);
$top = topDishes(5);
$maxRevenue = max(1, max(array_column($series, 'revenue')));
$change = $stats['revenue_prev_week'] > 0 ? ($stats['revenue_week'] - $stats['revenue_prev_week']) / $stats['revenue_prev_week'] * 100 : null;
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
            <span class="stat__label">Revenue, last 7 days</span>
            <strong class="stat__value">$<?= e(number_format($stats['revenue_week'], 2)) ?></strong>
            <?php if ($change !== null) : ?>
                <span class="stat__trend stat__trend--<?= $change >= 0 ? 'up' : 'down' ?>"><?= $change >= 0 ? '▲' : '▼' ?> <?= e(number_format(abs($change), 0)) ?>% vs previous week</span>
            <?php endif; ?>
        </li>
        <li class="stat">
            <span class="stat__label">Open orders</span>
            <strong class="stat__value"><?= $stats['open_orders'] ?></strong>
            <a class="stat__link" href="<?= BASE_PATH ?>/admin/orders">Kitchen board →</a>
        </li>
        <li class="stat">
            <span class="stat__label">Upcoming bookings</span>
            <strong class="stat__value"><?= $stats['upcoming'] ?></strong>
            <a class="stat__link" href="<?= BASE_PATH ?>/admin/reservations">Reservations →</a>
        </li>
        <li class="stat">
            <span class="stat__label">Newsletter</span>
            <strong class="stat__value"><?= $stats['subscribers'] ?></strong>
            <span class="stat__trend">subscribers</span>
        </li>
    </ul>

    <div class="panel-grid panel-grid--chart">
        <section class="panel-card" aria-labelledby="sales-title">
            <div class="panel-card__head">
                <h2 class="panel-card__title" id="sales-title">Sales, last 14 days</h2>
                <span class="muted">$<?= e(number_format(array_sum(array_column($series, 'revenue')), 2)) ?> · <?= array_sum(array_column($series, 'orders')) ?> orders</span>
            </div>
            <ol class="bar-chart" aria-label="Revenue per day">
                <?php foreach ($series as $day => $point) :
                    $height = $point['revenue'] / $maxRevenue * 100; ?>
                    <li class="bar-chart__day<?= $day === date('Y-m-d') ? ' is-today' : '' ?>">
                        <span class="bar-chart__bar" style="--h: <?= e(number_format($height, 1, '.', '')) ?>%">
                            <span class="bar-chart__tip">$<?= e(number_format($point['revenue'], 0)) ?> · <?= $point['orders'] ?> orders</span>
                        </span>
                        <span class="bar-chart__label"><span><?= e(date('D', strtotime($day))[0]) ?></span><?= e(date('j', strtotime($day))) ?></span>
                        <span class="visually-hidden"><?= e(date('j M', strtotime($day))) ?>: $<?= e(number_format($point['revenue'], 2)) ?></span>
                    </li>
                <?php endforeach; ?>
            </ol>
        </section>

        <section class="panel-card" aria-labelledby="top-title">
            <div class="panel-card__head">
                <h2 class="panel-card__title" id="top-title">Best sellers</h2>
                <span class="muted">30 days</span>
            </div>
            <?php if (!$top) : ?>
                <p class="panel-empty">No sales yet.</p>
            <?php else : ?>
                <ol class="top-list">
                    <?php foreach ($top as $dish) : ?>
                        <li>
                            <img src="<?= e(productImageUrl($dish['image_url'])) ?>" alt="" width="44" height="44" loading="lazy">
                            <span class="top-list__name"><?= e($dish['name']) ?><small><?= (int) $dish['sold'] ?> sold</small></span>
                            <span class="top-list__value">$<?= e(number_format((float) $dish['revenue'], 0)) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ol>
            <?php endif; ?>
        </section>
    </div>

    <div class="panel-grid">
        <section class="panel-card" aria-labelledby="orders-title">
            <div class="panel-card__head">
                <h2 class="panel-card__title" id="orders-title">Latest orders</h2>
                <a href="<?= BASE_PATH ?>/admin/orders">All orders</a>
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
                            <th scope="col" class="num hide-sm">Total</th>
                            <th scope="col">Status</th>
                            <th scope="col"><span class="visually-hidden">Details</span></th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($orders as $item) :
                            $id = (int) $item['id'];
                            $lines = productsByOrder($id); ?>
                            <tr>
                                <td>#<?= $id ?></td>
                                <td class="nowrap"><?= e(trim(($item['name'] ?? '') . ' ' . ($item['surname'] ?? '')) ?: 'Deleted user') ?></td>
                                <td class="hide-sm"><?= e(relativeTime($item['created_at'])) ?></td>
                                <td class="num hide-sm">$<?= e(number_format((float) $item['total'], 2)) ?></td>
                                <td><span class="badge-status badge-status--<?= e($item['status']) ?>"><?= e(ORDER_STATUSES[$item['status']] ?? $item['status']) ?></span></td>
                                <td class="num">
                                    <button class="link-button" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#order-<?= $id ?>" aria-expanded="false" aria-controls="order-<?= $id ?>">
                                        Items
                                    </button>
                                </td>
                            </tr>
                            <tr class="collapse panel-table__detail" id="order-<?= $id ?>">
                                <td colspan="6">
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
