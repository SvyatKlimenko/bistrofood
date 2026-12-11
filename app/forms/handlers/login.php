<?php

// Logout is a POST with the CSRF token, so other sites cannot sign people out.
function logoutHandler(): void
{
    if (isAuth()) {
        removeUser();
    }
    redirect();
}

function authUserHandler(array $fields): void
{
    $email = is_string($fields['email'] ?? null) ? $fields['email'] : '';
    $password = is_string($fields['password'] ?? null) ? $fields['password'] : '';
    updateSessionFields('login', ['email' => $email]);

    if ($email === '' || $password === '') {
        $_SESSION['login']['errors']['email'] = 'Please enter your email and password.';
        redirect('/login');
    }

    $user = getUserByEmail($email);
    // One message for both cases, so the form does not reveal which emails are registered.
    if (!$user || !password_verify($password, $user['password'])) {
        $_SESSION['login']['errors']['password'] = 'The email or password is not correct.';
        redirect('/login');
    }

    $next = $_SESSION['after_login'] ?? '';
    authUser((int) $user['id'], (bool) $user['is_admin']);
    unset($_SESSION['login'], $_SESSION['after_login']);

    // Only local paths from our own router are accepted, never a full URL.
    if (is_string($next) && preg_match('#^/(account|admin)(/[a-z0-9/_-]*)?$#', $next)
        && (isAdmin() || !str_starts_with($next, '/admin'))) {
        redirect($next);
    }
    conditionRedirect(isAdmin(), '/admin/dashboard');
    redirect();
}
