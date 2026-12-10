<?php require_once ACCOUNT_PARTS_DIR . '/header.php';
?>
<section class="d-flex-column " style="padding: 10rem 0">
    <div class="container">
        <div class="row ">
            <div class="offset-md-2 col-md-8">
                <h1 class="h3">My balance: $<?= e(number_format((float) $userInfo['balance'], 2)) ?></h1>
                <h3>My orders</h3>
                <table class="table table-string-columns admin-table">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Created At</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($orders as $order) : ?>
                        <tr>
                            <td>
                                <a href="<?= BASE_PATH ?>/account/orders/<?= e($order['id']) ?>"> Order #<?= e($order['id']) ?></a>
                            </td>
                            <td><?= e($order['created_at']) ?></td>

                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
<?php require_once ACCOUNT_PARTS_DIR . '/footer.php'; ?>
