<?php

/** An error whose message is safe to show to the customer. */
class UserFacingException extends RuntimeException
{
}

function createOrder()
{
    $cart = getCartItems();
    if (empty($cart) || empty($cart['total'])) {
        notify('Your cart is empty.', 'warning');
        redirect('/cart');
    }
    $total = (float) $cart['total'];
    unset($cart['total']);

    try {
        DB::connect()->beginTransaction();

        $orderId = insertOrder(userId(), $total);
        setProductsToOrder($orderId, $cart);

        updateUserBalance(userId(), $total);

        DB::connect()->commit();

        updateCart([]);
        notify('Your order was created!');
        redirect();
    } catch (Throwable $exception) {
        if (DB::connect()->inTransaction()) {
            DB::connect()->rollBack();
        }
        error_log('Order failed: ' . $exception->getMessage());
        // Only our own, user-facing messages are shown; database errors stay in the log.
        $message = $exception instanceof UserFacingException
            ? $exception->getMessage()
            : 'Sorry, the order could not be placed. Please check the cart and try again.';
        notify($message, 'danger');
        redirect('/cart');
    }

}

/**
 * @throws Exception
 */
function setProductsToOrder(int $orderId, array $cart)
{
    $query = 'INSERT INTO ' . Tables::OrderProducts->value . '(order_id,product_id,quantity,single_price,additions) VALUES (:order_id,:product_id,:quantity,:single_price,:additions)';
    $query = DB::connect()->prepare($query);
    foreach ($cart as $item) {
        $additions = [];
        $data = [
            'order_id' => $orderId,
            'product_id' => $item['product_id'],
            'quantity' => $item['quantity'],
            'single_price' => $item['price'],
        ];
        minusProductQty($item['product_id'], $item['quantity']);

        if (!empty($item['additions'])) {
            $additions = $item['additions'];
            foreach ($item['additions'] as $addition) {
                minusProductQty($addition['product_id'], $addition['quantity']);
            }
        }

        $data['additions'] = json_encode($additions);

        $query->execute($data);
    }
}

function minusProductQty(int $id, int $quantity): void
{
    // Conditional update: never sells more than is in stock, even with two orders at once.
    $query = 'UPDATE ' . Tables::Products->value . ' SET quantity = (quantity - :quantity) WHERE id = :id AND quantity >= :min_quantity';
    $query = DB::connect()->prepare($query);
    $query->execute(['id' => $id, 'quantity' => $quantity, 'min_quantity' => $quantity]);
    if ($query->rowCount() !== 1) {
        throw new UserFacingException('Some items in your cart are no longer in stock.');
    }
}

function insertOrder(int $userId, float $total): int
{
    $query = 'INSERT INTO ' . Tables::Orders->value . ' (user_id, total) VALUES (:user_id, :total)';
    $query = DB::connect()->prepare($query);

    $query-> bindParam('user_id', $userId, PDO::PARAM_INT);
    $query-> bindParam('total', $total);
    $query-> execute();
    return (int) DB::connect()->lastInsertId();
}
