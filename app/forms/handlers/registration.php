<?php

function createUserHandler(array $fields)
{
    createUserValidation($fields);

    // New accounts get demo credit, so anyone can try the full order flow.
    $query = 'INSERT INTO ' . Tables::Users->value . '(name,surname,email,password,balance) VALUES (:name,:surname,:email,:password,' . DEMO_START_BALANCE . ')';
    $query = DB::connect()->prepare($query);

    $fields['password'] = password_hash($fields['password'], PASSWORD_BCRYPT);
    unset($fields['password_confirmation']);

    $query->execute($fields);
    unset($_SESSION['registration']);
    notify('Your account is ready. Please sign in.');
    redirect('/login');
}

function createUserValidation(array $fields)
{
    updateSessionFields('registration', $fields);

    if (emptyFields($fields, 'registration') || !lengthValidation($fields) || !emailValidation($fields['email']) || !passwordValidation($fields['password'], $fields['password_confirmation'])) {
        redirect('/registration');
    }
}

function lengthValidation(array $fields): bool
{
    $limits = ['name' => 50, 'surname' => 50, 'email' => 150, 'password' => 200];
    foreach ($limits as $field => $max) {
        if (mb_strlen((string) $fields[$field]) > $max) {
            $_SESSION['registration']['errors'][$field] = "This field can be at most {$max} characters long.";
            return false;
        }
    }

    return true;
}

function passwordValidation(string $password, string $passwordConfirmation): bool
{
    if (strlen($password) < 8) {
        $_SESSION['registration']['errors']['password'] = 'Password length should be more than 7 symbols';
        return false;
    }

    if ($password !== $passwordConfirmation) {
        $_SESSION['registration']['errors']['password'] = 'Passwords are not equals';
        return false;
    }

    return true;
}

function emailValidation(string $email): bool
{
    if (getUserByEmail($email)) {
        $_SESSION['registration']['errors']['email'] = 'Sorry, user with this email address is exist.';
        return false;
    }

    return true;
}
