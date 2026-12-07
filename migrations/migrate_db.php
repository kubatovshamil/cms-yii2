<?php
return [
    'admin' => "
                         CREATE TABLE IF NOT EXISTS `admin` (
                          `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
                          `username` varchar(50) NOT NULL UNIQUE KEY,
                          `password` varchar(255) NOT NULL,
                          `first_name` varchar(50) DEFAULT NULL,
                          `last_name` varchar(50) DEFAULT NULL,
                          `authKey` varchar(255) DEFAULT NULL,
                          `accessToken` varchar(255) DEFAULT NULL,
                          `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
                          `updated_at` datetime DEFAULT NULL
                        ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
	",
	'characteristics' => "
                         CREATE TABLE IF NOT EXISTS `characteristics` (
                          `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
                          `id_type` int(11) NOT NULL,
                          `id_characteristics_type` int(11) NOT NULL,
                          INDEX `id_type` (`id_type`),
                          INDEX `id_characteristics_type` (`id_characteristics_type`)
                        ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
	",
	'characteristics_type' => "
                         CREATE TABLE IF NOT EXISTS `characteristics_type` (
                          `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
                          `title` varchar(255) NOT NULL,
                          `ident` varchar(50) NOT NULL,
                          `description` text NOT NULL,
                          `is_array` tinyint(1) NOT NULL DEFAULT '0',
                          `active` tinyint(1) NOT NULL DEFAULT '0',
                          `sort` int(11) NOT NULL DEFAULT '0'
                        ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
    ",
	'collections' => "
                         CREATE TABLE IF NOT EXISTS `collections` (
                          `id_collection` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
                          `id_parent` int(11) NOT NULL DEFAULT '0',
                          `caption` varchar(255) NOT NULL,
                          `ident` varchar(255) NOT NULL,
                          `visible` tinyint(1) NOT NULL DEFAULT '0',
                          `sort` int(11) NOT NULL DEFAULT '0',
                          `is_pb` tinyint(1) NOT NULL DEFAULT '0',
                          `id_pb` int(11) DEFAULT NULL,
                          `id_parent_pb` int(11) DEFAULT NULL,
                          `is_deleted` tinyint(1) NOT NULL DEFAULT '0',
                          `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
                          `updated_at` datetime DEFAULT NULL,
                          `deleted_at` datetime DEFAULT NULL,
                          `url` varchar(255) DEFAULT NULL,
                          `title` varchar(255) DEFAULT NULL,
                          `h1` varchar(255) DEFAULT NULL,
                          `keywords` text DEFAULT NULL,
                          `content` text DEFAULT NULL,
                          `description` text DEFAULT NULL,
                          INDEX `id_parent` (`id_parent`),
                          INDEX `caption` (`caption`),
                          INDEX `ident` (`ident`),
                          INDEX `id_pb` (`id_pb`),
                          INDEX `id_parent_pb` (`id_parent_pb`),
                          INDEX `url` (`url`)
                        ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
    ",
	'orders' => "
                     CREATE TABLE IF NOT EXISTS `orders` (
                      `id_order` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
                      `number` varchar(50) NOT NULL,
                      `status` int(11) DEFAULT NULL,
                      `phone` varchar(50) DEFAULT NULL,
                      `email` varchar(192) DEFAULT NULL,
                      `name` varchar(255) NOT NULL,
                      `delivery` varchar(100) DEFAULT NULL,
                      `delivery_cost` float NOT NULL DEFAULT '0',
                      `comment` text,
                      `address` varchar(255) DEFAULT NULL,
                      `address_detail` text,
                      `total_sum` float NOT NULL DEFAULT '0',
                      `payment_link` text,
                      `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
                      `updated_at` datetime DEFAULT NULL,
                      `deleted_at` datetime DEFAULT NULL,
                      `is_deleted` tinyint(1) NOT NULL DEFAULT '0'
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
    ",
	'order_products' => "
                         CREATE TABLE IF NOT EXISTS `order_products` (
                          `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
                          `id_product` int(11) NOT NULL,
                          `id_order` int(11) NOT NULL,
                          `id_sex` int(11) NOT NULL,
                          `id_size` int(11) NOT NULL,
                          `price` float NOT NULL DEFAULT '0',
                          `quantity` int(11) NOT NULL DEFAULT '1',
                          `dops` text,
                          `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
                          `updated_at` datetime DEFAULT NULL,
                          `deleted_at` datetime DEFAULT NULL,
                          `is_deleted` tinyint(1) NOT NULL DEFAULT '0'
                        ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
    ",
	'prints' => "
                         CREATE TABLE IF NOT EXISTS `prints` (
                          `id_print` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
                          `id_print_pb` int(11) NOT NULL,
                          `caption` varchar(255) NOT NULL,
                          `dop_caption` varchar(255) NOT NULL,
                          `art` varchar(100) NOT NULL,
                          `id_collection_pb` int(11) NOT NULL,
                          `id_parent_collection_pb` int(11) NOT NULL,
                          `is18plus` tinyint(1) NOT NULL DEFAULT '0',
                          `date_bp` timestamp NULL DEFAULT NULL,
                          `is_my_print` tinyint(1) NOT NULL DEFAULT '0',
                          `id_my_collection` int(11) DEFAULT NULL,
                          `id_my_parent_collection` int(11) DEFAULT NULL,
                          `visible` tinyint(1) NOT NULL DEFAULT '0',
                          `sort` int(11) NOT NULL DEFAULT '0',
                          `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
                          `updated_at` datetime DEFAULT NULL,
                          `deleted_at` datetime DEFAULT NULL,
                          `is_deleted` tinyint(1) NOT NULL DEFAULT '0',
                          INDEX `id_print_pb` (`id_print_pb`),
                          INDEX `art` (`art`),
                          INDEX `id_collection_pb` (`id_collection_pb`),
                          INDEX `id_parent_collection_pb` (`id_parent_collection_pb`),
                          INDEX `id_my_collection` (`id_my_collection`),
                          INDEX `id_my_parent_collection` (`id_my_parent_collection`)
                        ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
    ",
	'print_products' => "
                        CREATE TABLE IF NOT EXISTS `print_products` (
                          `id_product` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
                          `id_product_pb` int(11) NOT NULL,
                          `id_print` int(11) NOT NULL,
                          `id_print_pb` int(11) NOT NULL,
                          `art` varchar(100) NOT NULL,
                          `id_type` int(11) NOT NULL,
                          `id_sex` int(11) NOT NULL,
                          `m_photo` varchar(255) DEFAULT NULL,
                          `b_photo` text,
						  `colors_ar` text DEFAULT NULL,
                          `price` int(11) NOT NULL,
                          `old_price` int(11) NOT NULL,
                          `ident` varchar(255) NOT NULL,
                          `type_child` tinyint(1) NOT NULL DEFAULT '0',
                          `is_my_product` tinyint(1) NOT NULL DEFAULT '0',
                          `is_main_page` tinyint(1) NOT NULL DEFAULT '0',
                          `visible` tinyint(1) NOT NULL DEFAULT '1',
                          `sort` int(11) NOT NULL DEFAULT '0',
                          `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
                          `updated_at` datetime DEFAULT NULL,
                          `deleted_at` datetime DEFAULT NULL,
                          `is_deleted` tinyint(1) NOT NULL DEFAULT '0',
                          `url` varchar(255) DEFAULT NULL,
                          `title` varchar(255) CHARACTER SET utf8mb4 DEFAULT NULL,
                          `h1` varchar(255) CHARACTER SET utf8mb4 DEFAULT NULL,
                          `keywords` text CHARACTER SET utf8mb4,
                          `content` text CHARACTER SET utf8mb4,
                          `description` text CHARACTER SET utf8mb4,
                          INDEX `id_product_pb` (`id_product_pb`),
                          INDEX `id_print` (`id_print`),
                          INDEX `id_print_pb` (`id_print_pb`),
                          INDEX `art` (`art`),
                          INDEX `id_type` (`id_type`),
                          INDEX `id_sex` (`id_sex`),
                          INDEX `url` (`url`)
                         ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
    ",
	'sizes' => "
                         CREATE TABLE IF NOT EXISTS `sizes` (
                          `id_size` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
                          `caption` varchar(10) NOT NULL,
                          `rus_caption_men` varchar(10) NOT NULL,
                          `rus_caption_wom` varchar(10) NOT NULL,
                          `children` tinyint(1) NOT NULL DEFAULT '0',
                          `visible` tinyint(1) NOT NULL DEFAULT '0',
                          `sort` int(11) NOT NULL DEFAULT '0',
                          `id_size_pb` int(11) NOT NULL DEFAULT '0',
                          `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
                          `updated_at` datetime DEFAULT NULL
                         ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
    ",
	'static_pages' => "
                         CREATE TABLE IF NOT EXISTS `static_pages` (
                          `id_page` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
                          `ident` varchar(255) DEFAULT NULL,
                          `title` varchar(255) NOT NULL,
                          `url` varchar(255) NOT NULL,
                          `h1` varchar(255) NOT NULL,
                          `keywords` text NOT NULL,
                          `description` text NOT NULL,
                          `meta` text,
                          `content` text NOT NULL,
                          `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
                          `updated_at` datetime DEFAULT NULL,
                          `deleted_at` datetime DEFAULT NULL,
                          `is_deleted` tinyint(1) NOT NULL DEFAULT '0',
                          `public` tinyint(1) NOT NULL DEFAULT '0',
                          INDEX `ident` (`ident`)
                         ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
    ",
	'types' => "
                         CREATE TABLE IF NOT EXISTS `types` (
                          `id_type` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
                          `caption` varchar(255) NOT NULL,
                          `scaption` varchar(255) DEFAULT NULL,
                          `ident` varchar(255) NOT NULL,
                          `part_art` varchar(10) DEFAULT NULL,
                          `wom_sizes` varchar(255) DEFAULT NULL,
                          `men_sizes` varchar(255) DEFAULT NULL,
                          `children_sizes` varchar(255) DEFAULT NULL,
                          `child` tinyint(1) NOT NULL DEFAULT '0',
                          `weight` int(11) NOT NULL DEFAULT '0',
                          `visible` tinyint(1) NOT NULL DEFAULT '0',
                          `sort` int(11) NOT NULL DEFAULT '0',
                          `id_type_pb` int(11) NOT NULL DEFAULT '0',
                          `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
                          `updated_at` datetime DEFAULT NULL,
                          INDEX `ident` (`ident`)
                         ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
    ",
	"update_center" => "
						CREATE TABLE IF NOT EXISTS `update_center` (
						 `id` INT NOT NULL AUTO_INCREMENT , `code` VARCHAR(255) NOT NULL , 
						 `install` BOOLEAN NOT NULL DEFAULT FALSE , 
						 `params` TEXT NULL , 
						 `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP , 
						 `updated_at` DATETIME NULL , 
						PRIMARY KEY (`id`)
                        ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
    ",
	"order_status" => "
						CREATE TABLE IF NOT EXISTS `order_status` (
						 `id` int(11) NOT NULL AUTO_INCREMENT,
						 `id_status` int(11) NOT NULL,
						 `title` varchar(255) NOT NULL,
						 PRIMARY KEY (`id`)
						) ENGINE=InnoDB DEFAULT CHARSET=utf8
	",
	"app_config" => "
						CREATE TABLE IF NOT EXISTS `app_config` (
                         `id` int(11) NOT NULL AUTO_INCREMENT,
                         `site_name` varchar(255) DEFAULT NULL,
                         `shop_id` int(11) DEFAULT NULL,
                         `api_key` varchar(255) DEFAULT NULL,
                         `css_prefix` varchar(50) DEFAULT NULL,
						 `theme` varchar(50) DEFAULT NULL,
                         `site_logo` varchar(50) DEFAULT NULL,
                         `site_about` longtext DEFAULT NULL,
                         `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
                         `updated_at` timestamp NULL DEFAULT NULL,
                         PRIMARY KEY (`id`)
                        ) ENGINE=InnoDB DEFAULT CHARSET=utf8
	",
	"prices" => "
          				CREATE TABLE IF NOT EXISTS `prices` (
          				 `id` int(11) NOT NULL AUTO_INCREMENT,
          				 `id_price` int(11) DEFAULT NULL,
          				 `id_type` int(11) DEFAULT NULL,
          				 `price` int(11) DEFAULT NULL,
          				 `old_price` int(11) DEFAULT NULL,
          				 `discount` int(11) DEFAULT NULL,
          				 `kit` int(11) DEFAULT NULL,
          				 `id_products` text,
          				 `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
          				 `updated_at` timestamp NULL DEFAULT NULL,
          				 PRIMARY KEY (`id`),
          				 KEY `id_price` (`id_price`),
          				 KEY `id_type` (`id_type`)
          				) ENGINE=InnoDB DEFAULT CHARSET=utf8
	",
	"site_seo" => "
						 CREATE TABLE IF NOT EXISTS `site_seo` (
						 `id` int(11) NOT NULL AUTO_INCREMENT,
						 `intended` varchar(50) DEFAULT NULL,
						 `title` text,
						 `keywords` text,
						 `description` text,
						 `h1` text,
						 `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
						 `updated_at` timestamp NULL DEFAULT NULL,
						 PRIMARY KEY (`id`)
						) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8
	",
	"alter_1" => "
						ALTER TABLE `app_config` ADD `theme` VARCHAR(255) NULL DEFAULT NULL AFTER `created_at`
	",
	"alter_2" => "
						ALTER TABLE `app_config` ADD `site_logo` VARCHAR(255) NULL DEFAULT NULL AFTER `created_at`
	",
	"alter_3" => "
						ALTER TABLE `app_config` ADD `site_about` longtext NULL DEFAULT NULL AFTER `created_at`
	",
	"insert_app_config" => "
						INSERT INTO `app_config`(`css_prefix`, `theme`) VALUES ('subjectforreplace','default_theme')
	",
];