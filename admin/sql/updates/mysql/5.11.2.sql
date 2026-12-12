ALTER TABLE `#__jshopping_products_option` ADD `display` tinyint(1) NOT NULL default 0;
ALTER TABLE `#__jshopping_products_option` ADD `hide` tinyint(1) NOT NULL default 1;
ALTER TABLE `#__jshopping_orders` ADD `admin_comment` text DEFAULT NULL AFTER `publish`;
ALTER TABLE `#__jshopping_categories` MODIFY `category_publish` tinyint(1) NOT NULL default 0;
