<?php

/**
 * SELECT {columns} FROM {table} [WHERE {condition}] [ORDER BY {order}] [LIMIT offset, count]
 *
 * $condition and $order are trusted SQL fragments written in code. Any user value must be passed
 * through $params and referenced in $condition as a placeholder (":name" or "?").
 */
function dbSelect(
    Tables $table,
    string $columns = '*',
    ?string $condition = null,
    ?string $order = null,
    ?array $offset = null,
    bool $isSingle = false,
    array $params = []
): array|false {
    $sql = "SELECT {$columns} FROM {$table->value}";
    $sql .= $condition ? " WHERE {$condition}" : '';
    $sql .= $order ? " ORDER BY {$order}" : '';
    $sql .= $offset ? ' LIMIT ' . (int) $offset[0] . ', ' . (int) $offset[1] : '';

    $query = DB::connect()->prepare($sql);
    $query->execute($params);

    return $isSingle ? $query->fetch() : $query->fetchAll();
}

function dbFind(Tables $table, int $id): array|false
{
    $query = DB::connect()->prepare("SELECT * FROM {$table->value} WHERE id = :id");
    $query->bindValue('id', $id, PDO::PARAM_INT);
    $query->execute();

    return $query->fetch();
}

function getUserByEmail(string $email): array|false
{
    return dbSelect(Tables::Users, condition: 'email = :email', isSingle: true, params: ['email' => $email]);
}

function getUserById(int $id): array|false
{
    return dbFind(Tables::Users, $id);
}

function getProductById(int $id): array|false
{
    return dbFind(Tables::Products, $id);
}

function dbCount(Tables $table, ?string $condition = null, array $params = []): array|false
{
    return dbSelect($table, 'COUNT(id) AS count', condition: $condition, isSingle: true, params: $params);
}

function productsByOrder(int $orderId): array
{
    $sql = 'SELECT p.id, p.name, p.description, op.quantity, op.single_price, op.additions
            FROM order_products op
            LEFT JOIN products p ON op.product_id = p.id
            WHERE op.order_id = :order_id';
    $query = DB::connect()->prepare($sql);
    $query->bindValue('order_id', $orderId, PDO::PARAM_INT);
    $query->execute();

    return $query->fetchAll();
}

/**
 * @throws UserFacingException when the balance is too low
 */
function updateUserBalance(int $userId, float $total): void
{
    // One conditional update, so two orders at once cannot overdraw the balance.
    $query = DB::connect()->prepare('UPDATE ' . Tables::Users->value . ' SET balance = balance - :total WHERE id = :id AND balance >= :min_balance');
    $query->bindValue('total', $total);
    $query->bindValue('min_balance', $total);
    $query->bindValue('id', $userId, PDO::PARAM_INT);
    $query->execute();
    if ($query->rowCount() !== 1) {
        throw new UserFacingException('Not enough money on your balance.');
    }
}

/** Numbers for the staff overview. */
function adminStats(): array
{
    $db = DB::connect();
    $orders = $db->query('SELECT COUNT(id) AS count, COALESCE(SUM(total), 0) AS revenue FROM ' . Tables::Orders->value)->fetch();

    return [
        'orders' => (int) $orders['count'],
        'revenue' => (float) $orders['revenue'],
        'upcoming' => (int) $db->query('SELECT COUNT(id) FROM ' . Tables::Reservations->value
            . " WHERE status <> 'cancelled' AND reserved_for >= NOW()")->fetchColumn(),
        'products' => (int) $db->query('SELECT COUNT(id) FROM ' . Tables::Products->value . ' WHERE is_main = 1')->fetchColumn(),
        'subscribers' => (int) $db->query('SELECT COUNT(id) FROM ' . Tables::Subscribers->value)->fetchColumn(),
    ];
}

/** Orders with the customer's name, newest first. */
function latestOrders(int $limit = 10): array
{
    $query = DB::connect()->prepare('SELECT o.id, o.total, o.created_at, u.name, u.surname
        FROM ' . Tables::Orders->value . ' o LEFT JOIN ' . Tables::Users->value . ' u ON u.id = o.user_id
        ORDER BY o.id DESC LIMIT :limit');
    $query->bindValue('limit', $limit, PDO::PARAM_INT);
    $query->execute();

    return $query->fetchAll();
}

function reservationsList(bool $upcomingOnly = false, int $limit = 100): array
{
    $sql = 'SELECT * FROM ' . Tables::Reservations->value;
    $sql .= $upcomingOnly ? " WHERE status <> 'cancelled' AND reserved_for >= NOW() ORDER BY reserved_for" : ' ORDER BY reserved_for DESC';
    $query = DB::connect()->prepare($sql . ' LIMIT :limit');
    $query->bindValue('limit', $limit, PDO::PARAM_INT);
    $query->execute();

    return $query->fetchAll();
}
