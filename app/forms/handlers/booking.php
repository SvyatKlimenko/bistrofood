<?php

/**
 * Table booking from the home page. The request is stored and shown to the
 * staff in /admin/reservations; nobody is emailed in this demo.
 */
function createReservation(): never
{
    $back = '/#contact-us';
    $name = trim((string) filter_input(INPUT_POST, 'name'));
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $phone = trim((string) filter_input(INPUT_POST, 'phone'));
    $date = (string) filter_input(INPUT_POST, 'date');
    $hour = filter_input(INPUT_POST, 'startHour', FILTER_VALIDATE_INT, ['options' => ['min_range' => 8, 'max_range' => 21]]);
    $minute = filter_input(INPUT_POST, 'startMinute', FILTER_VALIDATE_INT);
    $guests = filter_input(INPUT_POST, 'number', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 20]]);

    $day = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
    $today = new DateTimeImmutable('today');

    $error = match (true) {
        $name === '' || mb_strlen($name) > 100 => 'Please enter your name.',
        !$email => 'Please enter a valid email.',
        !preg_match('/^[0-9 +()\-]{7,20}$/', $phone) => 'Please enter a phone number.',
        !$day || $day < $today || $day > $today->modify('+6 months') => 'Please choose a date within the next six months.',
        $hour === false || $hour === null || !in_array($minute, [0, 30], true) => 'Please choose a time.',
        $guests === false || $guests === null => 'We take bookings for 1 to 20 guests.',
        default => null,
    };
    if ($error) {
        notify($error, 'danger');
        redirect($back);
    }

    $when = $day->setTime($hour, $minute);
    if ($when <= new DateTimeImmutable()) {
        notify('That time has already passed. Please choose a later one.', 'danger');
        redirect($back);
    }

    $query = DB::connect()->prepare(
        'INSERT INTO ' . Tables::Reservations->value . ' (name, email, phone, reserved_for, guests)
         VALUES (:name, :email, :phone, :reserved_for, :guests)'
    );
    $query->execute([
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'reserved_for' => $when->format('Y-m-d H:i:s'),
        'guests' => $guests,
    ]);

    notify(sprintf(
        'Thank you, %s! Your table for %d on %s at %s is requested. This is a demo, so no email is sent.',
        $name,
        $guests,
        $when->format('D, j M'),
        $when->format('H:i')
    ));
    redirect($back);
}

function subscribeToNewsletter(): never
{
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    if (!$email) {
        notify('Please enter a valid email.', 'danger');
        redirect('/#newsletter');
    }

    // INSERT IGNORE: signing up twice is not an error for the visitor.
    $query = DB::connect()->prepare('INSERT IGNORE INTO ' . Tables::Subscribers->value . ' (email) VALUES (:email)');
    $query->execute(['email' => mb_strtolower($email)]);

    notify('You are on the list. This is a demo, so no emails will arrive.');
    redirect('/#newsletter');
}

function setReservationStatus(): never
{
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $status = filter_input(INPUT_POST, 'status');
    if ($id && in_array($status, ['new', 'confirmed', 'cancelled'], true)) {
        $query = DB::connect()->prepare('UPDATE ' . Tables::Reservations->value . ' SET status = :status WHERE id = :id');
        $query->execute(['status' => $status, 'id' => $id]);
        notify('Reservation updated.');
    }
    redirect('/admin/reservations');
}

function setOrderStatus(): never
{
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $status = filter_input(INPUT_POST, 'status');
    if ($id && is_string($status) && array_key_exists($status, ORDER_STATUSES)) {
        $query = DB::connect()->prepare('UPDATE ' . Tables::Orders->value . ' SET status = :status WHERE id = :id');
        $query->execute(['status' => $status, 'id' => $id]);
        notify('Order #' . $id . ' is now ' . strtolower(ORDER_STATUSES[$status]) . '.');
    }
    // Back to the page the form was on (orders board or overview), never to another site.
    $back = filter_input(INPUT_POST, 'back') === 'dashboard' ? '/admin/dashboard' : '/admin/orders';
    redirect($back);
}
