<?php
$pageTitle = 'Sign in';
$noIndex = true;
require PARTS_DIR . '/header.php';
extract(formSessionData('login'));
?>
    <section class="auth pt-after-header">
        <div class="container">
            <div class="auth-card">
                <div class="auth-card__media">
                    <img src="<?= IMAGES_URI; ?>login-decor.jpg" alt="">
                </div>
                <div class="auth-card__body">
                    <p class="eyebrow">Welcome back</p>
                    <h1 class="auth-card__title h2">Sign in</h1>
                    <form class="auth-form" action="<?= url('/') ?>" method="POST">
<?= csrfField() ?>
                        <input type="hidden" name="type" value="login">
                        <div class="form-group">
                            <label class="form-label" for="email">Email</label>
                            <input class="form-control" type="email" name="email" id="email" autocomplete="email"
                                   value="<?= e($fields['email'] ?? '') ?>">
                            <?= formError($errors['email'] ?? null) ?>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="password">Password</label>
                            <input class="form-control" name="password" type="password" id="password" autocomplete="current-password">
                            <?= formError($errors['password'] ?? null) ?>
                        </div>
                        <div class="auth-form__actions">
                            <button class="btn btn--primary" type="submit">Sign in</button>
                            <a class="auth-form__link" href="<?= url('/registration') ?>">Create an account</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
<?php require PARTS_DIR . '/footer.php'; ?>
