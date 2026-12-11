<?php
$panelTitle = 'Reservations';
require_once ADMIN_PARTS_DIR . '/header.php';
$reservations = reservationsList(false, 200);
$subscribers = dbSelect(Tables::Subscribers, order: 'id DESC', offset: [0, 50]) ?: [];
$statuses = ['new' => 'New', 'confirmed' => 'Confirm', 'cancelled' => 'Cancel'];
?>
    <div class="panel-head">
        <div>
            <p class="eyebrow">Front of house</p>
            <h1 class="panel-title">Reservations</h1>
            <p class="panel-lead">Requests from the “Book a table” form on the home page, latest date first.</p>
        </div>
    </div>

    <section class="panel-card" aria-label="Reservations">
        <?php if (!$reservations) : ?>
            <p class="panel-empty">No bookings yet. Try the form on the <a href="<?= BASE_PATH ?>/#contact-us">home page</a>.</p>
        <?php else : ?>
            <div class="table-wrap">
                <table class="panel-table panel-table--stack">
                    <thead>
                    <tr>
                        <th scope="col">When</th>
                        <th scope="col">Guest</th>
                        <th scope="col">Contact</th>
                        <th scope="col" class="num">Guests</th>
                        <th scope="col">Status</th>
                        <th scope="col"><span class="visually-hidden">Change status</span></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($reservations as $r) :
                        $past = strtotime($r['reserved_for']) < time(); ?>
                        <tr class="<?= $past ? 'is-past' : '' ?>">
                            <td class="nowrap" data-label="When"><?= e(date('D j M Y, H:i', strtotime($r['reserved_for']))) ?></td>
                            <td class="nowrap" data-label="Guest"><?= e($r['name']) ?></td>
                            <td data-label="Contact">
                                <span><a href="mailto:<?= e($r['email']) ?>"><?= e($r['email']) ?></a><br>
                                <span class="muted"><?= e($r['phone']) ?></span></span>
                            </td>
                            <td class="num" data-label="Guests"><?= (int) $r['guests'] ?></td>
                            <td data-label="Status"><span class="badge-status badge-status--<?= e($r['status']) ?>"><?= e(ucfirst($r['status'])) ?></span></td>
                            <td class="num">
                                <form class="inline-actions" action="<?= url('/') ?>" method="POST">
                                    <?= csrfField() ?>
                                    <input type="hidden" name="type" value="reservation_status">
                                    <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                                    <?php foreach ($statuses as $value => $label) :
                                        if ($value === $r['status'] || $value === 'new') continue; ?>
                                        <button class="chip-button" type="submit" name="status" value="<?= e($value) ?>"><?= e($label) ?></button>
                                    <?php endforeach; ?>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <section class="panel-card" aria-labelledby="subscribers-title">
        <div class="panel-card__head">
            <h2 class="panel-card__title" id="subscribers-title">Newsletter sign-ups</h2>
            <span class="muted"><?= count($subscribers) ?> shown</span>
        </div>
        <?php if (!$subscribers) : ?>
            <p class="panel-empty">Nobody has signed up yet. The form is in the site footer.</p>
        <?php else : ?>
            <ul class="plain-list">
                <?php foreach ($subscribers as $s) : ?>
                    <li><span><?= e($s['email']) ?></span><span class="muted"><?= e(date('j M Y', strtotime($s['created_at']))) ?></span></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
<?php require_once ADMIN_PARTS_DIR . '/footer.php';
