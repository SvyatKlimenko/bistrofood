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
        'revenue_week' => (float) $db->query('SELECT COALESCE(SUM(total), 0) FROM ' . Tables::Orders->value
            . " WHERE status <> 'cancelled' AND created_at >= NOW() - INTERVAL 7 DAY")->fetchColumn(),
        'revenue_prev_week' => (float) $db->query('SELECT COALESCE(SUM(total), 0) FROM ' . Tables::Orders->value
            . " WHERE status <> 'cancelled' AND created_at >= NOW() - INTERVAL 14 DAY AND created_at < NOW() - INTERVAL 7 DAY")->fetchColumn(),
        'open_orders' => (int) $db->query('SELECT COUNT(id) FROM ' . Tables::Orders->value
            . " WHERE status IN ('new', 'preparing', 'ready')")->fetchColumn(),
        'upcoming' => (int) $db->query('SELECT COUNT(id) FROM ' . Tables::Reservations->value
            . " WHERE status <> 'cancelled' AND reserved_for >= NOW()")->fetchColumn(),
        'products' => (int) $db->query('SELECT COUNT(id) FROM ' . Tables::Products->value . ' WHERE is_main = 1')->fetchColumn(),
        'subscribers' => (int) $db->query('SELECT COUNT(id) FROM ' . Tables::Subscribers->value)->fetchColumn(),
    ];
}

/** Orders with the customer's name, newest first. */
function latestOrders(int $limit = 10): array
{
    $query = DB::connect()->prepare('SELECT o.id, o.total, o.status, o.created_at, u.name, u.surname
        FROM ' . Tables::Orders->value . ' o LEFT JOIN ' . Tables::Users->value . ' u ON u.id = o.user_id
        ORDER BY o.created_at DESC LIMIT :limit');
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

const ORDER_STATUSES = ['new' => 'New', 'preparing' => 'Preparing', 'ready' => 'Ready', 'completed' => 'Completed', 'cancelled' => 'Cancelled'];

/** Revenue per day for the last $days days (oldest first), including days without orders. */
function revenueByDay(int $days = 14): array
{
    $query = DB::connect()->prepare('SELECT DATE(created_at) AS day, COALESCE(SUM(total), 0) AS revenue, COUNT(id) AS orders
        FROM ' . Tables::Orders->value . " WHERE status <> 'cancelled' AND created_at >= CURDATE() - INTERVAL :days DAY
        GROUP BY DATE(created_at)");
    $query->bindValue('days', $days - 1, PDO::PARAM_INT);
    $query->execute();
    $byDay = [];
    foreach ($query->fetchAll() as $row) {
        $byDay[$row['day']] = ['revenue' => (float) $row['revenue'], 'orders' => (int) $row['orders']];
    }

    $series = [];
    for ($i = $days - 1; $i >= 0; $i--) {
        $day = date('Y-m-d', strtotime("-$i days"));
        $series[$day] = $byDay[$day] ?? ['revenue' => 0.0, 'orders' => 0];
    }

    return $series;
}

/** Best-selling dishes by quantity over the last $days days. */
function topDishes(int $limit = 5, int $days = 30): array
{
    $query = DB::connect()->prepare('SELECT p.name, p.image_url, SUM(op.quantity) AS sold, SUM(op.quantity * op.single_price) AS revenue
        FROM ' . Tables::OrderProducts->value . ' op
        JOIN ' . Tables::Orders->value . ' o ON o.id = op.order_id
        JOIN ' . Tables::Products->value . " p ON p.id = op.product_id
        WHERE o.status <> 'cancelled' AND o.created_at >= NOW() - INTERVAL :days DAY
        GROUP BY p.id, p.name, p.image_url ORDER BY sold DESC, revenue DESC LIMIT :limit");
    $query->bindValue('days', $days, PDO::PARAM_INT);
    $query->bindValue('limit', $limit, PDO::PARAM_INT);
    $query->execute();

    return $query->fetchAll();
}

/** Number of orders in each status. */
function orderStatusCounts(): array
{
    $counts = array_fill_keys(array_keys(ORDER_STATUSES), 0);
    foreach (DB::connect()->query('SELECT status, COUNT(id) AS n FROM ' . Tables::Orders->value . ' GROUP BY status') as $row) {
        $counts[$row['status']] = (int) $row['n'];
    }

    return $counts;
}

/** Orders with customer names, optionally in one status, newest first. */
function ordersList(?string $status = null, int $limit = 50): array
{
    $sql = 'SELECT o.id, o.total, o.status, o.created_at, u.name, u.surname, u.email,
            (SELECT SUM(quantity) FROM ' . Tables::OrderProducts->value . ' WHERE order_id = o.id) AS items
        FROM ' . Tables::Orders->value . ' o LEFT JOIN ' . Tables::Users->value . ' u ON u.id = o.user_id';
    if ($status !== null) {
        $sql .= ' WHERE o.status = :status';
    }
    $query = DB::connect()->prepare($sql . ' ORDER BY o.created_at DESC LIMIT :limit');
    if ($status !== null) {
        $query->bindValue('status', $status);
    }
    $query->bindValue('limit', $limit, PDO::PARAM_INT);
    $query->execute();

    return $query->fetchAll();
}
