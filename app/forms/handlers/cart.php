<?php

function addToCart(array $productData): void
{
    $productData['additions'] = !empty($productData['additions']) ? array_values($productData['additions']) : null;
    $productData['additions_qty'] = $productData['additions'] ? array_values((array) $productData['additions_qty']) : null;

    $items = readCardFromCookie();
    $items = addOrCombineProduct(
        $items,
        checkProductAvailability($items, $productData)
    );

    updateCart($items);

    notify('Product was added to the cart');
    redirect();
}

function addOrCombineProduct(array $cartItems, array $addedProduct): array
{
    $sameItem = array_filter(
        $cartItems,
        fn ($item) => $item['product_id'] === $addedProduct['product_id'] && empty($item['additions'])
    );

    if (!empty($addedProduct['additions']) || empty($sameItem)) {
        $cartItems[] = $addedProduct;
    } else {
        array_walk($cartItems, function (&$item, $key, $product) {
            if ($item['product_id'] === $product['product_id'] && empty($item['additions'])) {
                $item['quantity'] += $product['quantity'];
            }
        }, $addedProduct);
    }

    return $cartItems;
}

function checkProductAvailability(array $cartItems, array $addedProduct): array
{
    $addedProduct['product_id'] = (int) $addedProduct['product_id'];
    $addedProduct['quantity'] = min(99, (int) $addedProduct['quantity']);
    $dbProduct = dbFind(Tables::Products, $addedProduct['product_id']);
    if (!$dbProduct || $addedProduct['quantity'] < 1 || !$dbProduct['is_main']) {
        notify('This product is not available.', 'danger');
        redirect();
    }
    $quantity = array_reduce(
        $cartItems,
        fn ($sum, $item) => $item['product_id'] === $addedProduct['product_id'] ? $sum + $item['quantity'] : $sum,
        0
    );
    $sum = $quantity + $addedProduct['quantity'];
    $addedProduct['quantity'] = $dbProduct['quantity'] < $sum ? ($dbProduct['quantity'] - $quantity) : $addedProduct['quantity'];

    if ($addedProduct['quantity'] < 1) {
        notify("There is no more '{$dbProduct['name']}' in stock.", 'danger');
        redirect();
    }

    // Extras: only real side products, 1 to 99 each, and never more than in stock.
    if (!empty($addedProduct['additions'])) {
        $additions = [];
        $additionsQty = [];
        foreach ($addedProduct['additions'] as $index => $additionId) {
            $additionId = (int) $additionId;
            $qty = min(99, max(1, (int) ($addedProduct['additions_qty'][$index] ?? 1)));
            $extra = dbFind(Tables::Products, $additionId);
            if (!$extra || $extra['is_main'] || $extra['quantity'] < $qty) {
                notify('One of the extras is not available in this amount.', 'danger');
                redirect();
            }
            $additions[] = $additionId;
            $additionsQty[] = $qty;
        }
        $addedProduct['additions'] = $additions;
        $addedProduct['additions_qty'] = $additionsQty;
    }

    return $addedProduct;
}

function updateCart(array $items): void
{
    setcookie('cart', json_encode(array_values($items)), [
        'expires' => time() + (60 * 60 * 24 * 10),
        'path' => BASE_PATH . '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

function getCartItems(): array
{
    $cart = readCardFromCookie();
    $cartItems = [];
    if (!empty($cart)) {
        $ids = mapProductIds($cart);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $products = dbSelect(Tables::Products, condition: "id IN ({$placeholders})", params: $ids);
        $cartItems = prepareCartItems($cart, $products);
        $cartItems['total'] = calcTotal($cartItems);
    }
    return $cartItems;
}

function calcTotal($cart): float
{
    $total = 0;
    foreach ($cart as $cartItem) {
        if (!empty($cartItem['additions']) && is_array($cartItem['additions'])) {
            $cartItem['total'] += calcTotal($cartItem['additions']);
        }
        $total += $cartItem['total'];
    }
    return $total;
}

function prepareCartItems(array $cart, array $dbProducts): array
{
    // Drop lines whose product (or one of its extras) was deleted meanwhile.
    $cart = array_values(array_filter($cart, function ($item) use ($dbProducts) {
        foreach ([$item['product_id'], ...($item['additions'] ?? [])] as $id) {
            if (!getProductDataFromDbArray($dbProducts, (int) $id)) {
                return false;
            }
        }
        return true;
    }));

    return array_map(function ($item) use ($dbProducts) {
        $product = getProductDataFromDbArray($dbProducts, $item['product_id']);
        $item = array_merge($item, [
            'name' => $product['name'],
            'price' => $product['price'],
            'total' => $product['price'] * $item['quantity'],
        ]);
        if (!empty($item['additions'])) {
            $item['additions'] = buildAdditionItem(
                $item['additions'],
                $item['additions_qty'],
                $dbProducts,
                $item['product_id']
            );
        } else {
            unset($item['additions']);
        }
        unset($item['additions_qty']);
        return $item;
    }, $cart);
}

function buildAdditionItem(array $additions, array $additionsQty, array $dbProducts, int $parentId)
{
    return array_map(function ($id, $quantity) use ($dbProducts, $parentId) {
        $product = getProductDataFromDbArray($dbProducts, $id);
        return [
            'product_id' => $id,
            'parent_id' => $parentId,
            'name' => $product['name'],
            'price' => $product['price'],
            'quantity' => $quantity,
            'total' => $product['price'] * $quantity,
        ];
    }, $additions, $additionsQty);
}

function getProductDataFromDbArray(array $dbProducts, int $productId): array|null
{
    $result = array_filter($dbProducts, fn ($dbItem) => $dbItem['id'] === $productId);

    return array_shift($result);
}

function mapProductIds(array $cart): array
{
    $result = [];
    array_walk($cart, function ($item) use (&$result) {
        $ids = empty($item['additions']) ? [$item['product_id']] : [$item['product_id'], ...$item['additions']];
        array_push($result, ...$ids);
    });
    return array_values(array_unique(array_map('intval', $result)));
}

/**
 * The cart lives in a cookie, so it is user input: keep only well-formed items with sane quantities.
 */
function readCardFromCookie(): array
{
    $raw = isset($_COOKIE['cart']) ? json_decode((string) $_COOKIE['cart'], associative: true) : null;
    if (!is_array($raw)) {
        return [];
    }

    $isQty = fn ($value) => is_int($value) && $value >= 1 && $value <= 99;
    $isId = fn ($value) => is_int($value) && $value > 0;
    $items = [];

    foreach ($raw as $item) {
        if (!is_array($item) || !$isId($item['product_id'] ?? null) || !$isQty($item['quantity'] ?? null)) {
            continue;
        }

        $additions = $item['additions'] ?? null;
        $additionsQty = $item['additions_qty'] ?? null;
        if (!empty($additions)) {
            $valid = is_array($additions) && is_array($additionsQty)
                && count($additions) === count($additionsQty)
                && count(array_filter($additions, $isId)) === count($additions)
                && count(array_filter($additionsQty, $isQty)) === count($additionsQty);
            if (!$valid) {
                continue;
            }
        }

        $items[] = [
            'product_id' => $item['product_id'],
            'quantity' => $item['quantity'],
            'additions' => empty($additions) ? null : array_values($additions),
            'additions_qty' => empty($additions) ? null : array_values($additionsQty),
        ];
    }

    return $items;
}

function removeCartItem(array $fields)
{
    $cart = readCardFromCookie();

    $productKey = (int) ($fields['product_key'] ?? -1);
    $parentKey = isset($fields['parent_key']) ? (int) $fields['parent_key'] : null;

    if ($parentKey !== null) {
        if (!isset($cart[$parentKey]['additions'][$productKey])) {
            redirect('/cart');
        }
        $parent_key = $parentKey;
        $product_key = $productKey;
        unset($cart[$parent_key]['additions'][$product_key]);
        unset($cart[$parent_key]['additions_qty'][$product_key]);

        if (!empty($cart[$parent_key]['additions'])) {
            $cart[$parent_key]['additions'] = array_values($cart[$parent_key]['additions']);
            $cart[$parent_key]['additions_qty'] = array_values($cart[$parent_key]['additions_qty']);
        } else {
            $item = $cart[$parent_key];
            unset($cart[$parent_key]);
            $cart = addOrCombineProduct(
                array_values($cart),
                $item
            );
        }
    } else {
        unset($cart[$productKey]);
    }
    updateCart($cart);
    redirect('/cart');

}
