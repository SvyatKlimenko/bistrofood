<?php
$pageTitle = 'Create an account';
$noIndex = true;
require PARTS_DIR . '/header.php';
extract(formSessionData('registration'));
?>
    <section class="auth pt-after-header">
        <div class="container">
            <div class="auth-card">
                <div class="auth-card__media">
                    <img src="<?= IMAGES_URI; ?>login-decor.jpg" alt="">
                </div>
                <div class="auth-card__body">
                    <p class="eyebrow">Order faster next time</p>
                    <h1 class="auth-card__title h2">Create an account</h1>
                    <form class="auth-form" action="<?= url('/') ?>" method="POST">
<?= csrfField() ?>
                        <input type="hidden" name="type" value="registration">
                        <div class="auth-form__pair">
                            <div class="form-group">
                                <label class="form-label" for="name">First name</label>
                                <input class="form-control" type="text" name="name" id="name" autocomplete="given-name"
                                       value="<?= e($fields['name'] ?? '') ?>">
                                <?= formError($errors['name'] ?? null) ?>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="surname">Last name</label>
                                <input class="form-control" type="text" name="surname" id="surname" autocomplete="family-name"
                                       value="<?= e($fields['surname'] ?? '') ?>">
                                <?= formError($errors['surname'] ?? null) ?>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="email">Email</label>
                            <input class="form-control" type="email" name="email" id="email" autocomplete="email"
                                   value="<?= e($fields['email'] ?? '') ?>">
                            <?= formError($errors['email'] ?? null) ?>
                        </div>
                        <div class="auth-form__pair">
                            <div class="form-group">
                                <label class="form-label" for="password">Password</label>
                                <input class="form-control" name="password" type="password" id="password" autocomplete="new-password">
                                <?= formError($errors['password'] ?? null) ?>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="password_confirmation">Repeat password</label>
                                <input class="form-control" name="password_confirmation" type="password"
                                       id="password_confirmation" autocomplete="new-password">
                                <?= formError($errors['password_confirmation'] ?? null) ?>
                            </div>
                        </div>
                        <div class="auth-form__actions">
                            <button class="btn btn--primary" type="submit">Create account</button>
                            <a class="auth-form__link" href="<?= url('/login') ?>">I already have an account</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
<?php require PARTS_DIR . '/footer.php'; ?>
