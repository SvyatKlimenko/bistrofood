<?php

#GET request URI
# show page

$route = getUrl();

// Staff and account pages need a signed-in user: send guests to the login form
// and bring them back to the page they asked for after signing in.
if (!isAuth() && preg_match('#^(admin|account)(/|$)#', $route)) {
    $_SESSION['after_login'] = '/' . $route;
    notify('Please sign in to continue.', 'warning');
    redirect('/login');
}
if (isAuth() && !isAdmin() && preg_match('#^admin(/|$)#', $route)) {
    notify('The staff panel is only for restaurant staff.', 'danger');
    redirect('/');
}

switch ($route) {
    case '':
        require PAGE_DIR . '/home.php';
        break;
    case 'registration':
        conditionRedirect(isAuth());
        require PAGE_DIR . '/auth/registration.php';
        break;
    case 'login':
        conditionRedirect(isAuth());
        require PAGE_DIR . '/auth/login.php';
        break;
    case 'logout':
        // Logging out needs a POST form now (see logoutForm()).
        redirect();
        break;
    case 'admin':
    case 'admin/dashboard':
        conditionRedirect(!isAdmin());
        require ADMIN_PAGE_DIR . '/dashboard.php';
        break;
    case 'admin/content':
        conditionRedirect(!isAdmin());
        require ADMIN_PAGE_DIR . '/content/index.php';
        break;
    case (bool) preg_match('#^admin/content/edit/(\d+)$#', getUrl(), $match):
        conditionRedirect(!isAdmin());

        $id = (int) end($match);
        $block = dbFind(Tables::Content, $id);
        conditionRedirect(!$block, '/admin/content');
        $file = ADMIN_PAGE_DIR . '/content/blocks/' . basename($block['name']) . '.php';

        require file_exists($file) ? $file : ADMIN_PAGE_DIR . '/content/blocks/_texts.php';
        break;
    case 'admin/orders':
        conditionRedirect(!isAdmin());
        require ADMIN_PAGE_DIR . '/orders.php';
        break;
    case 'admin/reservations':
        conditionRedirect(!isAdmin());
        require ADMIN_PAGE_DIR . '/reservations.php';
        break;
    case 'admin/products':
        conditionRedirect(!isAdmin());
        require ADMIN_PAGE_DIR . '/products/index.php';
        break;
    case 'admin/products/edit':
    case 'admin/products/create':
        conditionRedirect(!isAdmin());
        require ADMIN_PAGE_DIR . '/products/create.php';
        break;
    case 'cart':
        require PAGE_DIR . '/cart.php';
        break;
    case 'account/orders':
        conditionRedirect(!isAuth());
        $userId = userId();
        $orders = dbSelect(Tables::Orders, condition: 'user_id = :user_id', order: 'id DESC', params: ['user_id' => $userId]);
        $userInfo = getUserById($userId);
        require PAGE_DIR . '/account/orders/index.php';
        break;
    case (bool) preg_match('#^account/orders/(\d+)$#', getUrl(), $match):
        conditionRedirect(!isAuth());

        $id = (int) end($match);
        $order = dbFind(Tables::Orders, $id);
        conditionRedirect(!$order, '/account/orders');
        if ((int) $order['user_id'] !== userId()) {
            notify('You are not allowed to see this page', 'danger');
            redirect('/account/orders');
        }

        $products = productsByOrder($order['id']);

        require PAGE_DIR . '/account/orders/show.php';
        break;
    default:
        notFound();
}
