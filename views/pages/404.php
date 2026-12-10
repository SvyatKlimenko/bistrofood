<?php
// $mainFields may be missing if the request failed early; the header needs it.
$mainFields ??= getContentBlocks(['navigation', 'footer', 'social']);
$pageTitle = 'Page not found';
$noIndex = true;
require PARTS_DIR . '/header.php';
?>
    <section class="pt-after-header">
        <div class="container text-center py-5">
            <h1 class="mt-5">Page not found</h1>
            <p class="mb-4">The page you are looking for does not exist or was moved.</p>
            <a class="btn" href="<?= url('/') ?>">Back to the menu</a>
        </div>
    </section>
<?php require PARTS_DIR . '/footer.php'; ?>
