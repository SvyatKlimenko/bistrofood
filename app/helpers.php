<?php

/**
 * Escape a value for HTML output.
 */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Build a site URL that respects BASE_PATH, e.g. url('/cart') -> /bistrofood/cart.
 */
function url(string $path = '/'): string
{
    return BASE_PATH . '/' . ltrim($path, '/');
}

/**
 * Inline an SVG icon from assets/img/svg (read from disk, not over HTTP).
 */
function svgIcon(string $name): string
{
    $file = realpath(SVG_DIR . basename($name));

    return $file && str_ends_with($file, '.svg') ? (string) file_get_contents($file) : '';
}

/**
 * Public URL of a product image. Older rows stored a full URL, new rows store a file name.
 */
function productImageUrl(?string $value): string
{
    if (empty($value)) {
        return '';
    }

    return UPLOADS_URI . rawurlencode(basename($value));
}

function logoUrl(?string $value): string
{
    $name = basename((string) $value);

    return is_file(UPLOADS_DIR . $name) ? UPLOADS_URI . rawurlencode($name) : IMAGES_URI . rawurlencode($name);
}

function productImageExists(?string $value): bool
{
    return !empty($value) && is_file(UPLOADS_DIR . basename($value));
}

/**
 * Log the exception and show a generic error page. Details are shown only with APP_DEBUG=1.
 */
function showException(Throwable $exception, string $type): never
{
    error_log("[{$type}] {$exception->getMessage()} in {$exception->getFile()}:{$exception->getLine()}");
    http_response_code(500);

    $details = APP_DEBUG ? e($exception->getMessage() . ' (' . $exception->getFile() . ':' . $exception->getLine() . ')') : '';
    require VIEW_DIR . '/pages/500.php';
    exit;
}

function notFound(): never
{
    http_response_code(404);
    require PAGE_DIR . '/404.php';
    exit;
}

/**
 * Current route without BASE_PATH, query string and surrounding slashes, e.g. "admin/products".
 */
function getUrl(): string
{
    $path = (string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

    if (BASE_PATH !== '' && str_starts_with($path, BASE_PATH)) {
        $path = substr($path, strlen(BASE_PATH));
    }

    return trim($path, '/');
}

function convertContentToAssoc(array $data = []): array
{
    $assoc = [];
    foreach ($data as $row) {
        $assoc[$row['name']] = json_decode($row['content'], true);
    }

    return $assoc;
}

/**
 * Load content blocks by name, e.g. getContentBlocks(['navigation', 'footer']).
 */
function getContentBlocks(array $names): array
{
    $placeholders = implode(',', array_fill(0, count($names), '?'));
    $rows = dbSelect(Tables::Content, condition: "name IN ({$placeholders})", params: array_values($names));

    return convertContentToAssoc($rows);
}

function showImageSrc(string $imgType = '', array $srcArr = []): void
{
    // The browser takes the first <source> that matches, so list the widest breakpoint first.
    $imgType = $imgType === 'image/jpg' ? 'image/jpeg' : $imgType;
    foreach (array_reverse(IMAGE_BREAKPOINTS, true) as $point => $breakpoint) {
        if (!empty($srcArr[$point])) {
            $imgSrc = e(IMAGES_URI . $srcArr[$point]);
            echo "<source media='(min-width:{$breakpoint})' srcset='{$imgSrc}' type='" . e($imgType) . "'>";
        }
    }
}

function getRequestType(): string
{
    $type = filter_input(INPUT_POST, 'type');
    unset($_POST['type']);

    return is_string($type) ? $type : '';
}

function redirect(string $path = '/'): never
{
    header('Location: ' . DOMAIN . '/' . ltrim($path, '/'));
    exit;
}

function emptyFields(array $fields, string $sessionKey): bool
{
    $result = false;
    $emptyFields = array_keys($fields, null);
    if (!empty($emptyFields)) {
        foreach ($emptyFields as $fieldName) {
            $_SESSION[$sessionKey]['errors'][$fieldName] = "Field '{$fieldName}' is empty";
        }
        $result = true;
    }

    return $result;
}

function formError(?string $message = null): string
{
    $template = '<div class="ms-3 mb-3">
                    <span class="alert alert-danger">%s</span>
                 </div>';

    return $message ? sprintf($template, e($message)) : '';
}

/**
 * Small POST form that signs the user out.
 */
function logoutForm(string $buttonClass, string $label = 'Log out'): string
{
    return '<form class="logout-form" action="' . e(url('/')) . '" method="POST">' . csrfField()
        . '<input type="hidden" name="type" value="logout">'
        . '<button type="submit" class="' . e($buttonClass) . '">' . e($label) . '</button></form>';
}

function conditionRedirect(bool $condition = false, string $path = '/'): void
{
    if ($condition) {
        redirect($path);
    }
}

/**
 * CSRF protection: one random token per session, sent with every POST form.
 */
function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . csrfToken() . '">';
}

function isValidCsrf(): bool
{
    $token = filter_input(INPUT_POST, 'csrf_token');

    return is_string($token) && hash_equals(csrfToken(), $token);
}

/** "12 min ago", "Yesterday, 19:40" or "3 Dec, 13:05" for staff tables. */
function relativeTime(string $datetime): string
{
    $time = strtotime($datetime);
    $diff = time() - $time;
    if ($diff < 60) {
        return 'Just now';
    }
    if ($diff < 3600) {
        return floor($diff / 60) . ' min ago';
    }
    if (date('Y-m-d', $time) === date('Y-m-d')) {
        return 'Today, ' . date('H:i', $time);
    }
    if (date('Y-m-d', $time) === date('Y-m-d', strtotime('-1 day'))) {
        return 'Yesterday, ' . date('H:i', $time);
    }

    return date('j M, H:i', $time);
}
