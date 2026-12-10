<?php

function formSessionData(string $key)
{
    $fields = $_SESSION[$key]['fields'] ?? [];
    $errors = $_SESSION[$key]['errors'] ?? [];
    unset($_SESSION[$key]);

    return compact('fields', 'errors');
}

function userId(): int
{
    return (int) $_SESSION['user']['id'];
}

function updateSessionFields(string $key, array $fields): void
{
    unset($_SESSION[$key]);
    // Never keep passwords in the session, only what is needed to refill the form.
    unset($fields['password'], $fields['password_confirmation']);
    $_SESSION[$key]['fields'] = $fields;
}

function authUser(int $id, bool $isAdmin = false): void
{
    // New session id on login prevents session fixation.
    session_regenerate_id(true);
    $_SESSION['user'] = compact('id', 'isAdmin');
}

function removeUser(): void
{
    unset($_SESSION['user']);
    session_regenerate_id(true);
}

function isAdmin(): bool
{
    return isAuth() && !empty($_SESSION['user']['isAdmin']);
}

function isAuth(): bool
{
    return !empty($_SESSION['user']);
}

function notify(string $text, string $class = 'success'): void
{
    $_SESSION['notify'] = compact('text', 'class');
}
