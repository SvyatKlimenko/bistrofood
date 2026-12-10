<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Something went wrong · Bistro Food</title>
    <style>
        body { font-family: system-ui, sans-serif; display: grid; place-items: center; min-height: 100vh; margin: 0; background: #faf7f2; color: #222; }
        main { max-width: 32rem; padding: 2rem; text-align: center; }
        code { display: block; margin-top: 1rem; font-size: .8rem; color: #a33; word-break: break-word; }
    </style>
</head>
<body>
<main>
    <h1>Something went wrong</h1>
    <p>Please try again in a minute.</p>
    <?php if (!empty($details)) : ?>
        <code><?= $details ?></code>
    <?php endif; ?>
</main>
</body>
</html>
