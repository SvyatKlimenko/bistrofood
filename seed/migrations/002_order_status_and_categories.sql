-- Order status for the kitchen board and menu categories for the public menu filter.
-- Safe to run more than once.

ALTER TABLE `orders` ADD COLUMN IF NOT EXISTS `status`
  enum('new','preparing','ready','completed','cancelled') NOT NULL DEFAULT 'new' AFTER `total`;
UPDATE `orders` SET `status` = 'completed' WHERE `created_at` < '2024-01-01' AND `status` = 'new';

ALTER TABLE `products` ADD COLUMN IF NOT EXISTS `category` varchar(30) NOT NULL DEFAULT 'Mains' AFTER `is_main`;
UPDATE `products` SET `category` = 'Steaks' WHERE `name` IN ('Ribeye Steak', 'Steak Frites') AND `category` = 'Mains';
UPDATE `products` SET `category` = 'Burgers' WHERE `name` LIKE '%Burger%' AND `category` = 'Mains';
UPDATE `products` SET `category` = 'Desserts' WHERE `name` IN ('Chocolate Cake', 'Vanilla Panna Cotta') AND `category` = 'Mains';
UPDATE `products` SET `category` = 'Extras' WHERE `is_main` = 0 AND `category` = 'Mains';
