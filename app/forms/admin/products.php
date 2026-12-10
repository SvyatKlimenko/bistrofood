<?php

function createProduct(array $fields): void
{
    createProductValidation($fields, 'create_product', '/admin/products/create');
    $fields['image_url'] = storeProductImage('create_product', '/admin/products/create');
    if (!$fields['image_url']) {
        $_SESSION['create_product']['errors']['image'] = 'Please upload a product image.';
        redirect('/admin/products/create');
    }
    $fields['is_main'] = (int) $fields['is_main'];

    $sql = 'INSERT INTO ' . Tables::Products->value . ' (name, description, quantity, price, is_main, image_url)
            VALUES (:name, :description, :quantity, :price, :is_main, :image_url)';
    DB::connect()->prepare($sql)->execute(productColumns($fields));

    unset($_SESSION['create_product']);
    notify("Product '{$fields['name']}' was created.");
    redirect('/admin/products');
}

function editProduct(array $fields): void
{
    $id = (int) $fields['id'];
    $product = getProductById($id);
    conditionRedirect(!$product, '/admin/products');

    $backUrl = "/admin/products/edit?id={$id}";
    createProductValidation($fields, 'edit_product', $backUrl);
    // Keep the current image when no new file was uploaded.
    $fields['image_url'] = storeProductImage('edit_product', $backUrl) ?: $product['image_url'];
    $fields['is_main'] = (int) $fields['is_main'];

    $sql = 'UPDATE ' . Tables::Products->value . '
            SET name = :name, description = :description, quantity = :quantity, price = :price,
                is_main = :is_main, image_url = :image_url
            WHERE id = :id';
    DB::connect()->prepare($sql)->execute(productColumns($fields) + ['id' => $id]);

    unset($_SESSION['edit_product']);
    notify("Product '{$fields['name']}' was updated.");
    redirect('/admin/products');
}

function productColumns(array $fields): array
{
    return [
        'name' => (string) $fields['name'],
        'description' => (string) ($fields['description'] ?? ''),
        'quantity' => (int) $fields['quantity'],
        'price' => (float) $fields['price'],
        'is_main' => (int) $fields['is_main'],
        'image_url' => (string) $fields['image_url'],
    ];
}

function createProductValidation(array $fields, string $key, string $backUrl): void
{
    updateSessionFields($key, $fields);

    unset($fields['id'], $fields['description'], $fields['is_main'], $fields['image_url']);

    $isEmptyFields = emptyFields($fields, $key);
    $isNegativeValues = validateOnNegativeValues((float) $fields['price'], (int) $fields['quantity'], $key);
    conditionRedirect(($isEmptyFields || $isNegativeValues), $backUrl);
}

function validateOnNegativeValues(float $price, int $quantity, string $sessionKey): bool
{
    $result = false;

    foreach (compact('price', 'quantity') as $key => $value) {
        if ($value <= 0) {
            $_SESSION[$sessionKey]['errors'][$key] = 'Value should be more than 0';
            $result = true;
        }
    }

    return $result;
}

function showMainProductsTable()
{
    //    $products = getProducts(page: $_GET['page'] ?? null);
    //    $count = getProducts(isCount: true)['count'];
    //    includeTable($products, $count);
    includeTable(getProducts());
}

function showAdditionalProductsTable()
{
    includeTable(getProducts(false));
}

function includeTable(array $products = [], int $count = 0)
{
    if (empty($products)) {
        echo '<h5>There are not products in this category</h5>';
    } else {
        include ADMIN_PAGE_DIR . '/products/parts/table.php';
    }
}

function getProducts(bool $isMain = true, ?int $page = null, bool $isCount = false)
{
    $offset = null;
    $condition = 'is_main = ' . ((int)$isMain);

    if ($page) {
        $start = $page === 1 ? 0 : ($page * ADMIN_PRODUCTS_PER_PAGE - 1);
        $end = $start + ADMIN_PRODUCTS_PER_PAGE;
        $offset = [$start, $end];
    }

    return $isCount
        ? dbCount(Tables::Products, condition: $condition)
        : dbSelect(Tables::Products, condition: $condition, offset: $offset);
}

function removeProduct(int $id)
{
    $query = 'DELETE FROM ' . Tables::Products->value . ' WHERE id = :id';
    $query = DB::connect()->prepare($query);
    $query->bindParam('id', $id, PDO::PARAM_INT);
    $query->execute();
    notify('Product was removed!');
    redirect('/admin/products');
}

/**
 * Save an uploaded product image under a random name and return that name,
 * or null when no file was sent. Only real PNG/JPEG files up to MAX_UPLOAD_BYTES are accepted.
 */
function storeProductImage(string $sessionKey, string $backUrl): ?string
{
    $file = $_FILES['image'] ?? null;
    if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    $allowed = ['image/png' => 'png', 'image/jpeg' => 'jpg'];
    $mime = $file['error'] === UPLOAD_ERR_OK ? (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']) : null;

    if (!isset($allowed[$mime]) || $file['size'] > MAX_UPLOAD_BYTES) {
        $_SESSION[$sessionKey]['errors']['image'] = 'Please upload a PNG or JPEG image up to 2 MB.';
        redirect($backUrl);
    }

    $name = bin2hex(random_bytes(12)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($file['tmp_name'], UPLOADS_DIR . $name)) {
        throw new RuntimeException('Could not save the uploaded image.');
    }

    return $name;
}
