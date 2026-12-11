<?php

// Every POST must carry the session CSRF token (see csrfField()).
if (!isValidCsrf()) {
    notify('Your session has expired. Please try again.', 'danger');
    redirect();
}

$type = getRequestType();

$adminActions = ['create_product', 'remove_product', 'edit_product', 'edit_content', 'reservation_status', 'order_status'];
if (in_array($type, $adminActions, true) && !isAdmin()) {
    http_response_code(403);
    notify('You are not allowed to do this.', 'danger');
    redirect('/login');
}

if ($type === 'create_order' && !isAuth()) {
    notify('Please sign in to place an order.', 'warning');
    redirect('/login');
}

match ($type) {
    'registration' => createUserHandler(createUserParams()),
    'login' => authUserHandler(loginUserParams()),
    'add_to_cart' => addToCart(addToCartParams()),
    'remove_cart_item' => removeCartItem(removeCartItemParams()),
    'create_order' => createOrder(),
    'logout' => logoutHandler(),
    'create_product' => createProduct(createProductParams()),
    'edit_product' => editProduct(updateProductParams()),
    'remove_product' => removeProduct((int) idProductParams()),
    'edit_content' => editContent(),
    'create_reservation' => createReservation(),
    'subscribe' => subscribeToNewsletter(),
    'reservation_status' => setReservationStatus(),
    'order_status' => setOrderStatus(),
    default => redirect(),
};
