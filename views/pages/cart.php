<?php
$pageTitle = 'Your cart';
$noIndex = true;
require PARTS_DIR . '/header.php';
$cart = getCartItems();
$money = static fn($value): string => '$' . number_format((float) $value, 2);
?>
    <section class="pt-after-header cart">
        <div class="container container--narrow">
            <h1 class="page-title">Your cart</h1>
            <?php if (!empty($cart)) : ?>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Dish</th>
                            <th scope="col">Price</th>
                            <th scope="col">Qty</th>
                            <th scope="col">Total</th>
                            <th scope="col"><span class="visually-hidden">Actions</span></th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($cart as $number => $item):
                            if (!is_array($item)) {
                                continue;
                            }
                            $parentNumber = $number + 1;
                            ?>
                            <tr>
                                <td><?= e($parentNumber) ?></td>
                                <td><strong><?= e($item['name']) ?></strong></td>
                                <td><?= e($money($item['price'])) ?></td>
                                <td><?= e($item['quantity']) ?></td>
                                <td><?= e($money($item['price'] * $item['quantity'])) ?></td>
                                <td class="text-end">
                                    <form action="<?= url('/') ?>" method="POST">
                                        <?= csrfField() ?>
                                        <input type="hidden" name="type" value="remove_cart_item">
                                        <input type="hidden" name="product_key" value="<?= e($number) ?>">
                                        <button type="submit" class="btn btn-outline-danger">
                                            Remove<span class="visually-hidden"> <?= e($item['name']) ?></span>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php foreach ($item['additions'] ?? [] as $subNumber => $addition): ?>
                                <tr class="cart__extra">
                                    <td><?= e($parentNumber . '.' . ($subNumber + 1)) ?></td>
                                    <td>+ <?= e($addition['name']) ?></td>
                                    <td><?= e($money($addition['price'])) ?></td>
                                    <td><?= e($addition['quantity']) ?></td>
                                    <td><?= e($money($addition['total'])) ?></td>
                                    <td class="text-end">
                                        <form action="<?= url('/') ?>" method="POST">
                                            <?= csrfField() ?>
                                            <input type="hidden" name="type" value="remove_cart_item">
                                            <input type="hidden" name="parent_key" value="<?= e($number) ?>">
                                            <input type="hidden" name="product_key" value="<?= e($subNumber) ?>">
                                            <button type="submit" class="btn btn-outline-danger">
                                                Remove<span class="visually-hidden"> <?= e($addition['name']) ?></span>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="cart__summary">
                    <p class="cart__total">Total <strong><?= e($money($cart['total'])) ?></strong></p>
                    <?php if (isAuth()): ?>
                        <?php $balance = (float) (dbFind(Tables::Users, userId())['balance'] ?? 0); ?>
                        <p class="cart__balance">Your balance: <?= e($money($balance)) ?></p>
                        <form action="<?= url('/') ?>" method="POST">
                            <?= csrfField() ?>
                            <input type="hidden" name="type" value="create_order">
                            <button type="submit" class="btn btn--primary">Place order</button>
                        </form>
                    <?php else : ?>
                        <p class="cart__balance">Sign in to place the order. New accounts get demo credit.</p>
                        <a class="btn btn--primary" href="<?= url('/login') ?>">Sign in</a>
                    <?php endif; ?>
                </div>
            <?php else : ?>
                <div class="cart-empty">
                    <p class="cart-empty__title">Your cart is empty.</p>
                    <p class="cart-empty__text">Pick a dish from the menu and it will wait for you here.</p>
                    <a class="btn btn--primary" href="<?= url('/#catalog') ?>">Browse the menu</a>
                </div>
            <?php endif; ?>
        </div>
    </section>
<?php require PARTS_DIR . '/footer.php'; ?>
