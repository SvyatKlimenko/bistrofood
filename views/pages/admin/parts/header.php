<?php
$panelArea = 'Staff';
$panelTitle ??= 'Dashboard';
$panelNav = [
    '/admin/dashboard' => 'Overview',
    '/admin/orders' => 'Orders',
    '/admin/reservations' => 'Reservations',
    '/admin/products' => 'Menu',
    '/admin/content' => 'Site texts',
];
require PARTS_DIR . '/panel/start.php';
