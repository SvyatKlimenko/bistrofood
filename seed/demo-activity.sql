-- Demo activity relative to today, so the staff dashboard has recent orders, bookings and sign-ups.
-- Fictional people with example.com addresses; the accounts cannot log in. Run once by scripts/setup.sh.

INSERT INTO `users` (`name`, `surname`, `balance`, `email`, `password`, `is_admin`) VALUES
('Maya', 'Chen', 0, 'maya.chen@example.com', '!disabled', 0),
('Tomás', 'Ribeiro', 0, 'tomas.ribeiro@example.com', '!disabled', 0),
('Ana', 'Kovač', 0, 'ana.kovac@example.com', '!disabled', 0),
('Oliver', 'Hart', 0, 'oliver.hart@example.com', '!disabled', 0),
('Leila', 'Haddad', 0, 'leila.haddad@example.com', '!disabled', 0),
('Jonas', 'Berg', 0, 'jonas.berg@example.com', '!disabled', 0),
('Priya', 'Nair', 0, 'priya.nair@example.com', '!disabled', 0),
('Sam', 'Okafor', 0, 'sam.okafor@example.com', '!disabled', 0);

-- Oldest first, so order numbers grow with time like in a real shop.
INSERT INTO `orders` (`user_id`, `total`, `status`, `created_at`) SELECT `id`, 65.50, 'completed', NOW() - INTERVAL 334 HOUR - INTERVAL 33 MINUTE FROM `users` WHERE `email` = 'sam.okafor@example.com';
SET @order = LAST_INSERT_ID();
INSERT INTO `order_products` (`order_id`, `product_id`, `quantity`, `single_price`, `additions`) VALUES (@order, 27, 2, 24, '[{"id": 25, "name": "Soy Sauce", "quantity": 1, "total": 1.5}]'), (@order, 30, 2, 8, '[]');
INSERT INTO `orders` (`user_id`, `total`, `status`, `created_at`) SELECT `id`, 48.00, 'completed', NOW() - INTERVAL 299 HOUR - INTERVAL 9 MINUTE FROM `users` WHERE `email` = 'ana.kovac@example.com';
SET @order = LAST_INSERT_ID();
INSERT INTO `order_products` (`order_id`, `product_id`, `quantity`, `single_price`, `additions`) VALUES (@order, 27, 2, 24, '[]');
INSERT INTO `orders` (`user_id`, `total`, `status`, `created_at`) SELECT `id`, 84.00, 'completed', NOW() - INTERVAL 290 HOUR - INTERVAL 10 MINUTE FROM `users` WHERE `email` = 'oliver.hart@example.com';
SET @order = LAST_INSERT_ID();
INSERT INTO `order_products` (`order_id`, `product_id`, `quantity`, `single_price`, `additions`) VALUES (@order, 27, 1, 24, '[]'), (@order, 29, 2, 15, '[{"id": 26, "name": "Smoky BBQ Sauce", "quantity": 1, "total": 2}]'), (@order, 28, 2, 14, '[]');
INSERT INTO `orders` (`user_id`, `total`, `status`, `created_at`) SELECT `id`, 7.00, 'completed', NOW() - INTERVAL 283 HOUR - INTERVAL 50 MINUTE FROM `users` WHERE `email` = 'jonas.berg@example.com';
SET @order = LAST_INSERT_ID();
INSERT INTO `order_products` (`order_id`, `product_id`, `quantity`, `single_price`, `additions`) VALUES (@order, 31, 1, 7, '[]');
INSERT INTO `orders` (`user_id`, `total`, `status`, `created_at`) SELECT `id`, 55.00, 'completed', NOW() - INTERVAL 275 HOUR - INTERVAL 41 MINUTE FROM `users` WHERE `email` = 'jonas.berg@example.com';
SET @order = LAST_INSERT_ID();
INSERT INTO `order_products` (`order_id`, `product_id`, `quantity`, `single_price`, `additions`) VALUES (@order, 22, 1, 28, '[{"id": 25, "name": "Soy Sauce", "quantity": 1, "total": 1.5}]'), (@order, 27, 1, 24, '[{"id": 25, "name": "Soy Sauce", "quantity": 1, "total": 1.5}]');
INSERT INTO `orders` (`user_id`, `total`, `status`, `created_at`) SELECT `id`, 15.00, 'completed', NOW() - INTERVAL 260 HOUR - INTERVAL 46 MINUTE FROM `users` WHERE `email` = 'leila.haddad@example.com';
SET @order = LAST_INSERT_ID();
INSERT INTO `order_products` (`order_id`, `product_id`, `quantity`, `single_price`, `additions`) VALUES (@order, 31, 1, 7, '[]'), (@order, 30, 1, 8, '[]');
INSERT INTO `orders` (`user_id`, `total`, `status`, `created_at`) SELECT `id`, 46.00, 'completed', TIMESTAMP(CURDATE() - INTERVAL 10 DAY, '12:30:00') FROM `users` WHERE `email` = 'maya.chen@example.com';
SET @order = LAST_INSERT_ID();
INSERT INTO `order_products` (`order_id`, `product_id`, `quantity`, `single_price`, `additions`) VALUES (@order, 30, 2, 8, '[]'), (@order, 29, 2, 15, '[]');
INSERT INTO `orders` (`user_id`, `total`, `status`, `created_at`) SELECT `id`, 39.50, 'completed', NOW() - INTERVAL 223 HOUR - INTERVAL 30 MINUTE FROM `users` WHERE `email` = 'oliver.hart@example.com';
SET @order = LAST_INSERT_ID();
INSERT INTO `order_products` (`order_id`, `product_id`, `quantity`, `single_price`, `additions`) VALUES (@order, 30, 1, 8, '[]'), (@order, 29, 2, 15, '[{"id": 25, "name": "Soy Sauce", "quantity": 1, "total": 1.5}]');
INSERT INTO `orders` (`user_id`, `total`, `status`, `created_at`) SELECT `id`, 38.00, 'completed', NOW() - INTERVAL 218 HOUR - INTERVAL 47 MINUTE FROM `users` WHERE `email` = 'oliver.hart@example.com';
SET @order = LAST_INSERT_ID();
INSERT INTO `order_products` (`order_id`, `product_id`, `quantity`, `single_price`, `additions`) VALUES (@order, 31, 2, 7, '[]'), (@order, 27, 1, 24, '[]');
INSERT INTO `orders` (`user_id`, `total`, `status`, `created_at`) SELECT `id`, 42.00, 'completed', NOW() - INTERVAL 215 HOUR - INTERVAL 22 MINUTE FROM `users` WHERE `email` = 'maya.chen@example.com';
SET @order = LAST_INSERT_ID();
INSERT INTO `order_products` (`order_id`, `product_id`, `quantity`, `single_price`, `additions`) VALUES (@order, 31, 2, 7, '[]'), (@order, 22, 1, 28, '[]');
INSERT INTO `orders` (`user_id`, `total`, `status`, `created_at`) SELECT `id`, 104.50, 'completed', NOW() - INTERVAL 203 HOUR - INTERVAL 34 MINUTE FROM `users` WHERE `email` = 'sam.okafor@example.com';
SET @order = LAST_INSERT_ID();
INSERT INTO `order_products` (`order_id`, `product_id`, `quantity`, `single_price`, `additions`) VALUES (@order, 29, 1, 15, '[{"id": 26, "name": "Smoky BBQ Sauce", "quantity": 1, "total": 2}]'), (@order, 28, 2, 14, '[{"id": 25, "name": "Soy Sauce", "quantity": 1, "total": 1.5}]'), (@order, 22, 2, 28, '[{"id": 26, "name": "Smoky BBQ Sauce", "quantity": 1, "total": 2}]');
INSERT INTO `orders` (`user_id`, `total`, `status`, `created_at`) SELECT `id`, 36.50, 'completed', NOW() - INTERVAL 188 HOUR - INTERVAL 31 MINUTE FROM `users` WHERE `email` = 'priya.nair@example.com';
SET @order = LAST_INSERT_ID();
INSERT INTO `order_products` (`order_id`, `product_id`, `quantity`, `single_price`, `additions`) VALUES (@order, 31, 1, 7, '[]'), (@order, 28, 2, 14, '[{"id": 25, "name": "Soy Sauce", "quantity": 1, "total": 1.5}]');
INSERT INTO `orders` (`user_id`, `total`, `status`, `created_at`) SELECT `id`, 121.00, 'cancelled', NOW() - INTERVAL 166 HOUR - INTERVAL 13 MINUTE FROM `users` WHERE `email` = 'oliver.hart@example.com';
SET @order = LAST_INSERT_ID();
INSERT INTO `order_products` (`order_id`, `product_id`, `quantity`, `single_price`, `additions`) VALUES (@order, 27, 2, 24, '[{"id": 25, "name": "Soy Sauce", "quantity": 1, "total": 1.5}]'), (@order, 22, 2, 28, '[{"id": 25, "name": "Soy Sauce", "quantity": 1, "total": 1.5}]'), (@order, 28, 1, 14, '[]');
INSERT INTO `orders` (`user_id`, `total`, `status`, `created_at`) SELECT `id`, 29.00, 'completed', TIMESTAMP(CURDATE() - INTERVAL 7 DAY, '18:45:00') FROM `users` WHERE `email` = 'priya.nair@example.com';
SET @order = LAST_INSERT_ID();
INSERT INTO `order_products` (`order_id`, `product_id`, `quantity`, `single_price`, `additions`) VALUES (@order, 28, 1, 14, '[]'), (@order, 29, 1, 15, '[]');
INSERT INTO `orders` (`user_id`, `total`, `status`, `created_at`) SELECT `id`, 84.00, 'completed', TIMESTAMP(CURDATE() - INTERVAL 6 DAY, '20:10:00') FROM `users` WHERE `email` = 'sam.okafor@example.com';
SET @order = LAST_INSERT_ID();
INSERT INTO `order_products` (`order_id`, `product_id`, `quantity`, `single_price`, `additions`) VALUES (@order, 22, 3, 28, '[]');
INSERT INTO `orders` (`user_id`, `total`, `status`, `created_at`) SELECT `id`, 32.00, 'cancelled', NOW() - INTERVAL 124 HOUR - INTERVAL 4 MINUTE FROM `users` WHERE `email` = 'maya.chen@example.com';
SET @order = LAST_INSERT_ID();
INSERT INTO `order_products` (`order_id`, `product_id`, `quantity`, `single_price`, `additions`) VALUES (@order, 31, 1, 7, '[]'), (@order, 30, 1, 8, '[]'), (@order, 29, 1, 15, '[{"id": 26, "name": "Smoky BBQ Sauce", "quantity": 1, "total": 2}]');
INSERT INTO `orders` (`user_id`, `total`, `status`, `created_at`) SELECT `id`, 42.00, 'completed', NOW() - INTERVAL 115 HOUR - INTERVAL 8 MINUTE FROM `users` WHERE `email` = 'ana.kovac@example.com';
SET @order = LAST_INSERT_ID();
INSERT INTO `order_products` (`order_id`, `product_id`, `quantity`, `single_price`, `additions`) VALUES (@order, 28, 1, 14, '[]'), (@order, 22, 1, 28, '[]');
INSERT INTO `orders` (`user_id`, `total`, `status`, `created_at`) SELECT `id`, 25.50, 'cancelled', NOW() - INTERVAL 110 HOUR - INTERVAL 53 MINUTE FROM `users` WHERE `email` = 'ana.kovac@example.com';
SET @order = LAST_INSERT_ID();
INSERT INTO `order_products` (`order_id`, `product_id`, `quantity`, `single_price`, `additions`) VALUES (@order, 27, 1, 24, '[{"id": 25, "name": "Soy Sauce", "quantity": 1, "total": 1.5}]');
INSERT INTO `orders` (`user_id`, `total`, `status`, `created_at`) SELECT `id`, 38.00, 'completed', TIMESTAMP(CURDATE() - INTERVAL 4 DAY, '13:05:00') FROM `users` WHERE `email` = 'ana.kovac@example.com';
SET @order = LAST_INSERT_ID();
INSERT INTO `order_products` (`order_id`, `product_id`, `quantity`, `single_price`, `additions`) VALUES (@order, 27, 1, 24, '[]'), (@order, 31, 2, 7, '[]');
INSERT INTO `orders` (`user_id`, `total`, `status`, `created_at`) SELECT `id`, 62.00, 'completed', NOW() - INTERVAL 78 HOUR - INTERVAL 14 MINUTE FROM `users` WHERE `email` = 'sam.okafor@example.com';
SET @order = LAST_INSERT_ID();
INSERT INTO `order_products` (`order_id`, `product_id`, `quantity`, `single_price`, `additions`) VALUES (@order, 30, 1, 8, '[]'), (@order, 28, 2, 14, '[{"id": 26, "name": "Smoky BBQ Sauce", "quantity": 1, "total": 2}]'), (@order, 27, 1, 24, '[]');
INSERT INTO `orders` (`user_id`, `total`, `status`, `created_at`) SELECT `id`, 31.00, 'completed', NOW() - INTERVAL 64 HOUR - INTERVAL 10 MINUTE FROM `users` WHERE `email` = 'leila.haddad@example.com';
SET @order = LAST_INSERT_ID();
INSERT INTO `order_products` (`order_id`, `product_id`, `quantity`, `single_price`, `additions`) VALUES (@order, 31, 1, 7, '[]'), (@order, 27, 1, 24, '[]');
INSERT INTO `orders` (`user_id`, `total`, `status`, `created_at`) SELECT `id`, 16.50, 'completed', NOW() - INTERVAL 49 HOUR - INTERVAL 13 MINUTE FROM `users` WHERE `email` = 'jonas.berg@example.com';
SET @order = LAST_INSERT_ID();
INSERT INTO `order_products` (`order_id`, `product_id`, `quantity`, `single_price`, `additions`) VALUES (@order, 29, 1, 15, '[{"id": 25, "name": "Soy Sauce", "quantity": 1, "total": 1.5}]');
INSERT INTO `orders` (`user_id`, `total`, `status`, `created_at`) SELECT `id`, 80.00, 'completed', NOW() - INTERVAL 47 HOUR - INTERVAL 56 MINUTE FROM `users` WHERE `email` = 'leila.haddad@example.com';
SET @order = LAST_INSERT_ID();
INSERT INTO `order_products` (`order_id`, `product_id`, `quantity`, `single_price`, `additions`) VALUES (@order, 31, 2, 7, '[]'), (@order, 22, 2, 28, '[{"id": 26, "name": "Smoky BBQ Sauce", "quantity": 1, "total": 2}]'), (@order, 30, 1, 8, '[]');
INSERT INTO `orders` (`user_id`, `total`, `status`, `created_at`) SELECT `id`, 35.00, 'cancelled', NOW() - INTERVAL 45 HOUR - INTERVAL 5 MINUTE FROM `users` WHERE `email` = 'tomas.ribeiro@example.com';
SET @order = LAST_INSERT_ID();
INSERT INTO `order_products` (`order_id`, `product_id`, `quantity`, `single_price`, `additions`) VALUES (@order, 28, 2, 14, '[]'), (@order, 31, 1, 7, '[]');
INSERT INTO `orders` (`user_id`, `total`, `status`, `created_at`) SELECT `id`, 52.00, 'completed', NOW() - INTERVAL 38 HOUR - INTERVAL 42 MINUTE FROM `users` WHERE `email` = 'jonas.berg@example.com';
SET @order = LAST_INSERT_ID();
INSERT INTO `order_products` (`order_id`, `product_id`, `quantity`, `single_price`, `additions`) VALUES (@order, 28, 1, 14, '[]'), (@order, 30, 1, 8, '[]'), (@order, 22, 1, 28, '[{"id": 26, "name": "Smoky BBQ Sauce", "quantity": 1, "total": 2}]');
INSERT INTO `orders` (`user_id`, `total`, `status`, `created_at`) SELECT `id`, 8.00, 'completed', NOW() - INTERVAL 36 HOUR - INTERVAL 56 MINUTE FROM `users` WHERE `email` = 'oliver.hart@example.com';
SET @order = LAST_INSERT_ID();
INSERT INTO `order_products` (`order_id`, `product_id`, `quantity`, `single_price`, `additions`) VALUES (@order, 30, 1, 8, '[]');
INSERT INTO `orders` (`user_id`, `total`, `status`, `created_at`) SELECT `id`, 56.00, 'completed', TIMESTAMP(CURDATE() - INTERVAL 1 DAY, '19:20:00') FROM `users` WHERE `email` = 'oliver.hart@example.com';
SET @order = LAST_INSERT_ID();
INSERT INTO `order_products` (`order_id`, `product_id`, `quantity`, `single_price`, `additions`) VALUES (@order, 22, 2, 28, '[]');
INSERT INTO `orders` (`user_id`, `total`, `status`, `created_at`) SELECT `id`, 24.50, 'ready', NOW() - INTERVAL 1 HOUR - INTERVAL 12 MINUTE FROM `users` WHERE `email` = 'priya.nair@example.com';
SET @order = LAST_INSERT_ID();
INSERT INTO `order_products` (`order_id`, `product_id`, `quantity`, `single_price`, `additions`) VALUES (@order, 29, 1, 15, '[{"id": 25, "name": "Soy Sauce", "quantity": 1, "total": 1.5}]'), (@order, 30, 1, 8, '[]');
INSERT INTO `orders` (`user_id`, `total`, `status`, `created_at`) SELECT `id`, 8.00, 'preparing', NOW() - INTERVAL 48 MINUTE FROM `users` WHERE `email` = 'tomas.ribeiro@example.com';
SET @order = LAST_INSERT_ID();
INSERT INTO `order_products` (`order_id`, `product_id`, `quantity`, `single_price`, `additions`) VALUES (@order, 30, 1, 8, '[]');
INSERT INTO `orders` (`user_id`, `total`, `status`, `created_at`) SELECT `id`, 64.00, 'new', NOW() - INTERVAL 26 MINUTE FROM `users` WHERE `email` = 'leila.haddad@example.com';
SET @order = LAST_INSERT_ID();
INSERT INTO `order_products` (`order_id`, `product_id`, `quantity`, `single_price`, `additions`) VALUES (@order, 22, 2, 28, '[]'), (@order, 30, 1, 8, '[]');
INSERT INTO `orders` (`user_id`, `total`, `status`, `created_at`) SELECT `id`, 94.00, 'new', NOW() - INTERVAL 9 MINUTE FROM `users` WHERE `email` = 'maya.chen@example.com';
SET @order = LAST_INSERT_ID();
INSERT INTO `order_products` (`order_id`, `product_id`, `quantity`, `single_price`, `additions`) VALUES (@order, 22, 2, 28, '[]'), (@order, 27, 1, 24, '[]'), (@order, 31, 2, 7, '[]');

INSERT INTO `reservations` (`name`, `email`, `phone`, `reserved_for`, `guests`, `status`, `created_at`) VALUES
('Maya Chen', 'maya.chen@example.com', '+1 555 0110', TIMESTAMP(CURDATE() + INTERVAL 0 DAY, '19:30:00'), 2, 'confirmed', NOW() - INTERVAL 49 HOUR),
('Oliver Hart', 'oliver.hart@example.com', '+1 555 0123', TIMESTAMP(CURDATE() + INTERVAL 1 DAY, '20:00:00'), 4, 'confirmed', NOW() - INTERVAL 10 HOUR),
('Priya Nair', 'priya.nair@example.com', '+1 555 0175', TIMESTAMP(CURDATE() + INTERVAL 1 DAY, '13:00:00'), 3, 'new', NOW() - INTERVAL 29 HOUR),
('Jonas Berg', 'jonas.berg@example.com', '+1 555 0141', TIMESTAMP(CURDATE() + INTERVAL 2 DAY, '19:00:00'), 6, 'new', NOW() - INTERVAL 57 HOUR),
('Leila Haddad', 'leila.haddad@example.com', '+1 555 0168', TIMESTAMP(CURDATE() + INTERVAL 3 DAY, '20:30:00'), 2, 'confirmed', NOW() - INTERVAL 14 HOUR),
('Sam Okafor', 'sam.okafor@example.com', '+1 555 0187', TIMESTAMP(CURDATE() + INTERVAL 5 DAY, '18:30:00'), 8, 'new', NOW() - INTERVAL 54 HOUR),
('Ana Kovač', 'ana.kovac@example.com', '+1 555 0136', TIMESTAMP(CURDATE() + INTERVAL -2 DAY, '20:00:00'), 2, 'confirmed', NOW() - INTERVAL 57 HOUR),
('Tomás Ribeiro', 'tomas.ribeiro@example.com', '+1 555 0152', TIMESTAMP(CURDATE() + INTERVAL 4 DAY, '12:30:00'), 5, 'cancelled', NOW() - INTERVAL 15 HOUR);

INSERT IGNORE INTO `subscribers` (`email`, `created_at`) VALUES
('maya.chen@example.com', NOW() - INTERVAL 29 HOUR),
('oliver.hart@example.com', NOW() - INTERVAL 258 HOUR),
('priya.nair@example.com', NOW() - INTERVAL 218 HOUR),
('leila.haddad@example.com', NOW() - INTERVAL 300 HOUR),
('sam.okafor@example.com', NOW() - INTERVAL 514 HOUR),
('hello.reader@example.com', NOW() - INTERVAL 247 HOUR),
('food.lover@example.com', NOW() - INTERVAL 601 HOUR),
('weekend.table@example.com', NOW() - INTERVAL 334 HOUR),
('j.morales@example.com', NOW() - INTERVAL 266 HOUR),
('n.ito@example.com', NOW() - INTERVAL 558 HOUR),
('r.sato@example.com', NOW() - INTERVAL 430 HOUR),
('c.dubois@example.com', NOW() - INTERVAL 135 HOUR),
('m.rossi@example.com', NOW() - INTERVAL 63 HOUR),
('e.novak@example.com', NOW() - INTERVAL 363 HOUR);
