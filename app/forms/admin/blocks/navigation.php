<?php

function updateNavigationBlock(int $id, array $fields)
{
    $block = dbFind(Tables::Content, $id);
    $dbContent = json_decode($block['content'], true);
    // Only in-page anchors (#about) or site paths (/cart): never javascript: or other schemes.
    $links = array_values(array_filter(
        is_array($fields['links'] ?? null) ? $fields['links'] : [],
        fn ($link) => is_array($link)
            && is_string($link['title'] ?? null)
            && is_string($link['hash'] ?? null)
            && preg_match('~^(#[\w-]*|/[\w\-/]*)$~', $link['hash'])
    ));
    $content = json_encode([
        'logo' => uploadSiteLogo($dbContent['logo'], $id),
        'links' => $links,
    ]);

    $query = 'UPDATE ' . Tables::Content->value . ' SET content = :content WHERE id = :id ';
    $query = DB::connect()->prepare($query);

    $query->bindParam('content', $content);
    $query->bindParam('id', $id, PDO::PARAM_INT);

    runContentQuery($query, $id);

}

function uploadSiteLogo(string $image, int $id): string
{
    $file = $_FILES['logo'] ?? null;
    if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
        return $image;
    }

    $allowed = ['image/png' => 'png', 'image/jpeg' => 'jpg', 'image/webp' => 'webp'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!isset($allowed[$mime]) || $file['size'] > MAX_UPLOAD_BYTES) {
        notify('Please upload a PNG, JPEG or WebP logo up to 2 MB.', 'danger');
        redirect("/admin/content/edit/{$id}");
    }

    $newImageName = bin2hex(random_bytes(12)) . '.' . $allowed[$mime];
    uploadContentImage($file['tmp_name'], UPLOADS_DIR . $newImageName, $id);

    $oldFile = UPLOADS_DIR . basename($image);
    if ($image !== '' && is_file($oldFile)) {
        unlink($oldFile);
    }

    return $newImageName;
}
