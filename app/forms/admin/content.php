<?php

function editContent()
{
    $fields = $_POST;
    $name = filter_input(INPUT_POST, 'content_name');
    $id = filter_input(INPUT_POST, 'content_id', FILTER_VALIDATE_INT);

    conditionRedirect(!$id, '/admin/content');

    unset($fields['content_name'], $fields['content_id']);

    match ($name) {
        'navigation' => updateNavigationBlock($id, $fields),
        default => updateBlockTexts($id),
    };
}

function uploadContentImage(string $tmp_name, string $path, int $id)
{
    if (!move_uploaded_file($tmp_name, $path)) {
        notify('We can not Upload this file', 'danger');
        redirect("/admin/content/edit/{$id}");
    }
}

function runContentQuery(PDOStatement $query, int $id)
{
    if ($query->execute()) {
        notify('Saved. The site shows the new text now.');
    } else {
        notify('Could not save the block. Please try again.', 'danger');
    }

    redirect("/admin/content/edit/{$id}");
}

/** Keys whose values are file names, types or other technical data, not texts. */
const CONTENT_TECH_KEYS = ['image', 'images', 'icon', 'logo', 'source', 'image_type', 'mobile', 'tablet', 'desktop', 'src', 'hash', 'url', 'type'];

/**
 * Flatten a block into "path.to.text" => value for every editable text.
 *
 * @return array<string,string>
 */
function contentTextFields(array $data, string $prefix = ''): array
{
    $fields = [];
    foreach ($data as $key => $value) {
        if (in_array((string) $key, CONTENT_TECH_KEYS, true)) {
            continue;
        }
        $path = $prefix === '' ? (string) $key : $prefix . '.' . $key;
        if (is_array($value)) {
            $fields += contentTextFields($value, $path);
        } elseif (is_string($value)) {
            $fields[$path] = $value;
        }
    }

    return $fields;
}

/** "items.0.title" -> "Items 1 · Title" */
function contentFieldLabel(string $path): string
{
    return implode(' · ', array_map(
        fn ($part) => ctype_digit($part) ? '#' . ((int) $part + 1) : ucfirst(str_replace('_', ' ', $part)),
        explode('.', $path)
    ));
}

function updateBlockTexts(int $id): never
{
    $block = dbFind(Tables::Content, $id);
    conditionRedirect(!$block, '/admin/content');
    $data = json_decode($block['content'], true) ?: [];
    $allowed = contentTextFields($data);
    $posted = $_POST['texts'] ?? [];

    foreach (is_array($posted) ? $posted : [] as $path => $value) {
        // Only paths that already hold a text can change, so the block keeps its shape.
        if (!is_string($value) || !array_key_exists($path, $allowed)) {
            continue;
        }
        $ref = &$data;
        foreach (explode('.', $path) as $part) {
            $ref = &$ref[$part];
        }
        $ref = trim(str_replace("\r\n", "\n", $value));
        unset($ref);
    }

    $query = DB::connect()->prepare('UPDATE ' . Tables::Content->value . ' SET content = :content WHERE id = :id');
    $query->bindValue('content', json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    $query->bindValue('id', $id, PDO::PARAM_INT);
    runContentQuery($query, $id);
    exit;
}
