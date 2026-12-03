-- Repair script for sms_db (run against MySQL 8.4, database `sms_db`)
--
-- Why this is needed:
--   The live `sms_db` was created without the tail of database/sms_db.sql, so:
--     1. The tables users, user_meta, stock_list, supplier_list were never created.
--     2. Every table that does exist is missing its PRIMARY KEY and AUTO_INCREMENT,
--        which makes every INSERT issued by the app fail with
--        "ERROR 1364 (HY000): Field 'id' doesn't have a default value".
--
-- This script is additive: it creates missing tables and adds keys. It does not
-- drop or update any existing business row.

USE sms_db;

-- ---------------------------------------------------------------------------
-- 1. Missing tables (DDL from database/sms_db.sql)
-- ---------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `stock_list` (
  `id` int NOT NULL AUTO_INCREMENT,
  `item_id` int NOT NULL,
  `quantity` int NOT NULL,
  `unit` varchar(250) DEFAULT NULL,
  `price` float NOT NULL DEFAULT 0,
  `total` float NOT NULL DEFAULT 0,
  `type` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1=IN , 2=OUT',
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `item_id` (`item_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `supplier_list` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` text NOT NULL,
  `address` text NOT NULL,
  `cperson` text NOT NULL,
  `contact` text NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `firstname` varchar(250) NOT NULL,
  `middlename` text DEFAULT NULL,
  `lastname` varchar(250) NOT NULL,
  `username` text NOT NULL,
  `password` text NOT NULL,
  `avatar` text DEFAULT NULL,
  `last_login` datetime DEFAULT NULL,
  `type` tinyint(1) NOT NULL DEFAULT 0,
  `date_added` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `user_meta` (
  `user_id` int NOT NULL,
  `meta_field` text NOT NULL,
  `meta_value` text NOT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------------
-- 2. Restore PRIMARY KEY + AUTO_INCREMENT on the existing tables
--    The two statements are split per table because MySQL requires the
--    AUTO_INCREMENT column to already be indexed when it is set.
-- ---------------------------------------------------------------------------

ALTER TABLE `approval_request`     ADD PRIMARY KEY (`id`);
ALTER TABLE `approval_request`     MODIFY `id` int NOT NULL AUTO_INCREMENT;

ALTER TABLE `back_order_list`      ADD PRIMARY KEY (`id`);
ALTER TABLE `back_order_list`      MODIFY `id` int NOT NULL AUTO_INCREMENT;

ALTER TABLE `item_list`            ADD PRIMARY KEY (`id`);
ALTER TABLE `item_list`            MODIFY `id` int NOT NULL AUTO_INCREMENT;

ALTER TABLE `purchase_order_list`  ADD PRIMARY KEY (`id`);
ALTER TABLE `purchase_order_list`  MODIFY `id` int NOT NULL AUTO_INCREMENT;

ALTER TABLE `receiving_list`       ADD PRIMARY KEY (`id`);
ALTER TABLE `receiving_list`       MODIFY `id` int NOT NULL AUTO_INCREMENT;

ALTER TABLE `return_list`          ADD PRIMARY KEY (`id`);
ALTER TABLE `return_list`          MODIFY `id` int NOT NULL AUTO_INCREMENT;

ALTER TABLE `sales_list`           ADD PRIMARY KEY (`id`);
ALTER TABLE `sales_list`           MODIFY `id` int NOT NULL AUTO_INCREMENT;

-- system_info already has its primary key and auto_increment; only the
-- secondary keys the app relies on are missing.
ALTER TABLE `system_info`          ADD KEY `meta_field` (`meta_field`);

-- ---------------------------------------------------------------------------
-- 3. Seed data
-- ---------------------------------------------------------------------------

-- 3a. Accounts. Passwords are md5, as expected by classes/Login.php.
--     admin / admin123   (type 1 = administrator)
--     jsmith / jsmith    (type 2 = storefront user)
INSERT INTO `users`
  (`id`,`firstname`,`middlename`,`lastname`,`username`,`password`,`avatar`,`last_login`,`type`,`date_added`,`date_updated`) VALUES
  (1,'Adminstrator',NULL,'Admin','admin','0192023a7bbd73250516f069df18b500','uploads/avatar-1.png?v=1635556826',NULL,1,'2021-01-20 14:02:37','2021-10-30 09:20:26'),
  (10,'John',NULL,'Smith','jsmith','39ce7e2a8573b41ce73b5ba41617f8f7','uploads/avatar-10.png?v=1635920488',NULL,2,'2021-11-03 14:21:28','2021-11-03 14:21:28');

-- 3b. Supplier. Every surviving item_list / purchase_order_list row points at
--     supplier_id = 4, and the supplier_list table was lost, so the joins in
--     admin/maintenance/* and admin/purchase_order/* returned nothing.
--     The real name is not recoverable; rename it in Maintenance > Supplier.
INSERT INTO `supplier_list`
  (`id`,`name`,`address`,`cperson`,`contact`,`status`,`date_created`,`date_updated`) VALUES
  (4,'Supplier 4','','','',1,'2025-05-23 17:00:00','2025-05-23 17:00:00');

-- 3c. Stock movements. Reconstructed from the surviving purchase orders,
--     receipts and sales, keeping the original stock_list ids so that the
--     existing receiving_list.stock_ids and sales_list.stock_ids references
--     stay valid without touching those rows.
--     type 1 = stock in (receipt), type 2 = stock out (sale).
INSERT INTO `stock_list`
  (`id`,`item_id`,`quantity`,`unit`,`price`,`total`,`type`,`date_created`) VALUES
  (44,10,20,'pcs',15000,300000,1,'2025-05-23 17:06:01'),
  (45,10, 5,'pcs',15000, 75000,2,'2025-05-23 17:06:46'),
  (46,10, 6,'pcs',15000, 90000,2,'2025-05-23 17:11:07'),
  (48,10, 5,'pcs',15000, 75000,1,'2025-05-24 17:54:13'),
  (49,11,10,'pcs',20000,200000,1,'2025-05-24 17:56:46'),
  (50,12,20,'pcs',30000,600000,1,'2025-05-26 10:33:22'),
  (51,12, 1,'pcs',30000, 30000,2,'2025-05-26 10:47:15'),
  (52,12, 5,'pcs',30000,150000,1,'2025-05-26 11:13:32'),
  (53,10, 1,'pcs',15000, 15000,1,'2025-05-26 11:17:31');
